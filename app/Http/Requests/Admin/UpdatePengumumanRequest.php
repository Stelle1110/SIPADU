<?php

namespace App\Http\Requests\Admin;

use App\Enums\KategoriPengumuman;
use App\Enums\StatusPengumuman;
use Illuminate\Validation\Rule;

/**
 * Aturan pembaruan pengumuman.
 *
 * Form edit mengirimkan seluruh field, sehingga aturan pembuatan tetap berlaku
 * untuk kategori dan status. Namun setiap field boleh tidak dikirim; field yang
 * tidak dikirim tidak diubah, sesuai aturan "sometimes" di bawah ini.
 *
 * Perbedaan dengan aturan pembuatan: tanggal_publikasi TIDAK wajib dikirim saat
 * memperbarui menjadi dipublikasikan. Bila tanggalnya tidak disertakan,
 * PengumumanController mengisinya dengan waktu sekarang. Draft tetap tidak boleh
 * menyimpan tanggal publikasi.
 */
class UpdatePengumumanRequest extends StorePengumumanRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'judul' => ['sometimes', 'required', 'string', 'max:150'],
            'isi' => ['sometimes', 'required', 'string'],
            'kategori' => ['sometimes', 'required', 'string', Rule::in(KategoriPengumuman::values())],
            'status' => ['sometimes', 'required', 'string', Rule::in(StatusPengumuman::values())],

            // Tanggal publikasi boleh tidak dikirim; Controller mengisinya
            // dengan waktu sekarang bila hasil akhirnya dipublikasikan.
            'tanggal_publikasi' => [
                'nullable',
                'date',
                'prohibited_if:status,'.StatusPengumuman::Draft->value,
            ],

            // Kolom sistem dilarang dikirim pada proses update juga.
            // Sebenarnya sudah terbawa dari parent(), tetapi ditulis ulang
            // secara eksplisit agar perlindungan tidak bergantung pada
            // perilaku array_merge bila array di atas kelak berubah.
            'id' => ['prohibited'],
            'user_id' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ]);
    }
}
