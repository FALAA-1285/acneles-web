<?php

namespace App\Http\Controllers;

use App\Support\Backend;
use App\Support\NamaBerkas;
use App\Support\ValidasiFoto;
use GuzzleHttp\Exception\ConnectTimeoutException;
use GuzzleHttp\Exception\NetworkTimeoutException;
use GuzzleHttp\Exception\ResponseTimeoutException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use JsonException;
use Throwable;

/**
 * Proxy (BFF) ke backend Python: POST multipart/form-data, field "file".
 *
 * Port dari src/app/api/predict/route.ts. Semua galat dikembalikan sebagai
 * { error, kode } dengan pesan yang aman ditampilkan ke pengguna. Detail teknis
 * hanya dicatat di log server (storage/logs).
 */
class PredictController extends Controller
{
    /** Batas laju: 12 permintaan per menit per alamat IP. */
    private const MAKS_PERMINTAAN = 12;

    private const JENDELA_DETIK = 60;

    /** Multipart menambah sedikit header di sekitar file. */
    private const BATAS_BODY = ValidasiFoto::UKURAN_MAKS + 64 * 1024;

    /** Kode galat cURL untuk "operation timed out". */
    private const CURL_TIMEOUT = 28;

    public function __invoke(Request $request): JsonResponse|Response
    {
        // 1. Cek hal-hal murah dulu, sebelum membaca body
        $backend = Backend::url();
        if ($backend === null) {
            return $this->galat(503, 'BACKEND_BELUM_DIATUR', 'Layanan analisis belum tersedia. Coba lagi nanti.');
        }

        $kunciLaju = 'predict:'.$request->ip();
        if (RateLimiter::tooManyAttempts($kunciLaju, self::MAKS_PERMINTAAN)) {
            return $this->galat(429, 'TERLALU_SERING', 'Terlalu banyak permintaan. Tunggu sebentar lalu coba lagi.', [
                'Retry-After' => (string) max(1, RateLimiter::availableIn($kunciLaju)),
            ]);
        }
        RateLimiter::hit($kunciLaju, self::JENDELA_DETIK);

        if (! str_starts_with(strtolower((string) $request->header('Content-Type')), 'multipart/form-data')) {
            return $this->galat(400, 'FORMAT_REQUEST', 'Permintaan tidak valid.');
        }

        $panjang = $request->header('Content-Length');
        if (! is_numeric($panjang) || (float) $panjang <= 0) {
            return $this->galat(411, 'FORMAT_REQUEST', 'Permintaan tidak valid.');
        }
        if ((float) $panjang > self::BATAS_BODY) {
            return $this->galat(413, 'UKURAN_FOTO', ValidasiFoto::PESAN_UKURAN);
        }

        // 2. Baca dan periksa file
        $file = $request->file('file');
        if (! $file instanceof UploadedFile) {
            return $this->galat(400, 'FILE_TIDAK_ADA', 'File foto tidak ditemukan.');
        }
        if (! $file->isValid()) {
            return in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                ? $this->galat(413, 'UKURAN_FOTO', ValidasiFoto::PESAN_UKURAN)
                : $this->galat(400, 'FORMAT_REQUEST', 'Permintaan tidak valid.');
        }

        $ukuran = (int) $file->getSize();
        if ($ukuran === 0 || $ukuran > ValidasiFoto::UKURAN_MAKS) {
            return $this->galat(413, 'UKURAN_FOTO', ValidasiFoto::PESAN_UKURAN);
        }

        $isi = (string) file_get_contents($file->getRealPath());
        $tipe = ValidasiFoto::jenisGambar($isi);
        if ($tipe === null) {
            return $this->galat(415, 'FORMAT_FOTO', ValidasiFoto::PESAN_FORMAT);
        }

        // 3. Teruskan ke backend dengan batas waktu
        $nama = NamaBerkas::sanitasi($file->getClientOriginalName(), $tipe);

        try {
            $respons = Http::timeout(Backend::BATAS_WAKTU_DETIK)
                ->connectTimeout(Backend::BATAS_WAKTU_DETIK)
                ->attach('file', $isi, $nama, ['Content-Type' => $tipe])
                ->post($backend.'/predict');
        } catch (ConnectionException $e) {
            Log::error('[api/predict] gagal menghubungi backend: '.$e->getMessage());

            return $this->waktuHabis($e)
                ? $this->galat(504, 'BACKEND_TIMEOUT', 'Analisis terlalu lama. Coba lagi beberapa saat lagi.')
                : $this->galat(502, 'BACKEND_GALAT', 'Layanan analisis sedang bermasalah. Coba lagi nanti.');
        } catch (Throwable $e) {
            Log::error('[api/predict] gagal menghubungi backend: '.$e->getMessage());

            return $this->galat(502, 'BACKEND_GALAT', 'Layanan analisis sedang bermasalah. Coba lagi nanti.');
        }

        if (! $respons->successful()) {
            Log::error("[api/predict] backend membalas status {$respons->status()}");

            return $this->galat(502, 'BACKEND_GALAT', 'Layanan analisis sedang bermasalah. Coba lagi nanti.');
        }

        // Respons diteruskan apa adanya, asalkan benar-benar JSON
        $body = preg_replace('/^\xEF\xBB\xBF/', '', $respons->body()) ?? '';
        try {
            json_decode($body, false, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            Log::error('[api/predict] respons backend bukan JSON: '.$e->getMessage());

            return $this->galat(502, 'BACKEND_GALAT', 'Layanan analisis sedang bermasalah. Coba lagi nanti.');
        }

        return response($body, 200, ['Content-Type' => 'application/json']);
    }

    /**
     * @param  array<string, string>  $header
     */
    private function galat(int $status, string $kode, string $pesan, array $header = []): JsonResponse
    {
        return response()->json(['error' => $pesan, 'kode' => $kode], $status, $header);
    }

    private function waktuHabis(ConnectionException $e): bool
    {
        $asal = $e->getPrevious();
        if ($asal instanceof ConnectTimeoutException
            || $asal instanceof NetworkTimeoutException
            || $asal instanceof ResponseTimeoutException) {
            return true;
        }

        return str_contains($e->getMessage(), 'cURL error '.self::CURL_TIMEOUT.':');
    }
}
