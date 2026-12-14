<?php

namespace App\Http\Requests\Siswa;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

class UpsertFormulirRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'tinggi_badan' => ['nullable', 'integer', 'min:50', 'max:250'],
            'berat_badan' => ['nullable', 'integer', 'min:2', 'max:200'],
            'riwayat_penyakit' => ['nullable', 'string', 'max:2000'],
            'kebutuhan_khusus' => ['nullable', 'string', 'max:2000'],
            'prestasi' => ['nullable', 'string', 'max:2000'],
            'informasi_tambahan' => ['nullable', 'string', 'max:2000'],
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
            'tinggi_badan.integer' => 'Tinggi badan harus berupa bilangan bulat.',
            'tinggi_badan.min' => 'Tinggi badan minimal 50 cm.',
            'tinggi_badan.max' => 'Tinggi badan maksimal 250 cm.',

            'berat_badan.integer' => 'Berat badan harus berupa bilangan bulat.',
            'berat_badan.min' => 'Berat badan minimal 2 kg.',
            'berat_badan.max' => 'Berat badan maksimal 200 kg.',

            'riwayat_penyakit.string' => 'Riwayat penyakit harus berupa teks yang valid.',
            'riwayat_penyakit.max' => 'Riwayat penyakit maksimal 2000 karakter.',

            'kebutuhan_khusus.string' => 'Kebutuhan khusus harus berupa teks yang valid.',
            'kebutuhan_khusus.max' => 'Kebutuhan khusus maksimal 2000 karakter.',

            'prestasi.string' => 'Prestasi harus berupa teks yang valid.',
            'prestasi.max' => 'Prestasi maksimal 2000 karakter.',

            'informasi_tambahan.string' => 'Informasi tambahan harus berupa teks yang valid.',
            'informasi_tambahan.max' => 'Informasi tambahan maksimal 2000 karakter.',
        ];
    }
}
