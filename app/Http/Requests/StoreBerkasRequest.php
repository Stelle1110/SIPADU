<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBerkasRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && $user->hasRole(UserRole::CalonSiswa)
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
            'jenis_berkas' => [
                'required',
                'string',
                Rule::in([
                    'kartu_keluarga',
                    'akta_kelahiran',
                    'ijazah_skl',
                    'pas_foto',
                    'rapor',
                ]),
            ],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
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
            'jenis_berkas.required' => 'Jenis berkas wajib dipilih.',
            'jenis_berkas.string' => 'Jenis berkas harus berupa teks yang valid.',
            'jenis_berkas.in' => 'Jenis berkas yang dipilih tidak valid.',

            'file.required' => 'File berkas wajib diunggah.',
            'file.file' => 'Dokumen yang diunggah harus berupa file yang valid.',
            'file.mimes' => 'Format file harus berupa PDF, JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran file maksimal adalah 2 MB (2048 KB).',
        ];
    }
}
