<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Peserta;
use App\Models\WorkHour;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecapTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Menguji perhitungan alfa dinamis agar tidak menghitung hari di masa depan.
     */
    public function test_recap_does_not_count_future_dates_as_alfa(): void
    {
        // Set tanggal "sekarang" sebagai 19 Juli 2026
        Carbon::setTestNow(Carbon::create(2026, 7, 19));

        // Buat data admin
        $admin = User::factory()->create(['role' => 'admin']);

        // Buat data pembimbing
        $pembimbing = User::factory()->create(['role' => 'pembimbing']);

        // Buat data peserta baru yang magangnya dimulai tanggal 20 Juli 2026 (besok)
        $pesertaUser = User::factory()->create(['role' => 'peserta', 'name' => 'Peserta Baru']);
        Peserta::create([
            'user_id' => $pesertaUser->id,
            'pembimbing_id' => $pembimbing->id,
            'asal_instansi' => 'SMK Baru',
            'periode_mulai' => '2026-07-20',
            'periode_selesai' => '2026-10-20',
            'nomor_telepon' => '081234567890'
        ]);

        // Buat hari kerja aktif dari Senin sampai Jumat
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        foreach ($days as $day) {
            WorkHour::create([
                'day_of_week' => $day,
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'is_day_off' => false,
            ]);
        }

        // Akses halaman rekap sebagai admin
        $response = $this->actingAs($admin)->get('/admin/recap?month=7&year=2026');

        $response->assertStatus(200);
        
        // Karena periode magang baru mulai besok (20 Juli) sedangkan hari ini adalah 19 Juli,
        // jumlah alfa untuk peserta baru ini harus bernilai 0 (tidak boleh terhitung 10 alfa)
        $response->assertViewHas('recapData', function ($recapData) {
            $pesertaRecap = $recapData->firstWhere('name', 'Peserta Baru');
            return $pesertaRecap && $pesertaRecap['alfa'] === 0;
        });

        // Bersihkan Carbon::setTestNow()
        Carbon::setTestNow();
    }
}
