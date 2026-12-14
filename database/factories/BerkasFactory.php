<?php

namespace Database\Factories;

use App\Models\Berkas;
use App\Models\Pendaftaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Berkas>
 */
class BerkasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisBerkas = fake()->randomElement([
            'kartu_keluarga',
            'akta_kelahiran',
            'ijazah_skl',
            'pas_foto',
            'rapor',
        ]);

        $isImage = $jenisBerkas === 'pas_foto';
        $extension = $isImage ? 'jpg' : 'pdf';
        $namaFile = $jenisBerkas.'_'.fake()->unique()->lexify('??????').'.'.$extension;

        return [
            'pendaftaran_id' => Pendaftaran::factory(),
            'jenis_berkas' => $jenisBerkas,
            'nama_file' => $namaFile,
            'path_file' => 'berkas/'.now()->format('Y').'/'.$namaFile,
            'ukuran_file' => fake()->numberBetween(50_000, 2_000_000),
            'tipe_file' => $isImage ? 'image/jpeg' : 'application/pdf',
            'status_verifikasi' => 'menunggu',
            'catatan_verifikasi' => null,
        ];
    }

    /**
     * Set status verifikasi berkas menjadi menunggu.
     */
    public function menunggu(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_verifikasi' => 'menunggu',
        ]);
    }
}
