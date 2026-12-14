<?php

namespace Database\Factories;

use App\Models\CalonSiswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CalonSiswa>
 */
class CalonSiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->calonSiswa(),
            'nik' => fake()->unique()->numerify('################'),
            'nama_lengkap' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['laki_laki', 'perempuan']),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->dateTimeBetween('-14 years', '-11 years')->format('Y-m-d'),
            'alamat' => fake()->address(),
            'asal_sekolah' => fake()->randomElement(['SDN', 'SD Islam', 'MI']).' '.fake()->city().' '.fake()->numberBetween(1, 10),
            'no_hp' => '08'.fake()->numerify('##########'),
        ];
    }

    /**
     * Set jenis kelamin calon siswa menjadi laki-laki.
     */
    public function lakiLaki(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis_kelamin' => 'laki_laki',
        ]);
    }

    /**
     * Set jenis kelamin calon siswa menjadi perempuan.
     */
    public function perempuan(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis_kelamin' => 'perempuan',
        ]);
    }
}
