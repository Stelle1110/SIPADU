<?php

namespace Database\Factories;

use App\Models\Pendaftaran;
use App\Models\Tagihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tagihan>
 */
class TagihanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisTagihan = fake()->randomElement([
            'biaya_pendaftaran',
            'daftar_ulang',
            'uang_pangkal',
            'seragam',
        ]);

        $tanggalTagihan = fake()->dateTimeBetween('-1 month', 'now');
        $tanggalJatuhTempo = (clone $tanggalTagihan)->modify('+14 days');

        return [
            'pendaftaran_id' => Pendaftaran::factory(),
            'nomor_tagihan' => 'INV-'.now()->format('Y').'-'.fake()->unique()->numerify('#####'),
            'jenis_tagihan' => $jenisTagihan,
            'deskripsi' => 'Tagihan '.str_replace('_', ' ', $jenisTagihan).' PPDB',
            'total_tagihan' => fake()->numberBetween(150, 3500) * 1000,
            'status' => 'belum_dibayar',
            'tanggal_tagihan' => $tanggalTagihan->format('Y-m-d'),
            'tanggal_jatuh_tempo' => $tanggalJatuhTempo->format('Y-m-d'),
        ];
    }

    /**
     * Set status tagihan menjadi belum_dibayar.
     */
    public function belumDibayar(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'belum_dibayar',
        ]);
    }

    /**
     * Set status tagihan menjadi dibayar_sebagian.
     */
    public function dibayarSebagian(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'dibayar_sebagian',
        ]);
    }

    /**
     * Set status tagihan menjadi lunas.
     */
    public function lunas(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'lunas',
        ]);
    }
}
