<?php

namespace Database\Factories;

use App\Models\CalonSiswa;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pendaftaran>
 */
class PendaftaranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'calon_siswa_id' => CalonSiswa::factory(),
            'kelas_id' => Kelas::factory(),
            'nomor_pendaftaran' => 'PPDB-'.now()->format('Y').'-'.fake()->unique()->numerify('#####'),
            'tanggal_pendaftaran' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'status' => 'menunggu_verifikasi',
            'catatan' => null,
        ];
    }

    /**
     * Set status pendaftaran menjadi menunggu_verifikasi.
     */
    public function menungguVerifikasi(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'menunggu_verifikasi',
        ]);
    }

    /**
     * Set status pendaftaran menjadi diterima.
     */
    public function diterima(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'diterima',
        ]);
    }
}
