<?php

namespace App\Http\Requests\Admin;

use App\Enums\KategoriPengumuman;
use App\Enums\StatusPengumuman;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengumumanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Hanya Admin aktif yang boleh membuat pengumuman.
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
     * Catatan: user_id tidak diterima dari pengguna. Pembuat pengumuman
     * diambil dari ID Admin yang sedang login di Controller.
     *
     * Catatan: status dipublikasikan mewajibkan tanggal_publikasi terisi,
     * sedangkan draft tidak boleh memiliki tanggal publikasi.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string'],
            'kategori' => ['required', 'string', Rule::in(KategoriPengumuman::values())],
            'status' => ['required', 'string', Rule::in(StatusPengumuman::values())],
            'tanggal_publikasi' => [
                'nullable',
                'date',
                'required_if:status,'.StatusPengumuman::Dipublikasikan->value,
                'prohibited_if:status,'.StatusPengumuman::Draft->value,
            ],

            // Kolom internal yang tidak boleh dikirim pengguna.
            'id' => ['prohibited'],
            'user_id' => ['prohibited'],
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
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'judul.string' => 'Judul pengumuman harus berupa teks yang valid.',
            'judul.max' => 'Judul pengumuman maksimal 150 karakter.',

            'isi.required' => 'Isi pengumuman wajib diisi.',
            'isi.string' => 'Isi pengumuman harus berupa teks yang valid.',

            'kategori.required' => 'Kategori pengumuman wajib dipilih.',
            'kategori.in' => 'Kategori pengumuman tidak valid.',

            'status.required' => 'Status pengumuman wajib dipilih.',
            'status.in' => 'Status pengumuman tidak valid.',

            'tanggal_publikasi.date' => 'Tanggal publikasi tidak valid.',
            'tanggal_publikasi.required_if' => 'Tanggal publikasi wajib diisi ketika pengumuman dipublikasikan.',
            'tanggal_publikasi.prohibited_if' => 'Tanggal publikasi tidak boleh diisi selama pengumuman masih berstatus draft.',

            'id.prohibited' => 'ID pengumuman tidak boleh diisi langsung.',
            'user_id.prohibited' => 'Pembuat pengumuman tidak boleh diisi langsung.',
            'created_at.prohibited' => 'Waktu dibuat tidak boleh diisi langsung.',
            'updated_at.prohibited' => 'Waktu diperbarui tidak boleh diisi langsung.',
        ];
    }
}
