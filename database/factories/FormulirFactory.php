<?php

namespace Database\Factories;

use App\Models\Formulir;
use App\Models\Pendaftaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Formulir>
 */
class FormulirFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pendaftaran_id' => Pendaftaran::factory(),
            'tinggi_badan' => fake()->numberBetween(135, 175),
            'berat_badan' => fake()->numberBetween(30, 70),
            'riwayat_penyakit' => fake()->optional(0.2)->sentence(),
            'kebutuhan_khusus' => fake()->optional(0.15)->sentence(),
            'prestasi' => fake()->optional(0.4)->sentence(),
            'informasi_tambahan' => fake()->optional(0.3)->sentence(),
        ];
    }
}
