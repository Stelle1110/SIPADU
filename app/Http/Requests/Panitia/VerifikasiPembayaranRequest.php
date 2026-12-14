<?php

namespace App\Http\Requests\Panitia;

use App\Enums\StatusPembayaran;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifikasiPembayaranRequest extends FormRequest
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
     * Catatan: keputusan hanya boleh berhasil atau ditolak. Status
     * menunggu_verifikasi tidak dapat dipilih karena bukan keputusan verifikasi.
     *
     * Catatan: perhitungan keuangan, anti-overpayment, pemeriksaan panitia aktif,
     * dan penulisan riwayat verifikasi tetap menjadi tanggung jawab
     * TagihanService::verifikasiPembayaran().
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'keputusan' => [
                'required',
                'string',
                Rule::in([
                    StatusPembayaran::Berhasil->value,
                    StatusPembayaran::Ditolak->value,
                ]),
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:1000',
                'required_if:keputusan,'.StatusPembayaran::Ditolak->value,
            ],

            // Kolom internal yang tidak boleh dikirim pengguna.
            'status' => ['prohibited'],
            'panitia_id' => ['prohibited'],
            'pembayaran_id' => ['prohibited'],
            'kode_pembayaran' => ['prohibited'],
            'jumlah_bayar' => ['prohibited'],
            'tanggal_verifikasi' => ['prohibited'],
            'bukti_pembayaran' => ['prohibited'],
            'nama_file' => ['prohibited'],
            'ukuran_file' => ['prohibited'],
            'tipe_file' => ['prohibited'],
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
            'keputusan.required' => 'Keputusan verifikasi wajib dipilih.',
            'keputusan.string' => 'Keputusan verifikasi tidak valid.',
            'keputusan.in' => 'Keputusan verifikasi hanya boleh Berhasil atau Ditolak.',

            'catatan.string' => 'Catatan harus berupa teks yang valid.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
            'catatan.required_if' => 'Catatan wajib diisi ketika pembayaran ditolak.',

            'status.prohibited' => 'Status pembayaran tidak boleh diisi langsung.',
            'panitia_id.prohibited' => 'Panitia tidak boleh diisi langsung.',
            'pembayaran_id.prohibited' => 'Pembayaran tidak boleh diisi langsung.',
            'kode_pembayaran.prohibited' => 'Kode pembayaran tidak boleh diisi langsung.',
            'jumlah_bayar.prohibited' => 'Jumlah bayar tidak boleh diisi langsung.',
            'tanggal_verifikasi.prohibited' => 'Tanggal verifikasi tidak boleh diisi langsung.',
            'bukti_pembayaran.prohibited' => 'Path bukti pembayaran tidak boleh diisi langsung.',
            'nama_file.prohibited' => 'Nama file tidak boleh diisi langsung.',
            'ukuran_file.prohibited' => 'Ukuran file tidak boleh diisi langsung.',
            'tipe_file.prohibited' => 'Tipe file tidak boleh diisi langsung.',
        ];
    }
}