<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Aturan untuk aksi tahun ajaran yang tidak menerima data apa pun.
 *
 * Dipakai oleh aktivasi dan penghapusan tahun ajaran. Sasaran aksi ditentukan
 * sepenuhnya oleh route model binding, sehingga seluruh kolom ditolak bila
 * dikirim melalui formulir.
 */
class TahunAjaranAksiRequest extends FormRequest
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
            'id' => ['prohibited'],
            'nama' => ['prohibited'],
            'tanggal_mulai' => ['prohibited'],
            'tanggal_selesai' => ['prohibited'],
            'status' => ['prohibited'],
            'kelas' => ['prohibited'],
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
            'id.prohibited' => 'ID tahun ajaran tidak boleh diisi langsung.',
            'nama.prohibited' => 'Nama tahun ajaran tidak boleh diubah melalui aksi ini.',
            'tanggal_mulai.prohibited' => 'Tanggal mulai tidak boleh diubah melalui aksi ini.',
            'tanggal_selesai.prohibited' => 'Tanggal selesai tidak boleh diubah melalui aksi ini.',
            'status.prohibited' => 'Status tahun ajaran tidak boleh diisi langsung.',
            'kelas.prohibited' => 'Data kelas tidak boleh dikirim melalui aksi ini.',
            'created_at.prohibited' => 'Waktu dibuat tidak boleh diisi langsung.',
            'updated_at.prohibited' => 'Waktu diperbarui tidak boleh diisi langsung.',
        ];
    }
}
