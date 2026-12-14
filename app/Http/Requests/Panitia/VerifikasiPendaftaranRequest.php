<?php

namespace App\Http\Requests\Panitia;

use App\Enums\StatusPendaftaran;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifikasiPendaftaranRequest extends FormRequest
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
     * Catatan: keputusan hanya boleh diterima atau ditolak. Status
     * menunggu_verifikasi tidak dapat dipilih karena bukan keputusan verifikasi.
     *
     * Catatan: pemeriksaan kelengkapan lima berkas wajib, kelengkapan identitas,
     * transisi status, panitia aktif, penyesuaian kuota, dan penulisan riwayat
     * tetap menjadi tanggung jawab PendaftaranService::verifikasiPendaftaran().
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    StatusPendaftaran::Diterima->value,
                    StatusPendaftaran::Ditolak->value,
                ]),
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:1000',
                'required_if:status,'.StatusPendaftaran::Ditolak->value,
                'not_regex:/^\s*$/',
            ],

            // Kolom internal yang tidak boleh dikirim pengguna.
            'panitia_id' => ['prohibited'],
            'pendaftaran_id' => ['prohibited'],
            'calon_siswa_id' => ['prohibited'],
            'kelas_id' => ['prohibited'],
            'nomor_pendaftaran' => ['prohibited'],
            'tanggal_pendaftaran' => ['prohibited'],
            'tanggal_verifikasi' => ['prohibited'],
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
            'status.required' => 'Keputusan verifikasi pendaftaran wajib dipilih.',
            'status.string' => 'Keputusan verifikasi pendaftaran tidak valid.',
            'status.in' => 'Keputusan verifikasi pendaftaran hanya boleh Diterima atau Ditolak.',

            'catatan.string' => 'Catatan harus berupa teks yang valid.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
            'catatan.required_if' => 'Catatan wajib diisi ketika pendaftaran ditolak.',
            'catatan.not_regex' => 'Catatan tidak boleh hanya berisi spasi.',

            'panitia_id.prohibited' => 'Panitia tidak boleh diisi langsung.',
            'pendaftaran_id.prohibited' => 'Pendaftaran tidak boleh diisi langsung.',
            'calon_siswa_id.prohibited' => 'Calon siswa tidak boleh diisi langsung.',
            'kelas_id.prohibited' => 'Kelas tidak boleh diisi langsung.',
            'nomor_pendaftaran.prohibited' => 'Nomor pendaftaran tidak boleh diisi langsung.',
            'tanggal_pendaftaran.prohibited' => 'Tanggal pendaftaran tidak boleh diisi langsung.',
            'tanggal_verifikasi.prohibited' => 'Tanggal verifikasi tidak boleh diisi langsung.',
        ];
    }
}