<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Aturan pembuatan akun operasional (Admin dan Panitia PPDB).
 *
 * Catatan: kolom `is_active` tidak diterima dari pengguna. Akun operasional
 * selalu dibuat aktif oleh server melalui PenggunaService.
 *
 * Catatan: role divalidasi memakai allowlist admin/panitia, bukan prohibited,
 * karena Admin memang memilih role saat membuat akun. Role calon_siswa ditolak
 * karena akun calon siswa hanya lahir dari halaman registrasi publik.
 */
class StorePenggunaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Hanya Admin aktif yang boleh membuat akun operasional.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && $user->hasRole(UserRole::Admin)
            && $user->isActive();
    }

    /**
     * Prepare the data for validation.
     *
     * Email dan nama dinormalkan lebih dahulu agar pemeriksaan keunikan email
     * tidak bisa dilewati hanya dengan perbedaan huruf besar/kecil atau spasi.
     */
    protected function prepareForValidation(): void
    {
        $normalisasi = [];

        if ($this->has('email') && is_string($this->input('email'))) {
            $normalisasi['email'] = Str::lower(trim($this->input('email')));
        }

        if ($this->has('name') && is_string($this->input('name'))) {
            $normalisasi['name'] = trim($this->input('name'));
        }

        if ($normalisasi !== []) {
            $this->merge($normalisasi);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Role hanya boleh admin atau panitia. Calon siswa tidak boleh dibuat dari
     * panel Admin karena akun itu memerlukan biodata dan orang tua/wali yang
     * hanya diisi melalui registrasi publik.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],

            // Allowlist role operasional; calon_siswa sengaja tidak disertakan.
            'role' => [
                'required',
                'string',
                Rule::in([
                    UserRole::Admin->value,
                    UserRole::Panitia->value,
                ]),
            ],

            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],

            // Kolom internal yang tidak boleh dikirim pengguna.
            'id' => ['prohibited'],
            'user_id' => ['prohibited'],
            'is_active' => ['prohibited'],
            'email_verified_at' => ['prohibited'],
            'remember_token' => ['prohibited'],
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
            'name.required' => 'Nama pengguna wajib diisi.',
            'name.string' => 'Nama pengguna harus berupa teks yang valid.',
            'name.max' => 'Nama pengguna maksimal 255 karakter.',

            'email.required' => 'Alamat email wajib diisi.',
            'email.string' => 'Alamat email harus berupa teks yang valid.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 255 karakter.',
            'email.unique' => 'Alamat email sudah terdaftar.',

            'role.required' => 'Role pengguna wajib dipilih.',
            'role.string' => 'Role pengguna tidak valid.',
            'role.in' => 'Role pengguna hanya boleh Admin atau Panitia.',

            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks yang valid.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal harus terdiri dari 8 karakter.',
            'password.letters' => 'Password harus mengandung minimal satu huruf.',
            'password.numbers' => 'Password harus mengandung minimal satu angka.',

            'id.prohibited' => 'ID pengguna tidak boleh diisi langsung.',
            'user_id.prohibited' => 'ID pengguna tidak boleh diisi langsung.',
            'is_active.prohibited' => 'Status aktif akun tidak boleh diisi langsung; akun operasional selalu dibuat aktif.',
            'email_verified_at.prohibited' => 'Waktu verifikasi email tidak boleh diisi langsung.',
            'remember_token.prohibited' => 'Remember token tidak boleh diisi langsung.',
            'created_at.prohibited' => 'Waktu dibuat tidak boleh diisi langsung.',
            'updated_at.prohibited' => 'Waktu diperbarui tidak boleh diisi langsung.',
        ];
    }
}
