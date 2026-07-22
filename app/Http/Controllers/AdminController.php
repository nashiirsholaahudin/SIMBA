<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pembimbing;
use App\Models\Peserta;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AdminController extends Controller
{
    // Manajemen Pembimbing
    public function indexPembimbing()
    {
        $pembimbings = Pembimbing::with('user')->get();
        return view('admin.pembimbing.index', compact('pembimbings'));
    }

    public function storePembimbing(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8',
            'nomor_telepon' => 'required|string',
            'jabatan' => 'required|string',
            'bidang' => 'required|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);
        $user->assignRole('pembimbing');

        Pembimbing::create([
            'user_id' => $user->id,
            'nomor_telepon' => $request->nomor_telepon,
            'jabatan' => $request->jabatan,
            'bidang' => $request->bidang,
        ]);

        return back()->with('success', 'Akun Pembimbing berhasil dibuat.');
    }

    public function updatePembimbing(Request $request, $id)
    {
        $pembimbing = Pembimbing::findOrFail($id);
        $user = $pembimbing->user;

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:8',
            'nomor_telepon' => 'required|string',
            'jabatan' => 'required|string',
            'bidang' => 'required|string',
        ]);

        $userData = [
            'name' => $request->name,
            'username' => $request->username,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        $pembimbing->update([
            'nomor_telepon' => $request->nomor_telepon,
            'jabatan' => $request->jabatan,
            'bidang' => $request->bidang,
        ]);

        return back()->with('success', 'Akun Pembimbing berhasil diperbarui.');
    }

    public function destroyPembimbing($id)

    {
        $pembimbing = Pembimbing::findOrFail($id);
        $pembimbing->user->delete(); // Menghapus data user terkait (akan menghapus profil pembimbing secara cascade)
        return back()->with('success', 'Akun Pembimbing berhasil dihapus.');
    }

    // Manajemen Peserta
    public function indexPeserta()
    {
        $pesertas = Peserta::with(['user', 'pembimbing'])->get();
        $pembimbings = User::where('role', 'pembimbing')->with('pembimbing')->get();
        return view('admin.peserta.index', compact('pesertas', 'pembimbings'));
    }

    public function storePeserta(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8',
            'nomor_telepon' => 'required|string',
            'asal_instansi' => 'required|string',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date',
            'bidang' => 'required|string',
            'pembimbing_id' => 'required|exists:users,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);
        $user->assignRole('peserta');

        Peserta::create([
            'user_id' => $user->id,
            'nomor_telepon' => $request->nomor_telepon,
            'asal_instansi' => $request->asal_instansi,
            'periode_mulai' => $request->periode_mulai,
            'periode_selesai' => $request->periode_selesai,
            'bidang' => $request->bidang,
            'pembimbing_id' => $request->pembimbing_id,
        ]);

        return back()->with('success', 'Akun Peserta berhasil dibuat.');
    }

    public function updatePeserta(Request $request, $id)
    {
        $peserta = Peserta::findOrFail($id);
        $user = $peserta->user;

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:8',
            'nomor_telepon' => 'required|string',
            'asal_instansi' => 'required|string',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date',
            'bidang' => 'required|string',
            'pembimbing_id' => 'required|exists:users,id',
        ]);

        $userData = [
            'name' => $request->name,
            'username' => $request->username,
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        $peserta->update([
            'nomor_telepon' => $request->nomor_telepon,
            'asal_instansi' => $request->asal_instansi,
            'periode_mulai' => $request->periode_mulai,
            'periode_selesai' => $request->periode_selesai,
            'bidang' => $request->bidang,
            'pembimbing_id' => $request->pembimbing_id,
        ]);

        return back()->with('success', 'Akun Peserta berhasil diperbarui.');
    }

    public function destroyPeserta($id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->user->delete(); // Menghapus data user terkait (akan menghapus profil peserta secara cascade)
        return back()->with('success', 'Akun Peserta berhasil dihapus.');
    }

    // Mengubah status aktif/nonaktif akun peserta
    public function toggleStatus($id)
    {
        $peserta = Peserta::findOrFail($id);
        $user = $peserta->user;
        
        $user->is_active = !$user->is_active;
        $user->save();
        
        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun Peserta {$user->name} berhasil {$statusText}.");
    }

    public function indexRecap(Request $request)
    {
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);

        // Ambil semua hari kerja yang aktif (tidak libur) dari database
        $workDaysOfWeek = \App\Models\WorkHour::where('is_day_off', false)
            ->pluck('day_of_week')
            ->toArray();

        $pesertas = Peserta::with(['user', 'user.absensi' => function($query) use ($month, $year) {
            $query->whereMonth('date', $month)
                  ->whereYear('date', $year);
        }])->get();

        $recapData = $pesertas->map(function($peserta) use ($month, $year, $workDaysOfWeek) {
            $attendances = $peserta->user->absensi;
            
            // Tentukan rentang tanggal bulan/tahun terpilih
            $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();

            // Batasi dengan periode mulai magang peserta
            if ($peserta->periode_mulai) {
                $periodeMulai = Carbon::parse($peserta->periode_mulai)->startOfDay();
                if ($periodeMulai->gt($startDate)) {
                    $startDate = $periodeMulai;
                }
            }

            // Batasi dengan periode selesai magang peserta
            if ($peserta->periode_selesai) {
                $periodeSelesai = Carbon::parse($peserta->periode_selesai)->endOfDay();
                if ($periodeSelesai->lt($endDate)) {
                    $endDate = $periodeSelesai;
                }
            }

            // Batasi tanggal akhir dengan hari ini agar tidak menghitung hari kerja di masa depan
            $today = Carbon::today()->endOfDay();
            if ($endDate->gt($today)) {
                $endDate = $today;
            }

            // Cari tanggal-tanggal kerja aktif dalam rentang tersebut
            $workDates = [];
            if ($startDate->lte($endDate)) {
                $period = CarbonPeriod::create($startDate, $endDate);
                foreach ($period as $date) {
                    $dayName = $this->getDayNameInIndonesian($date->dayOfWeek);
                    if (in_array($dayName, $workDaysOfWeek)) {
                        $workDates[] = $date->format('Y-m-d');
                    }
                }
            }

            $hadirCount = $attendances->where('status', 'hadir')->count();
            $izinCount = $attendances->where('status', 'izin')->where('izin_status', 'disetujui')->count();

            // Hitung alfa secara dinamis: hari kerja di mana tidak ada record hadir maupun izin yang disetujui
            $alfaCount = 0;
            foreach ($workDates as $workDate) {
                $hasRecord = $attendances->first(function($att) use ($workDate) {
                    return $att->date == $workDate && 
                           ($att->status === 'hadir' || ($att->status === 'izin' && $att->izin_status === 'disetujui'));
                });
                if (!$hasRecord) {
                    $alfaCount++;
                }
            }

            return [
                'name' => $peserta->user->name,
                'asal_instansi' => $peserta->asal_instansi,
                'hadir' => $hadirCount,
                'izin' => $izinCount,
                'alfa' => $alfaCount,
                'terlambat' => $attendances->where('clock_in_status', 'Terlambat')->count(),
            ];
        });

        return view('admin.recap.index', compact('recapData', 'month', 'year'));
    }

    /**
     * Mendapatkan nama hari dalam Bahasa Indonesia.
     */
    private function getDayNameInIndonesian($dayOfWeek): string
    {
        $days = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        return $days[$dayOfWeek];
    }
}
