<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('email') && is_string($this->input('email'))) {
            $this->merge([
                'email' => Str::lower(trim($this->input('email'))),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $phoneRules = ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'];

        return [
            // Akun pengguna
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],

            // Biodata calon siswa
            'nik' => ['required', 'digits:16', 'unique:calon_siswa,nik'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['laki_laki', 'perempuan'])],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'alamat' => ['required', 'string', 'max:1000'],
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'no_hp' => $phoneRules,

            // Data orang tua / wali
            'nama_ayah' => ['required', 'string', 'max:255'],
            'pekerjaan_ayah' => ['nullable', 'string', 'max:255'],
            'nama_ibu' => ['required', 'string', 'max:255'],
            'pekerjaan_ibu' => ['nullable', 'string', 'max:255'],
            'nama_wali' => ['nullable', 'string', 'max:255'],
            'pekerjaan_wali' => ['nullable', 'string', 'max:255'],
            'no_hp_orang_tua' => $phoneRules,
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
            'email.required' => 'Alamat email wajib diisi.',
            'email.string' => 'Alamat email harus berupa teks yang valid.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 255 karakter.',
            'email.unique' => 'Alamat email sudah terdaftar.',

            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks yang valid.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal harus terdiri dari 8 karakter.',
            'password.letters' => 'Password harus mengandung minimal satu huruf.',
            'password.numbers' => 'Password harus mengandung minimal satu angka.',

            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar pada sistem.',

            'nama_lengkap.required' => 'Nama lengkap calon siswa wajib diisi.',
            'nama_lengkap.string' => 'Nama lengkap harus berupa teks yang valid.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 255 karakter.',

            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus bernilai laki_laki atau perempuan.',

            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tempat_lahir.string' => 'Tempat lahir harus berupa teks yang valid.',
            'tempat_lahir.max' => 'Tempat lahir maksimal 255 karakter.',

            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',

            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'alamat.string' => 'Alamat harus berupa teks yang valid.',
            'alamat.max' => 'Alamat maksimal 1000 karakter.',

            'asal_sekolah.required' => 'Asal sekolah wajib diisi.',
            'asal_sekolah.string' => 'Asal sekolah harus berupa teks yang valid.',
            'asal_sekolah.max' => 'Asal sekolah maksimal 255 karakter.',

            'no_hp.required' => 'Nomor HP calon siswa wajib diisi.',
            'no_hp.string' => 'Nomor HP calon siswa harus berupa teks yang valid.',
            'no_hp.max' => 'Nomor HP calon siswa maksimal 20 karakter.',
            'no_hp.regex' => 'Format nomor HP calon siswa tidak valid.',

            'nama_ayah.required' => 'Nama ayah wajib diisi.',
            'nama_ayah.string' => 'Nama ayah harus berupa teks yang valid.',
            'nama_ayah.max' => 'Nama ayah maksimal 255 karakter.',

            'pekerjaan_ayah.string' => 'Pekerjaan ayah harus berupa teks yang valid.',
            'pekerjaan_ayah.max' => 'Pekerjaan ayah maksimal 255 karakter.',

            'nama_ibu.required' => 'Nama ibu wajib diisi.',
            'nama_ibu.string' => 'Nama ibu harus berupa teks yang valid.',
            'nama_ibu.max' => 'Nama ibu maksimal 255 karakter.',

            'pekerjaan_ibu.string' => 'Pekerjaan ibu harus berupa teks yang valid.',
            'pekerjaan_ibu.max' => 'Pekerjaan ibu maksimal 255 karakter.',

            'nama_wali.string' => 'Nama wali harus berupa teks yang valid.',
            'nama_wali.max' => 'Nama wali maksimal 255 karakter.',

            'pekerjaan_wali.string' => 'Pekerjaan wali harus berupa teks yang valid.',
            'pekerjaan_wali.max' => 'Pekerjaan wali maksimal 255 karakter.',

            'no_hp_orang_tua.required' => 'Nomor HP orang tua atau wali wajib diisi.',
            'no_hp_orang_tua.string' => 'Nomor HP orang tua atau wali harus berupa teks yang valid.',
            'no_hp_orang_tua.max' => 'Nomor HP orang tua atau wali maksimal 20 karakter.',
            'no_hp_orang_tua.regex' => 'Format nomor HP orang tua atau wali tidak valid.',
        ];
    }
}
