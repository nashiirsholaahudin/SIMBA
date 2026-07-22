<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create Pembimbing
        $pembimbing = User::firstOrCreate(
            ['username' => 'pembimbing1'],
            [
                'name' => 'Bapak Pembimbing',
                'password' => Hash::make('password'),
                'role' => 'pembimbing',
            ]
        );
        \App\Models\Pembimbing::firstOrCreate(
            ['user_id' => $pembimbing->id],
            [
                'nip_nik' => '123456789',
                'jabatan' => 'Supervisor IT',
                'nomor_telepon' => '081234567890'
            ]
        );

        // Create Peserta
        $peserta = User::firstOrCreate(
            ['username' => 'peserta1'],
            [
                'name' => 'Siswa Magang',
                'password' => Hash::make('password'),
                'role' => 'peserta',
            ]
        );
        \App\Models\Peserta::firstOrCreate(
            ['user_id' => $peserta->id],
            [
                'pembimbing_id' => $pembimbing->id,
                'asal_instansi' => 'SMK Negeri 1',
                'periode_mulai' => now()->startOfMonth(),
                'periode_selesai' => now()->addMonths(3)->endOfMonth(),
                'nomor_telepon' => '089876543210'
            ]
        );

        // Create Work Hours
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        foreach ($days as $day) {
            \App\Models\WorkHour::firstOrCreate(
                ['day_of_week' => $day],
                [
                    'start_time' => '08:00:00',
                    'end_time' => '17:00:00',
                    'is_day_off' => false,
                ]
            );
        }
        \App\Models\WorkHour::firstOrCreate(
            ['day_of_week' => 'Sabtu'],
            [
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'is_day_off' => true,
            ]
        );
        \App\Models\WorkHour::firstOrCreate(
            ['day_of_week' => 'Minggu'],
            [
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'is_day_off' => true,
            ]
        );

        // Create Default Location
        \App\Models\Location::updateOrCreate(
            ['name' => 'Kantor Pusat'],
            [
                'latitude' => -6.200000, // Update these coordinates appropriately
                'longitude' => 106.816666,
                'radius' => 50, // 50 meters
            ]
        );
    }
}
