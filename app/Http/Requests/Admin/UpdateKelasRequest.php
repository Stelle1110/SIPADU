<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

/**
 * Aturan pembaruan kelas.
 *
 * Nama kelas diperiksa unik terhadap tahun ajaran TUJUAN, sehingga memindahkan
 * kelas ke tahun ajaran lain tidak menimbulkan bentrok nama yang salah.
 * Baris yang sedang diperbarui dikecualikan dari pemeriksaan keunikan.
 *
 * Dua aturan berikut sengaja TIDAK diperiksa di sini karena bergantung pada
 * keadaan data yang dapat berubah setelah validasi:
 * - kuota tidak boleh lebih kecil daripada `terisi`;
 * - perpindahan tahun ajaran ditolak bila kelas sudah memiliki pendaftaran.
 *
 * Keduanya diperiksa ulang di KelasService::perbarui() di dalam transaksi,
 * di bawah lock baris kelas.
 */
class UpdateKelasRequest extends StoreKelasRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $kelas = $this->route('kelas');

        $rules = parent::rules();

        $rules['nama_kelas'] = [
            'required',
            'string',
            'max:255',
            Rule::unique('kelas', 'nama_kelas')
                ->where('tahun_ajaran_id', (int) $this->input('tahun_ajaran_id'))
                ->ignore($kelas?->id),
        ];

        return $rules;
    }

    /**
     * Get custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return parent::messages();
    }
}
