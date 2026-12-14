<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            TahunAjaranSeeder::class,
            KelasSeeder::class,
            CalonSiswaSeeder::class,
            PendaftaranSeeder::class,
            BerkasSeeder::class,
            TagihanSeeder::class,
            PembayaranSeeder::class,
            VerifikasiPembayaranSeeder::class,
            DaftarUlangSeeder::class,
            PengumumanSeeder::class,
        ]);
    }
}
