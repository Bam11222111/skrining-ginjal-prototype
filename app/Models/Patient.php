<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

class Patient extends Model
{
    public const MAX_ADDITIONAL_PATIENTS = 20;

    /**
     * @var array<string, string>
     */
    public const RIWAYAT_LABELS = [
        'diabetes' => 'Diabetes melitus',
        'hipertensi' => 'Hipertensi',
        'keduanya' => 'Diabetes melitus · Hipertensi',
    ];

    /**
     * @var list<string>
     */
    public const DEMO_CODES = [
        'DEMO-001',
        'DEMO-002',
        'DEMO-003',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kode',
        'usia',
        'riwayat',
        'egfr',
        'tanggal_egfr',
        'acr',
        'tanggal_acr',
        'ada_riwayat_sebelumnya',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'usia' => 'integer',
            'egfr' => 'float',
            'acr' => 'float',
            'tanggal_egfr' => 'date:Y-m-d',
            'tanggal_acr' => 'date:Y-m-d',
            'ada_riwayat_sebelumnya' => 'boolean',
        ];
    }

    /**
     * @return array{
     *     kode: string,
     *     usia: int,
     *     riwayat: string,
     *     egfr: float|null,
     *     acr: float|null,
     *     tanggal_egfr: string|null,
     *     tanggal_acr: string|null,
     *     ada_riwayat_sebelumnya: bool
     * }
     */
    public function toScreeningArray(): array
    {
        return [
            'kode' => $this->kode,
            'usia' => (int) $this->usia,
            'riwayat' => $this->riwayat,
            'egfr' => $this->egfr === null ? null : (float) $this->egfr,
            'acr' => $this->acr === null ? null : (float) $this->acr,
            'tanggal_egfr' => $this->tanggal_egfr?->format('d/m/Y'),
            'tanggal_acr' => $this->tanggal_acr?->format('d/m/Y'),
            'ada_riwayat_sebelumnya' => (bool) $this->ada_riwayat_sebelumnya,
        ];
    }

    /**
     * @param  array{
     *     usia: int|string,
     *     riwayat: string,
     *     egfr?: float|int|string|null,
     *     tanggal_egfr?: string|null,
     *     acr?: float|int|string|null,
     *     tanggal_acr?: string|null
     * }  $data
     */
    public static function createFromScreeningInput(array $data): self
    {
        $additionalCount = self::query()
            ->whereNotIn('kode', self::DEMO_CODES)
            ->count();

        if ($additionalCount >= self::MAX_ADDITIONAL_PATIENTS) {
            throw ValidationException::withMessages([
                'batas' => 'Maksimal '.self::MAX_ADDITIONAL_PATIENTS.' pasien contoh tambahan tersimpan di basis data prototipe.',
            ]);
        }

        $payload = [
            'usia' => (int) $data['usia'],
            'riwayat' => self::RIWAYAT_LABELS[$data['riwayat']],
            'egfr' => isset($data['egfr']) ? (float) $data['egfr'] : null,
            'acr' => isset($data['acr']) ? (float) $data['acr'] : null,
            'tanggal_egfr' => isset($data['tanggal_egfr'])
                ? Carbon::createFromFormat('Y-m-d', $data['tanggal_egfr'])->format('Y-m-d')
                : null,
            'tanggal_acr' => isset($data['tanggal_acr'])
                ? Carbon::createFromFormat('Y-m-d', $data['tanggal_acr'])->format('Y-m-d')
                : null,
            'ada_riwayat_sebelumnya' => false,
        ];

        for ($attempt = 0; $attempt < 3; $attempt++) {
            try {
                return self::query()->create([
                    ...$payload,
                    'kode' => self::nextDemoCode(),
                ]);
            } catch (UniqueConstraintViolationException $exception) {
                if ($attempt === 2) {
                    throw $exception;
                }
            }
        }

        throw new \RuntimeException('Gagal membuat kode pasien contoh.');
    }

    public static function nextDemoCode(): string
    {
        $maxNumber = 3;
        $codes = self::query()
            ->where('kode', 'like', 'DEMO-%')
            ->pluck('kode');

        foreach ($codes as $code) {
            if (preg_match('/^DEMO-(\d+)$/', (string) $code, $matches) === 1) {
                $maxNumber = max($maxNumber, (int) $matches[1]);
            }
        }

        return 'DEMO-'.str_pad((string) ($maxNumber + 1), 3, '0', STR_PAD_LEFT);
    }
}
