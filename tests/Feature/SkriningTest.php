<?php

namespace Tests\Feature;

use App\Models\Patient;
use Database\Seeders\PatientSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkriningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PatientSeeder::class);
    }

    public function test_health_db_endpoint_reports_database_status_and_count(): void
    {
        $this->getJson('/health/db')
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'driver' => 'sqlite',
                'patients_count' => 3,
            ]);
    }

    public function test_simulasi_menghitung_contoh_laporan_dan_menandai_data_belum_diketahui(): void
    {
        $jawaban = array_fill_keys(array_keys(config('simulasi_cf.kriteria')), 'tidak_tahu');
        $jawaban['F01'] = 'yakin';
        $jawaban['F02'] = 'cukup_yakin';
        $jawaban['G03'] = 'yakin';

        $this->post('/simulasi-cf', ['kode' => 'DEMO-001', 'jawaban' => $jawaban])
            ->assertRedirect('/simulasi-cf/hasil')->assertSessionHasNoErrors();

        $this->get('/simulasi-cf/hasil')->assertOk()
            ->assertSee('0,9326')->assertSee('13 dari 16 kriteria belum diketahui')
            ->assertSee('bukan probabilitas penyakit')->assertSee('F01')->assertSee('G03')->assertSee('R04')->assertSee('R05')
            ->assertDontSee('Risiko tinggi')
            ->assertSee('Cetak / Simpan PDF')->assertSee('cetak.css')
            ->assertSee('Penggabungan:')->assertSee('0,812800')->assertSee('0,932608')
            ->assertSee('Nefropati diabetik dan nefropati hipertensi')
            ->assertSee('CF per penyakit tambahan belum tersedia.');
    }

    public function test_simulasi_tanpa_bukti_positif_tidak_memberi_nilai_rendah(): void
    {
        $jawaban = array_fill_keys(array_keys(config('simulasi_cf.kriteria')), 'tidak_tahu');

        $this->post('/simulasi-cf', ['kode' => 'DEMO-002', 'jawaban' => $jawaban])->assertRedirect('/simulasi-cf/hasil');

        $this->get('/simulasi-cf/hasil')->assertOk()->assertSee('Belum ada nilai')
            ->assertSee('16 dari 16 kriteria belum diketahui')->assertSee('tidak berarti risiko rendah');
    }

    public function test_simulasi_menolak_pasien_dan_jawaban_yang_tidak_valid(): void
    {
        $jawaban = array_fill_keys(array_keys(config('simulasi_cf.kriteria')), 'tidak_tahu');
        $jawaban['F01'] = 'tidak_valid';

        $this->from('/simulasi-cf')->post('/simulasi-cf', ['kode' => 'BUKAN-PASIEN', 'jawaban' => $jawaban])
            ->assertRedirect('/simulasi-cf')->assertSessionHasErrors(['kode', 'jawaban.F01']);
    }

    public function test_kuesioner_menampilkan_kriteria_dan_memilih_pasien_contoh(): void
    {
        $this->get('/simulasi-cf?pasien=DEMO-002')->assertOk()
            ->assertSee('Kuesioner contoh')->assertSee('F01')->assertSee('G06')->assertSee('P05')
            ->assertSee('DEMO-002')->assertSee('Tidak tahu');
    }

    public function test_simulasi_menolak_jawaban_hilang_dan_kriteria_tambahan(): void
    {
        $jawaban = array_fill_keys(array_keys(config('simulasi_cf.kriteria')), 'tidak_tahu');
        unset($jawaban['G01']);
        $jawaban['LAIN'] = 'yakin';

        $this->from('/simulasi-cf')->post('/simulasi-cf', ['kode' => 'DEMO-001', 'jawaban' => $jawaban])
            ->assertRedirect('/simulasi-cf')->assertSessionHasErrors(['jawaban', 'jawaban.G01']);
    }

    public function test_hasil_tanpa_sesi_simulasi_mengarahkan_ke_kuesioner(): void
    {
        $this->get('/simulasi-cf/hasil')->assertRedirect('/simulasi-cf');
    }

    public function test_pasien_contoh_dan_tanggal_pemeriksaan_tersimpan_di_basis_data(): void
    {
        $this->post('/pasien-contoh', [
            'usia' => 55, 'riwayat' => 'keduanya',
            'egfr' => '71.5', 'tanggal_egfr' => '2026-10-10',
            'acr' => '0', 'tanggal_acr' => '2026-10-12',
        ])->assertRedirect('/')->assertSessionHasNoErrors();

        $this->flushSession();

        $this->get('/?cari=DEMO-004')->assertOk()
            ->assertSee('DEMO-004')->assertSee('71.5')->assertSee('10/10/2026')
            ->assertSee('12/10/2026')->assertSee('R04')->assertSee('R05')
            ->assertDontSee('R02');

        $this->assertDatabaseHas('patients', [
            'kode' => 'DEMO-004',
            'usia' => 55,
            'riwayat' => 'Diabetes melitus · Hipertensi',
        ]);
    }

    public function test_batas_maksimal_pasien_tambahan_diterapkan(): void
    {
        for ($i = 0; $i < Patient::MAX_ADDITIONAL_PATIENTS; $i++) {
            $this->post('/pasien-contoh', [
                'usia' => 50,
                'riwayat' => 'diabetes',
            ])->assertRedirect('/')->assertSessionHasNoErrors();
        }

        $this->from('/')->post('/pasien-contoh', [
            'usia' => 50,
            'riwayat' => 'diabetes',
        ])->assertRedirect('/')->assertSessionHasErrors(['batas']);

        $this->assertSame(3 + Patient::MAX_ADDITIONAL_PATIENTS, Patient::query()->count());
    }

    public function test_pasien_tanpa_egfr_muncul_dalam_penyaring_belum_lengkap(): void
    {
        $this->post('/pasien-contoh', [
            'usia' => 46, 'riwayat' => 'diabetes',
            'acr' => 25, 'tanggal_acr' => '2026-10-12',
        ])->assertRedirect('/')->assertSessionHasNoErrors();

        $this->get('/?status=belum-lengkap')->assertOk()
            ->assertSee('DEMO-004')->assertSee('R01')->assertSee('R03');
    }

    public function test_nilai_harus_memiliki_tanggal_dan_tidak_boleh_negatif(): void
    {
        $this->from('/')->post('/pasien-contoh', [
            'usia' => 50, 'riwayat' => 'hipertensi', 'egfr' => -1, 'acr' => 25,
        ])->assertRedirect('/')->assertSessionHasErrors(['egfr', 'tanggal_egfr', 'tanggal_acr']);

        $this->get('/?cari=DEMO-004')->assertOk()->assertSee('Pasien contoh tidak ditemukan');
    }

    public function test_tanggal_tanpa_nilai_dan_tanggal_masa_depan_ditolak(): void
    {
        $this->from('/')->post('/pasien-contoh', [
            'usia' => 50, 'riwayat' => 'hipertensi',
            'tanggal_egfr' => '2026-10-10', 'acr' => 25, 'tanggal_acr' => '2999-01-01',
        ])->assertRedirect('/')->assertSessionHasErrors(['tanggal_egfr', 'tanggal_acr']);
    }

    public function test_usia_dan_riwayat_wajib_diisi(): void
    {
        $this->from('/')->post('/pasien-contoh', [])
            ->assertRedirect('/')->assertSessionHasErrors(['usia', 'riwayat']);
    }

    public function test_jejak_aturan_ditampilkan_pada_pasien_dengan_acr_belum_tersedia(): void
    {
        $this->get('/?cari=demo-002')->assertOk()
            ->assertSee('R02')
            ->assertSee('Data skrining belum lengkap')
            ->assertSee('R03')
            ->assertSee('Penilaian dibatasi oleh data yang belum tersedia')
            ->assertDontSee('R04');
    }

    public function test_halaman_dan_penyaring_data_fiktif(): void
    {
        $this->get('/')->assertOk()->assertSee('lang="id"', false)
            ->assertSee('Data fiktif')->assertSee('DEMO-001')->assertSee('DEMO-003');
        $this->get('/?cari=demo-002')->assertOk()->assertSee('DEMO-002')->assertDontSee('<strong>DEMO-001</strong>', false);
        $this->get('/?status=belum-lengkap')->assertOk()->assertSee('DEMO-002')->assertDontSee('DEMO-003');
        $this->get('/?cari=tidak-ada')->assertOk()->assertSee('Pasien contoh tidak ditemukan');
        $this->getJson('/?cari[]=x')->assertUnprocessable();
        $this->getJson('/?status=tidak-valid')->assertUnprocessable();
        $this->get('/?cari=%3Cscript%3E')->assertOk()->assertDontSee('<script>', false);
    }
}
