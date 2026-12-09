<?php

namespace Tests\Feature;

use App\Data\Jurnal;
use Tests\TestCase;

class HalamanTest extends TestCase
{
    public function test_beranda_tampil(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('<title>AcneLens</title>', false)
            ->assertSee('data-smooth-scroll', false)
            ->assertSee('Kenali Jenis <span class="serif-em">Jerawatmu</span>', false)
            ->assertSee('Siap cek');
    }

    public function test_halaman_cek_tampil_dalam_mode_demo_bila_backend_belum_diatur(): void
    {
        config(['acnelens.backend_api_url' => '']);

        $this->get(route('cek'))
            ->assertOk()
            ->assertSee('<title>Cek kulit · AcneLens</title>', false)
            ->assertSee('data-demo="true"', false)
            ->assertSee('Mode demo: server belum terhubung, jadi hasilnya masih acak.')
            // footer tanpa kartu ajakan di halaman cek
            ->assertDontSee('Siap cek');
    }

    public function test_halaman_cek_tanpa_mode_demo_bila_backend_diatur(): void
    {
        config(['acnelens.backend_api_url' => 'http://backend.test/']);

        $this->get(route('cek'))
            ->assertOk()
            ->assertSee('data-demo="false"', false)
            ->assertSee('data-url-predict="/api/predict"', false)
            ->assertDontSee('Mode demo');
    }

    public function test_daftar_jurnal_menampilkan_semua_artikel(): void
    {
        $respons = $this->get(route('jurnal'))->assertOk()->assertSee('<title>Jurnal · AcneLens</title>', false);

        foreach (Jurnal::SEMUA as $artikel) {
            $respons->assertSee($artikel['judul'])->assertSee(route('jurnal.artikel', $artikel['slug']));
        }
    }

    public function test_setiap_artikel_bisa_dibuka(): void
    {
        foreach (Jurnal::SEMUA as $artikel) {
            $berikutnya = Jurnal::berikutnya($artikel['slug']);

            $this->get(route('jurnal.artikel', $artikel['slug']))
                ->assertOk()
                ->assertSee('<title>'.e($artikel['judul']).' · AcneLens</title>', false)
                ->assertSee('<meta name="description" content="'.e($artikel['ringkas']).'">', false)
                ->assertSee($artikel['href'])
                ->assertSee($berikutnya['judul']);
        }
    }

    public function test_artikel_berikutnya_kembali_ke_awal_setelah_yang_terakhir(): void
    {
        $terakhir = Jurnal::SEMUA[array_key_last(Jurnal::SEMUA)];

        $this->assertSame(Jurnal::SEMUA[0]['slug'], Jurnal::berikutnya($terakhir['slug'])['slug']);
        $this->assertSame(Jurnal::SEMUA[1]['slug'], Jurnal::berikutnya(Jurnal::SEMUA[0]['slug'])['slug']);
    }

    public function test_halaman_tentang_tampil(): void
    {
        $this->get(route('tentang'))
            ->assertOk()
            ->assertSee('<title>Tentang · AcneLens</title>', false)
            ->assertSee('93,33%')
            ->assertSee('94,75%')
            ->assertSee('92,00%')
            ->assertSee('0,8858')
            ->assertSee('280 benar');
    }

    public function test_artikel_yang_tidak_ada_menampilkan_halaman_404(): void
    {
        $this->get('/jurnal/tidak-ada')
            ->assertNotFound()
            ->assertSee('<title>Halaman tidak ditemukan · AcneLens</title>', false)
            ->assertSee('ups,');
    }

    public function test_alamat_yang_tidak_ada_menampilkan_halaman_404(): void
    {
        $this->get('/tidak-ada-sama-sekali')->assertNotFound()->assertSee('ups,');
    }
}
