<?php

namespace Database\Factories;

use App\Models\Pembayaran;
use App\Models\User;
use App\Models\VerifikasiPembayaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VerifikasiPembayaran>
 */
class VerifikasiPembayaranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pembayaran_id' => Pembayaran::factory(),
            'panitia_id' => User::factory()->panitia(),
            'status' => 'berhasil',
            'catatan' => fake()->sentence(),
            'tanggal_verifikasi' => fake()->dateTimeBetween('-1 week', 'now')->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Set status verifikasi pembayaran menjadi berhasil.
     */
    public function berhasil(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'berhasil',
            'tanggal_verifikasi' => $attributes['tanggal_verifikasi'] ?? now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Set status verifikasi pembayaran menjadi ditolak.
     */
    public function ditolak(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'ditolak',
            'catatan' => fake()->sentence(),
            'tanggal_verifikasi' => $attributes['tanggal_verifikasi'] ?? now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Set status verifikasi pembayaran menjadi menunggu_verifikasi dengan tanggal null.
     */
    public function menungguVerifikasi(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'menunggu_verifikasi',
            'tanggal_verifikasi' => null,
        ]);
    }
}
