<?php

namespace Database\Factories;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengumuman>
 */
class PengumumanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kategoriJudul = [
            'informasi_umum' => 'Informasi Umum Penerimaan Peserta Didik Baru SMP',
            'jadwal' => 'Jadwal Pelaksanaan Verifikasi Berkas dan Seleksi PPDB',
            'hasil_seleksi_administrasi' => 'Pengumuman Hasil Seleksi Administrasi PPDB',
            'daftar_ulang' => 'Jadwal dan Persyaratan Daftar Ulang Calon Siswa Diterima',
        ];

        $kategori = fake()->randomElement(array_keys($kategoriJudul));

        return [
            'user_id' => User::factory()->admin(),
            'judul' => $kategoriJudul[$kategori].' '.now()->format('Y'),
            'isi' => fake()->paragraphs(2, true),
            'kategori' => $kategori,
            'status' => 'draft',
            'tanggal_publikasi' => null,
        ];
    }

    /**
     * Set pengumuman dibuat oleh Panitia PPDB.
     */
    public function olehPanitia(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => User::factory()->panitia(),
        ]);
    }

    /**
     * Set status pengumuman menjadi draft dengan tanggal publikasi null.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'tanggal_publikasi' => null,
        ]);
    }

    /**
     * Set status pengumuman menjadi dipublikasikan dengan tanggal publikasi realistis.
     */
    public function dipublikasikan(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'dipublikasikan',
            'tanggal_publikasi' => fake()->dateTimeBetween('-1 week', 'now')->format('Y-m-d H:i:s'),
        ]);
    }
}
