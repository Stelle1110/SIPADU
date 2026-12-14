<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Aturan perubahan status aktif/nonaktif kelas.
 *
 * Hanya menerima satu kolom, yaitu `status`. Kolom lain tidak boleh dikirim
 * agar kekeliruan formulir tidak mengubah data kelas secara tak terduga.
 */
class UbahStatusKelasRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'boolean'],

            // Kolom lain tidak boleh ikut dikirim pada aksi perubahan status.
            'id' => ['prohibited'],
            'tahun_ajaran_id' => ['prohibited'],
            'nama_kelas' => ['prohibited'],
            'kuota' => ['prohibited'],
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
            'status.required' => 'Status kelas wajib dipilih.',
            'status.boolean' => 'Status kelas tidak valid.',

            'id.prohibited' => 'ID kelas tidak boleh diisi langsung.',
            'tahun_ajaran_id.prohibited' => 'Tahun ajaran tidak boleh diubah melalui aksi perubahan status.',
            'nama_kelas.prohibited' => 'Nama kelas tidak boleh diubah melalui aksi perubahan status.',
            'kuota.prohibited' => 'Kuota tidak boleh diubah melalui aksi perubahan status.',
            'terisi.prohibited' => 'Jumlah terisi tidak boleh diisi langsung.',
            'created_at.prohibited' => 'Waktu dibuat tidak boleh diisi langsung.',
            'updated_at.prohibited' => 'Waktu diperbarui tidak boleh diisi langsung.',
        ];
    }
}
