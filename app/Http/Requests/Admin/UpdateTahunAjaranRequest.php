<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

/**
 * Aturan pembaruan tahun ajaran.
 *
 * Sama seperti penyimpanan: kolom `status` tidak diterima dari pengguna.
 * Aturan keunikan nama mengecualikan baris yang sedang diperbarui sehingga
 * menyimpan tanpa mengubah nama tidak dianggap bentrok.
 */
class UpdateTahunAjaranRequest extends StoreTahunAjaranRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $tahunAjaran = $this->route('tahun_ajaran');

        return array_merge(parent::rules(), [
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tahun_ajaran', 'nama')->ignore($tahunAjaran?->id),
            ],
        ]);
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
