<?php

namespace Tests\Feature;

use App\CfHipotesis;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CfHipotesisTest extends TestCase
{
    use RefreshDatabase;

    public function test_draft_form_contains_all_questions_and_separate_example_link(): void
    {
        $response = $this->get(route('hipotesis.form'))->assertOk()->assertSee('simulasi PGK contoh');
        foreach (config('cf_hipotesis.bukti') as $kode => $bukti) {
            $response->assertSee('jawaban['.$kode.']', false)->assertSee($bukti['sumber']);
            $this->assertNull($bukti['bobot']);
            $this->assertNull($bukti['arah']);
        }
        $this->get(route('simulasi.form'))->assertSee(route('hipotesis.form'));
    }

    public function test_each_hypothesis_remains_null_with_positive_answers_and_exact_mapping(): void
    {
        $jawaban = array_fill_keys(array_keys(config('cf_hipotesis.bukti')), 'ya');
        $result = app(CfHipotesis::class)->tinjau($jawaban);
        $expected = [
            'H01' => ['B01', 'B02', 'B03', 'B04'],
            'H02' => ['B05', 'B06', 'B07', 'B08'],
            'H03' => ['B09', 'B10', 'B11'],
            'H04' => ['B12', 'B13', 'B14', 'B15'],
        ];
        $this->assertSame(array_keys($expected), array_keys($result));
        foreach ($expected as $kode => $ids) {
            $this->assertNull($result[$kode]['nilai']);
            $this->assertSame($ids, $result[$kode]['bobot_kosong']);
            $this->assertSame($ids, array_keys($result[$kode]['jejak']));
        }
        $this->post(route('hipotesis.tinjau'), ['jawaban' => $jawaban])
            ->assertOk()->assertSee('Belum dapat dihitung')->assertSee('Cetak / Simpan PDF')
            ->assertSee('cetak.css')->assertSee('Bobot kosong: B12, B13, B14, B15');
    }

    public function test_unknown_negative_and_not_performed_are_distinct_and_missing_is_unknown(): void
    {
        $result = app(CfHipotesis::class)->tinjau(['B01' => 'tidak', 'B02' => 'tidak_dilakukan', 'B03' => 'tersedia']);
        $this->assertSame('tidak', $result['H01']['jejak']['B01']['jawaban']);
        $this->assertSame('tidak_dilakukan', $result['H01']['jejak']['B02']['jawaban']);
        $this->assertSame('tersedia', $result['H01']['jejak']['B03']['jawaban']);
        $this->assertSame('belum_diketahui', $result['H01']['jejak']['B04']['jawaban']);
        $this->post(route('hipotesis.tinjau'), ['jawaban' => []])->assertOk()->assertSee('Belum diketahui')->assertSee('Belum dapat dihitung');
    }

    public function test_invalid_answers_unknown_codes_and_client_weights_are_rejected(): void
    {
        foreach ([['B01' => 'invalid'], ['B01' => ['ya']], ['B99' => 'ya'], ['B01' => null]] as $jawaban) {
            $this->postJson(route('hipotesis.tinjau'), ['jawaban' => $jawaban])->assertUnprocessable();
        }
        $this->postJson(route('hipotesis.tinjau'), ['jawaban' => 'ya'])->assertUnprocessable();
        $this->postJson(route('hipotesis.tinjau'), [])->assertUnprocessable();
        $this->postJson(route('hipotesis.tinjau'), ['jawaban' => [], 'bobot' => 0.8, 'disetujui' => true])
            ->assertUnprocessable()->assertJsonValidationErrors(['bobot', 'disetujui']);
    }

    public function test_filling_weights_or_approval_alone_cannot_activate_unreviewed_math(): void
    {
        config(['cf_hipotesis.disetujui' => true, 'cf_hipotesis.bukti.B01.bobot' => 0.8]);
        $hasil = app(CfHipotesis::class)->tinjau(['B01' => 'ya']);
        $this->assertNull($hasil['H01']['nilai']);
        $this->assertNull($hasil['H01']['jejak']['B01']['kontribusi']);
        $this->assertNotContains('B01', $hasil['H01']['bobot_kosong']);
    }
}
