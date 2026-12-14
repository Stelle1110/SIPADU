<?php

namespace Database\Factories;

use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TahunAjaran>
 */
class TahunAjaranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tahunMulai = fake()->unique()->numberBetween(2020, 2199);
        $tahunSelesai = $tahunMulai + 1;

        return [
            'nama' => "{$tahunMulai}/{$tahunSelesai}",
            'tanggal_mulai' => sprintf('%04d-07-01', $tahunMulai),
            'tanggal_selesai' => sprintf('%04d-06-30', $tahunSelesai),
            'status' => false,
        ];
    }

    /**
     * Menandai tahun ajaran sebagai aktif.
     */
    public function aktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => true,
        ]);
    }
}
