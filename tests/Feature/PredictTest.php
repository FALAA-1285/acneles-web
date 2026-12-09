<?php

namespace Tests\Feature;

use App\Support\ValidasiFoto;
use Illuminate\Http\Client\Request as PermintaanKeluar;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Port dari src/app/api/predict/route.test.ts.
 */
class PredictTest extends TestCase
{
    /** Awal file JPG yang sah (magic bytes FF D8 FF). */
    private const JPG = "\xFF\xD8\xFF\xE0\x00\x10\x4A\x46";

    private int $ipKe = 0;

    protected function setUp(): void
    {
        parent::setUp();

        config(['acnelens.backend_api_url' => 'http://backend.test']);
    }

    /**
     * Kirim permintaan multipart ke /api/predict dari alamat IP yang berbeda-beda
     * (kecuali `ip` diisi), lengkap dengan Content-Length.
     *
     * @param  array<string, mixed>  $isi
     * @param  array<string, string>  $header
     */
    private function kirim(array $isi, array $header = [], ?string $ip = null): TestResponse
    {
        $this->ipKe++;

        $panjang = 0;
        foreach ($isi as $nilai) {
            $panjang += $nilai instanceof UploadedFile ? (int) $nilai->getSize() : strlen((string) $nilai);
        }

        return $this->withServerVariables(['REMOTE_ADDR' => $ip ?? "10.0.0.{$this->ipKe}"])
            ->post('/api/predict', $isi, [
                'Content-Type' => 'multipart/form-data; boundary=----batas',
                'Content-Length' => (string) ($panjang + 200),
                'Accept' => 'application/json',
                ...$header,
            ]);
    }

