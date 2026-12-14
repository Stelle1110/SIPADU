<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\CalonSiswa;
use App\Models\OrangTua;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CalonSiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarSiswa = [
            [
                'email' => 'siswa1@demo.sipadu.sch.id',
                'nik' => '9901010101130001',
                'nama_lengkap' => 'Ahmad Fauzan',
                'jenis_kelamin' => 'laki_laki',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2013-04-12',
                'alamat' => 'Jl. Merdeka Demo No. 1, Bandung',
                'asal_sekolah' => 'SDN Contoh 01 Bandung',
                'no_hp' => '081200000001',
                'dengan_wali' => false,
            ],
            [
                'email' => 'siswa2@demo.sipadu.sch.id',
                'nik' => '9901010101130002',
                'nama_lengkap' => 'Siti Aisyah',
                'jenis_kelamin' => 'perempuan',
                'tempat_lahir' => 'Bogor',
                'tanggal_lahir' => '2013-07-21',
                'alamat' => 'Jl. Sudirman Demo No. 2, Bogor',
                'asal_sekolah' => 'SD Islam Harapan 02 Bogor',
                'no_hp' => '081200000002',
                'dengan_wali' => false,
            ],
            [
                'email' => 'siswa3@demo.sipadu.sch.id',
                'nik' => '9901010101130003',
                'nama_lengkap' => 'Budi Santoso',
                'jenis_kelamin' => 'laki_laki',
                'tempat_lahir' => 'Bekasi',
                'tanggal_lahir' => '2013-09-05',
                'alamat' => 'Jl. Ahmad Yani Demo No. 3, Bekasi',
                'asal_sekolah' => 'SDN Contoh 03 Bekasi',
                'no_hp' => '081200000003',
                'dengan_wali' => false,
            ],
            [
                'email' => 'siswa4@demo.sipadu.sch.id',
                'nik' => '9901010101130004',
                'nama_lengkap' => 'Dewi Lestari',
                'jenis_kelamin' => 'perempuan',
                'tempat_lahir' => 'Depok',
                'tanggal_lahir' => '2013-11-18',
                'alamat' => 'Jl. Margonda Demo No. 4, Depok',
                'asal_sekolah' => 'MI Teladan 04 Depok',
                'no_hp' => '081200000004',
                'dengan_wali' => false,
            ],
            [
                'email' => 'siswa5@demo.sipadu.sch.id',
                'nik' => '9901010101130005',
                'nama_lengkap' => 'Rizky Pratama',
                'jenis_kelamin' => 'laki_laki',
                'tempat_lahir' => 'Cimahi',
                'tanggal_lahir' => '2014-01-25',
                'alamat' => 'Jl. Gatot Subroto Demo No. 5, Cimahi',
                'asal_sekolah' => 'SDN Contoh 05 Cimahi',
                'no_hp' => '081200000005',
                'dengan_wali' => false,
            ],
            [
                'email' => 'siswa6@demo.sipadu.sch.id',
                'nik' => '9901010101130006',
                'nama_lengkap' => 'Nadia Putri',
                'jenis_kelamin' => 'perempuan',
                'tempat_lahir' => 'Tangerang',
                'tanggal_lahir' => '2014-03-09',
                'alamat' => 'Jl. Diponegoro Demo No. 6, Tangerang',
                'asal_sekolah' => 'SD Harapan Bangsa 06',
                'no_hp' => '081200000006',
                'dengan_wali' => false,
            ],
            [
                'email' => 'siswa7@demo.sipadu.sch.id',
                'nik' => '9901010101130007',
                'nama_lengkap' => 'Fajar Nugroho',
                'jenis_kelamin' => 'laki_laki',
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '2013-06-14',
                'alamat' => 'Jl. Pemuda Demo No. 7, Semarang',
                'asal_sekolah' => 'SDN Contoh 07 Semarang',
                'no_hp' => '081200000007',
                'dengan_wali' => true,
            ],
            [
                'email' => 'siswa8@demo.sipadu.sch.id',
                'nik' => '9901010101130008',
                'nama_lengkap' => 'Aulia Rahma',
                'jenis_kelamin' => 'perempuan',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '2013-12-03',
                'alamat' => 'Jl. Malioboro Demo No. 8, Yogyakarta',
                'asal_sekolah' => 'MI Cendekia 08 Yogyakarta',
                'no_hp' => '081200000008',
                'dengan_wali' => true,
            ],
        ];

        $now = now();

        DB::transaction(function () use ($daftarSiswa, $now): void {
            foreach ($daftarSiswa as $item) {
                $user = User::firstOrNew(['email' => $item['email']]);

                if (! $user->exists) {
                    $user->name = $item['nama_lengkap'];
                    $user->password = Hash::make('password');
                }

                $user->role = UserRole::CalonSiswa;
                $user->is_active = true;
                $user->email_verified_at ??= $now;
                $user->save();

                $calonSiswa = CalonSiswa::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nik' => $item['nik'],
                        'nama_lengkap' => $item['nama_lengkap'],
                        'jenis_kelamin' => $item['jenis_kelamin'],
                        'tempat_lahir' => $item['tempat_lahir'],
                        'tanggal_lahir' => $item['tanggal_lahir'],
                        'alamat' => $item['alamat'],
                        'asal_sekolah' => $item['asal_sekolah'],
                        'no_hp' => $item['no_hp'],
                    ]
                );

                if ($calonSiswa->orangTua()->doesntExist()) {
                    $orangTuaFactory = OrangTua::factory()->state([
                        'calon_siswa_id' => $calonSiswa->id,
                    ]);

                    if ($item['dengan_wali']) {
                        $orangTuaFactory = $orangTuaFactory->denganWali();
                    }

                    $orangTuaFactory->create();
                }
            }
        });
    }
}
