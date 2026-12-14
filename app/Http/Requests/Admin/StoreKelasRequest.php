<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Aturan penyimpanan kelas baru.
 *
 * Kolom `terisi` tidak diterima dari pengguna. Nilainya hanya dikelola oleh
 * sistem pendaftaran, sehingga kuota dan keterisian tetap konsisten.
 */
class StoreKelasRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Hanya Admin aktif yang boleh mengelola kelas.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && $user->hasRole(UserRole::Admin)
            && $user->isActive();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Nama kelas unik di dalam satu tahun ajaran, sesuai unique constraint
     * (tahun_ajaran_id, nama_kelas) pada tabel kelas.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'tahun_ajaran_id' => ['required', 'integer', Rule::exists('tahun_ajaran', 'id')],
            'nama_kelas' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas', 'nama_kelas')
                    ->where('tahun_ajaran_id', (int) $this->input('tahun_ajaran_id')),
            ],
            'kuota' => ['required', 'integer', 'min:1', 'max:10000'],
            'status' => ['required', 'boolean'],

            // Kolom internal yang tidak boleh dikirim pengguna.
            'id' => ['prohibited'],
            'terisi' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    /**
     * Get custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib dipilih.',
            'tahun_ajaran_id.integer' => 'Pilihan tahun ajaran tidak valid.',
            'tahun_ajaran_id.exists' => 'Tahun ajaran yang dipilih tidak ditemukan.',

            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.string' => 'Nama kelas harus berupa teks yang valid.',
            'nama_kelas.max' => 'Nama kelas maksimal 255 karakter.',
            'nama_kelas.unique' => 'Nama kelas sudah digunakan pada tahun ajaran ini. Gunakan nama lain.',

            'kuota.required' => 'Kuota wajib diisi.',
            'kuota.integer' => 'Kuota harus berupa angka bulat.',
            'kuota.min' => 'Kuota minimal 1.',
            'kuota.max' => 'Kuota maksimal 10000.',

            'status.required' => 'Status kelas wajib dipilih.',
            'status.boolean' => 'Status kelas tidak valid.',

            'id.prohibited' => 'ID kelas tidak boleh diisi langsung.',
            'terisi.prohibited' => 'Jumlah terisi tidak boleh diisi langsung; nilainya dihitung otomatis oleh sistem pendaftaran.',
            'created_at.prohibited' => 'Waktu dibuat tidak boleh diisi langsung.',
            'updated_at.prohibited' => 'Waktu diperbarui tidak boleh diisi langsung.',
        ];
    }
}