    private function foto(string $isi = self::JPG, string $nama = 'foto.jpg'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nama, $isi);
    }

    public function test_503_bila_backend_belum_diatur(): void
    {
        config(['acnelens.backend_api_url' => '']);

        $this->kirim(['file' => $this->foto()])
            ->assertStatus(503)
            ->assertJson(['kode' => 'BACKEND_BELUM_DIATUR']);
    }

    public function test_400_untuk_request_yang_bukan_multipart_tanpa_membocorkan_pesan_internal(): void
    {
        $respons = $this->call('POST', '/api/predict', [], [], [], [
            'CONTENT_TYPE' => 'text/plain',
            'CONTENT_LENGTH' => '4',
            'HTTP_ACCEPT' => 'application/json',
        ], 'halo');

        $respons->assertStatus(400);
        $this->assertSame(['error' => 'Permintaan tidak valid.', 'kode' => 'FORMAT_REQUEST'], $respons->json());
    }

    public function test_411_bila_content_length_tidak_ada(): void
    {
        $this->kirim(['file' => $this->foto()], ['Content-Length' => ''])
            ->assertStatus(411)
            ->assertJson(['kode' => 'FORMAT_REQUEST']);
    }

    public function test_400_bila_field_file_berupa_teks(): void
    {
        $this->kirim(['file' => 'bukan file'])
            ->assertStatus(400)
            ->assertJson(['kode' => 'FILE_TIDAK_ADA']);
    }

    public function test_413_bila_content_length_melebihi_batas(): void
    {
        $this->kirim(['file' => $this->foto()], ['Content-Length' => (string) (ValidasiFoto::UKURAN_MAKS * 2)])
            ->assertStatus(413)
            ->assertJson(['error' => ValidasiFoto::PESAN_UKURAN, 'kode' => 'UKURAN_FOTO']);
    }

    public function test_413_bila_file_melebihi_5_mb(): void
    {
        $besar = UploadedFile::fake()->createWithContent('besar.jpg', self::JPG.str_repeat('a', ValidasiFoto::UKURAN_MAKS));

        $this->kirim(['file' => $besar], ['Content-Length' => (string) ValidasiFoto::UKURAN_MAKS])
            ->assertStatus(413)
            ->assertJson(['kode' => 'UKURAN_FOTO']);
    }

    public function test_415_untuk_file_teks_yang_dinamai_jpg(): void
    {
        Http::fake();

        $this->kirim(['file' => $this->foto('bukan gambar sama sekali', 'palsu.jpg')])
            ->assertStatus(415)
            ->assertJson(['kode' => 'FORMAT_FOTO']);

        Http::assertNothingSent();
    }

    public function test_meneruskan_foto_valid_ke_backend_dan_mengembalikan_json_nya(): void
    {
        Http::fake([
            'backend.test/*' => Http::response(['label' => 'papula', 'probabilities' => ['papula' => 0.7, 'pustula' => 0.2, 'non_acne' => 0.1]]),
        ]);

        $this->kirim(['file' => $this->foto()])
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJson(['label' => 'papula']);

        Http::assertSentCount(1);
        Http::assertSent(function (PermintaanKeluar $permintaan): bool {
            $bagian = collect($permintaan->data())->firstWhere('name', 'file');

            return $permintaan->url() === 'http://backend.test/predict'
                && $permintaan->isMultipart()
                && $permintaan->hasFile('file', self::JPG, 'foto.jpg')
                && ($bagian['headers']['Content-Type'] ?? null) === 'image/jpeg';
        });
    }

    public function test_nama_berkas_dibersihkan_sebelum_diteruskan(): void
    {
        Http::fake(['*' => Http::response(['label' => null])]);

        $this->kirim(['file' => $this->foto(self::JPG, 'foto <script>.jpg')])->assertOk();

        Http::assertSent(fn (PermintaanKeluar $permintaan): bool => $permintaan->hasFile('file', self::JPG, 'foto__script_.jpg'));
    }

    public function test_502_generik_bila_backend_membalas_error(): void
    {
        Http::fake(['*' => Http::response('Internal stack trace', 500)]);

        $respons = $this->kirim(['file' => $this->foto()]);

        $respons->assertStatus(502)->assertJson(['kode' => 'BACKEND_GALAT']);
        $this->assertStringNotContainsString('stack', $respons->getContent());
    }

    public function test_502_bila_backend_membalas_bukan_json(): void
    {
        Http::fake(['*' => Http::response('<html>', 200)]);

        $this->kirim(['file' => $this->foto()])
            ->assertStatus(502)
            ->assertJson(['kode' => 'BACKEND_GALAT']);
    }

    public function test_502_bila_backend_tidak_bisa_dihubungi(): void
    {
        Http::fake(['*' => Http::failedConnection('cURL error 7: Failed to connect')]);

        $this->kirim(['file' => $this->foto()])
            ->assertStatus(502)
            ->assertJson(['kode' => 'BACKEND_GALAT']);
    }

    public function test_504_bila_backend_tidak_merespons_sebelum_batas_waktu(): void
    {
        Http::fake(['*' => Http::failedConnection('cURL error 28: Operation timed out after 30000 milliseconds')]);

        $this->kirim(['file' => $this->foto()])
            ->assertStatus(504)
            ->assertJson(['kode' => 'BACKEND_TIMEOUT']);
    }

    public function test_429_setelah_terlalu_banyak_permintaan_dari_ip_yang_sama(): void
    {
        Http::fake(['*' => Http::response(['label' => null])]);

        $status = [];
        for ($i = 0; $i < 13; $i++) {
            $status[] = $this->kirim(['file' => $this->foto()], [], '10.9.9.9')->getStatusCode();
        }

        $this->assertSame(array_fill(0, 12, 200), array_slice($status, 0, 12));
        $this->assertSame(429, $status[12]);

        $this->kirim(['file' => $this->foto()], [], '10.9.9.9')
            ->assertStatus(429)
            ->assertJson(['kode' => 'TERLALU_SERING'])
            ->assertHeader('Retry-After');

        // klien lain tidak terpengaruh
        $this->kirim(['file' => $this->foto()], [], '10.9.9.10')->assertOk();
    }

    public function test_hanya_menerima_post(): void
    {
        $this->getJson('/api/predict')->assertStatus(405);
    }
}
