<?php

namespace Database\Factories;

use App\Models\DaftarUlang;
use App\Models\Pendaftaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DaftarUlang>
 */
class DaftarUlangFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pendaftaran_id' => Pendaftaran::factory()->diterima(),
            'nomor_daftar_ulang' => 'DU-'.now()->format('Y').'-'.fake()->unique()->numerify('#####'),
            'tanggal_daftar_ulang' => fake()->dateTimeBetween('-2 weeks', 'now')->format('Y-m-d'),
            'status' => 'belum_daftar_ulang',
            'catatan' => null,
        ];
    }

    /**
     * Set status daftar ulang menjadi belum_daftar_ulang.
     */
    public function belumDaftarUlang(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'belum_daftar_ulang',
        ]);
    }

    /**
     * Set status daftar ulang menjadi proses.
     */
    public function proses(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'proses',
        ]);
    }

    /**
     * Set status daftar ulang menjadi selesai.
     */
    public function selesai(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'selesai',
        ]);
    }

    /**
     * Set status daftar ulang menjadi dibatalkan.
     */
    public function dibatalkan(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'dibatalkan',
        ]);
    }
}
