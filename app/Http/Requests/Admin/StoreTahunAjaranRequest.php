<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Aturan penyimpanan tahun ajaran baru.
 *
 * Kolom `status` tidak diterima dari pengguna: tahun ajaran selalu dibuat
 * tidak aktif, dan hanya dapat diaktifkan melalui aksi aktivasi tersendiri.
 */
class StoreTahunAjaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Hanya Admin aktif yang boleh mengelola tahun ajaran.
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
            'nama' => ['required', 'string', 'max:255', Rule::unique('tahun_ajaran', 'nama')],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],

            // Kolom internal yang tidak boleh dikirim pengguna.
            'id' => ['prohibited'],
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
            'nama.required' => 'Nama tahun ajaran wajib diisi.',
            'nama.string' => 'Nama tahun ajaran harus berupa teks yang valid.',
            'nama.max' => 'Nama tahun ajaran maksimal 255 karakter.',
            'nama.unique' => 'Nama tahun ajaran sudah digunakan. Gunakan nama lain.',

            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date' => 'Tanggal mulai tidak valid.',

            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.date' => 'Tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',

            'id.prohibited' => 'ID tahun ajaran tidak boleh diisi langsung.',
            'status.prohibited' => 'Status tahun ajaran tidak boleh diisi langsung. Gunakan aksi aktivasi.',
            'kelas.prohibited' => 'Data kelas tidak boleh dikirim melalui formulir tahun ajaran.',
            'created_at.prohibited' => 'Waktu dibuat tidak boleh diisi langsung.',
            'updated_at.prohibited' => 'Waktu diperbarui tidak boleh diisi langsung.',
        ];
    }
}
