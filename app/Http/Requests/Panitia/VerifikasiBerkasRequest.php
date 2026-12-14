<?php

namespace App\Http\Requests\Panitia;

use App\Enums\StatusBerkas;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifikasiBerkasRequest extends FormRequest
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
     * Catatan: keputusan hanya boleh disetujui atau ditolak. Status menunggu
     * tidak dapat dipilih karena bukan keputusan verifikasi.
     *
     * Catatan: pemeriksaan kepemilikan berkas, transisi status, panitia aktif,
     * dan penulisan riwayat tetap menjadi tanggung jawab
     * PendaftaranService::verifikasiBerkas().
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
                    StatusBerkas::Disetujui->value,
                    StatusBerkas::Ditolak->value,
                ]),
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:1000',
                'required_if:status,'.StatusBerkas::Ditolak->value,
                'not_regex:/^\s*$/',
            ],

            // Kolom internal yang tidak boleh dikirim pengguna.
            'panitia_id' => ['prohibited'],
            'pendaftaran_id' => ['prohibited'],
            'berkas_id' => ['prohibited'],
            'jenis_berkas' => ['prohibited'],
            'nama_file' => ['prohibited'],
            'path_file' => ['prohibited'],
            'ukuran_file' => ['prohibited'],
            'tipe_file' => ['prohibited'],
            'status_verifikasi' => ['prohibited'],
            'catatan_verifikasi' => ['prohibited'],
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
            'status.required' => 'Keputusan verifikasi berkas wajib dipilih.',
            'status.string' => 'Keputusan verifikasi berkas tidak valid.',
            'status.in' => 'Keputusan verifikasi berkas hanya boleh Disetujui atau Ditolak.',

            'catatan.string' => 'Catatan harus berupa teks yang valid.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
            'catatan.required_if' => 'Catatan wajib diisi ketika berkas ditolak.',
            'catatan.not_regex' => 'Catatan tidak boleh hanya berisi spasi.',

            'panitia_id.prohibited' => 'Panitia tidak boleh diisi langsung.',
            'pendaftaran_id.prohibited' => 'Pendaftaran tidak boleh diisi langsung.',
            'berkas_id.prohibited' => 'Berkas tidak boleh diisi langsung.',
            'jenis_berkas.prohibited' => 'Jenis berkas tidak boleh diisi langsung.',
            'nama_file.prohibited' => 'Nama file tidak boleh diisi langsung.',
            'path_file.prohibited' => 'Path file tidak boleh diisi langsung.',
            'ukuran_file.prohibited' => 'Ukuran file tidak boleh diisi langsung.',
            'tipe_file.prohibited' => 'Tipe file tidak boleh diisi langsung.',
            'status_verifikasi.prohibited' => 'Status verifikasi tidak boleh diisi langsung.',
            'catatan_verifikasi.prohibited' => 'Catatan verifikasi tidak boleh diisi langsung.',
            'tanggal_verifikasi.prohibited' => 'Tanggal verifikasi tidak boleh diisi langsung.',
        ];
    }
}