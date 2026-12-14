<?php

namespace Database\Factories;

use App\Models\Berkas;
use App\Models\User;
use App\Models\VerifikasiBerkas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VerifikasiBerkas>
 */
class VerifikasiBerkasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'berkas_id' => Berkas::factory(),
            'panitia_id' => User::factory()->panitia(),
            'status' => 'menunggu',
            'catatan' => fake()->sentence(),
            'tanggal_verifikasi' => null,
        ];
    }
}
