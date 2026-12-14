<?php

namespace App\Http\Requests\Siswa;

use App\Enums\MetodePembayaran;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePembayaranRequest extends FormRequest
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
     * Catatan: aturan kapasitas dan anti-overpayment tidak diduplikasi di sini.
     * Pemeriksaan tersebut menjadi tanggung jawab TagihanService::catatPembayaran()
     * yang berjalan di dalam transaksi database dengan baris tagihan terkunci.
     *
     * Catatan: tagihan_id hanya divalidasi keberadaannya. Kepemilikan tagihan
     * diperiksa di controller melalui rantai tagihan -> pendaftaran -> calon siswa
     * -> user, bukan di sini.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'tagihan_id' => ['required', 'integer', 'exists:tagihan,id'],

            'metode_pembayaran' => [
                'required',
                'string',
                Rule::enum(MetodePembayaran::class),
            ],

            'jumlah_bayar' => ['required', 'integer', 'min:1', 'max:999999999999'],

            'nomor_referensi' => ['nullable', 'string', 'max:100'],

            'bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],

            'catatan' => ['nullable', 'string', 'max:1000'],

            // Kolom internal yang tidak boleh dikirim pengguna.
            'status' => ['prohibited'],
            'kode_pembayaran' => ['prohibited'],
            'panitia_id' => ['prohibited'],
            'bukti_pembayaran' => ['prohibited'],
            'nama_file' => ['prohibited'],
            'ukuran_file' => ['prohibited'],
            'tipe_file' => ['prohibited'],
            'total_tagihan' => ['prohibited'],
            'tanggal_pembayaran' => ['prohibited'],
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
            'tagihan_id.required' => 'Tagihan wajib dipilih.',
            'tagihan_id.integer' => 'Tagihan yang dipilih tidak valid.',
            'tagihan_id.exists' => 'Tagihan yang dipilih tidak ditemukan.',

            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.string' => 'Metode pembayaran tidak valid.',
            'metode_pembayaran.enum' => 'Metode pembayaran hanya boleh QRIS atau Transfer Bank.',

            'jumlah_bayar.required' => 'Nominal pembayaran wajib diisi.',
            'jumlah_bayar.integer' => 'Nominal pembayaran harus berupa angka bulat.',
            'jumlah_bayar.min' => 'Nominal pembayaran harus lebih besar dari nol.',
            'jumlah_bayar.max' => 'Nominal pembayaran terlalu besar.',

            'nomor_referensi.string' => 'Nomor referensi harus berupa teks yang valid.',
            'nomor_referensi.max' => 'Nomor referensi maksimal 100 karakter.',

            'bukti.file' => 'Bukti pembayaran harus berupa file yang valid.',
            'bukti.mimes' => 'Bukti pembayaran harus berupa PDF, JPG, JPEG, atau PNG.',
            'bukti.max' => 'Ukuran bukti pembayaran maksimal 2 MB (2048 KB).',

            'catatan.string' => 'Catatan harus berupa teks yang valid.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',

            'status.prohibited' => 'Status pembayaran tidak boleh diisi langsung.',
            'kode_pembayaran.prohibited' => 'Kode pembayaran tidak boleh diisi langsung.',
            'panitia_id.prohibited' => 'Panitia tidak boleh diisi langsung.',
            'bukti_pembayaran.prohibited' => 'Path bukti pembayaran tidak boleh diisi langsung.',
            'nama_file.prohibited' => 'Nama file tidak boleh diisi langsung.',
            'ukuran_file.prohibited' => 'Ukuran file tidak boleh diisi langsung.',
            'tipe_file.prohibited' => 'Tipe file tidak boleh diisi langsung.',
            'total_tagihan.prohibited' => 'Total tagihan tidak boleh diubah dari form.',
            'tanggal_pembayaran.prohibited' => 'Tanggal pembayaran tidak boleh diisi langsung.',
        ];
    }
}