<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kelas>
 */
class KelasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tahun_ajaran_id' => TahunAjaran::factory(),
            'nama_kelas' => fake()->randomElement([
                'VII-A',
                'VII-B',
                'VIII-A',
                'VIII-B',
                'IX-A',
                'IX-B',
            ]),
            'kuota' => fake()->numberBetween(20, 36),
            'terisi' => 0,
            'status' => true,
        ];
    }

    /**
     * Menandai kelas sebagai nonaktif.
     */
    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => false,
        ]);
    }
}
