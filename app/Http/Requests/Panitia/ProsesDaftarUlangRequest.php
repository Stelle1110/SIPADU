<?php

namespace App\Http\Requests\Panitia;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

class ProsesDaftarUlangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && $user->hasRole(UserRole::Panitia)
            && $user->isActive();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Catatan: status tujuan tidak diterima dari pengguna. Transisi
     * belum_daftar_ulang -> proses -> selesai ditentukan sepenuhnya oleh
     * DaftarUlangService berdasarkan status daftar ulang saat ini.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'catatan' => ['nullable', 'string', 'max:1000'],

            // Kolom internal yang tidak boleh dikirim pengguna.
            'panitia_id' => ['prohibited'],
            'pendaftaran_id' => ['prohibited'],
            'daftar_ulang_id' => ['prohibited'],
            'status' => ['prohibited'],
            'nomor_daftar_ulang' => ['prohibited'],
            'tanggal_daftar_ulang' => ['prohibited'],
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
            'catatan.string' => 'Catatan harus berupa teks yang valid.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',

            'panitia_id.prohibited' => 'Panitia tidak boleh diisi langsung.',
            'pendaftaran_id.prohibited' => 'Pendaftaran tidak boleh diisi langsung.',
            'daftar_ulang_id.prohibited' => 'Daftar ulang tidak boleh diisi langsung.',
            'status.prohibited' => 'Status daftar ulang tidak boleh diisi langsung.',
            'nomor_daftar_ulang.prohibited' => 'Nomor daftar ulang tidak boleh diisi langsung.',
            'tanggal_daftar_ulang.prohibited' => 'Tanggal daftar ulang tidak boleh diisi langsung.',
        ];
    }
}