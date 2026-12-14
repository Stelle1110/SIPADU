<?php

namespace Database\Factories;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    /**
     * Konfigurasi factory.
     *
     * Relasi induk (tagihan dan rantai di atasnya) tidak dibuat otomatis.
     * Tanpa ini, nested factory pada definition() tetap dipanggil dengan
     * create() ketika make() dijalankan, sehingga menyisipkan baris induk
     * ke database meskipun model pembayaran itu sendiri tidak disimpan.
     * Saat create() dipakai, atribut tagihan_id tetap terisi otomatis
     * melalui relasi belongsTo karena kolomnya NOT NULL.
     */
    public function configure(): static
    {
        return $this->withoutParents();
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $metode = fake()->randomElement(['qris', 'transfer_manual']);
        $isQris = $metode === 'qris';
        $buktiPembayaran = $isQris ? null : $this->pathBuktiPembayaran();

        return [
            'tagihan_id' => Tagihan::factory(),
            'kode_pembayaran' => 'PAY-'.now()->format('Y').'-'.fake()->unique()->numerify('####'),
            'metode_pembayaran' => $metode,
            'jumlah_bayar' => fake()->numberBetween(100, 1500) * 1000,
            'tanggal_pembayaran' => fake()->dateTimeBetween('-2 weeks', 'now')->format('Y-m-d H:i:s'),
            'status' => 'menunggu_verifikasi',
            'nomor_referensi' => $isQris ? 'QRIS-'.strtoupper(fake()->bothify('????######')) : null,
            'bukti_pembayaran' => $buktiPembayaran,
            ...$this->metadataBuktiPembayaran($buktiPembayaran),
            'catatan' => null,
        ];
    }

    /**
     * Gunakan metode pembayaran QRIS.
     */
    public function qris(): static
    {
        return $this->state(fn (array $attributes) => [
            'metode_pembayaran' => 'qris',
            'nomor_referensi' => 'QRIS-'.strtoupper(fake()->bothify('????######')),
            'bukti_pembayaran' => null,
            ...$this->metadataBuktiPembayaran(null),
        ]);
    }

    /**
     * Gunakan metode pembayaran transfer manual.
     */
    public function transferManual(): static
    {
        $buktiPembayaran = $this->pathBuktiPembayaran();

        return $this->state(fn (array $attributes) => [
            'metode_pembayaran' => 'transfer_manual',
            'nomor_referensi' => null,
            'bukti_pembayaran' => $buktiPembayaran,
            ...$this->metadataBuktiPembayaran($buktiPembayaran),
        ]);
    }

    /**
     * Set status pembayaran menjadi menunggu_verifikasi.
     */
    public function menungguVerifikasi(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'menunggu_verifikasi',
        ]);
    }

    /**
     * Set status pembayaran menjadi berhasil.
     */
    public function berhasil(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'berhasil',
            'tanggal_pembayaran' => $attributes['tanggal_pembayaran'] ?? now()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Set status pembayaran menjadi ditolak.
     */
    public function ditolak(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'ditolak',
            'catatan' => fake()->sentence(),
        ]);
    }

    /**
     * Hasilkan path simulasi bukti pembayaran transfer manual.
     *
     * Hanya path yang dibuat; file fisik tidak pernah dibuat oleh factory.
     */
    private function pathBuktiPembayaran(): string
    {
        return 'bukti_pembayaran/'.now()->format('Y').'/bukti_'.fake()->unique()->lexify('??????').'.jpg';
    }

    /**
     * Hasilkan metadata simulasi yang selalu konsisten dengan kolom bukti_pembayaran.
     *
     * Bila path null (misalnya pembayaran QRIS), seluruh metadata juga null sehingga
     * tidak ada baris yang tampak memiliki file padahal tidak ada path-nya.
     *
     * @return array{nama_file: string|null, ukuran_file: int|null, tipe_file: string|null}
     */
    private function metadataBuktiPembayaran(?string $buktiPembayaran): array
    {
        if ($buktiPembayaran === null) {
            return [
                'nama_file' => null,
                'ukuran_file' => null,
                'tipe_file' => null,
            ];
        }

        $namaFile = basename($buktiPembayaran);
        $tipeFile = $this->tipeFileDariEkstensi(pathinfo($namaFile, PATHINFO_EXTENSION));

        return [
            'nama_file' => $namaFile,
            'ukuran_file' => fake()->numberBetween(50_000, 2_000_000),
            'tipe_file' => $tipeFile,
        ];
    }

    /**
     * Petakan ekstensi file simulasi ke MIME type yang sesuai.
     */
    private function tipeFileDariEkstensi(string $ekstensi): string
    {
        return match (strtolower($ekstensi)) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }
}
