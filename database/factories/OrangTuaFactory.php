<?php

namespace Database\Factories;

use App\Models\CalonSiswa;
use App\Models\OrangTua;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrangTua>
 */
class OrangTuaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'calon_siswa_id' => CalonSiswa::factory(),
            'nama_ayah' => fake()->name('male'),
            'pekerjaan_ayah' => fake()->jobTitle(),
            'nama_ibu' => fake()->name('female'),
            'pekerjaan_ibu' => fake()->jobTitle(),
            'nama_wali' => null,
            'pekerjaan_wali' => null,
            'no_hp' => '08'.fake()->numerify('##########'),
        ];
    }

    /**
     * Isi data wali untuk calon siswa yang tinggal bersama wali.
     */
    public function denganWali(): static
    {
        return $this->state(fn (array $attributes) => [
            'nama_wali' => fake()->name(),
            'pekerjaan_wali' => fake()->jobTitle(),
        ]);
    }
}
