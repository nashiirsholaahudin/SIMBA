<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Location;
use App\Models\WorkHour;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    /**
     * Menampilkan dashboard sesuai role pengguna.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->hasRole('admin')) {
            $pembimbings = \App\Models\User::where('role', 'pembimbing')->with('pembimbing')->get();
            $pesertas = \App\Models\User::where('role', 'peserta')->with('peserta')->get();
            $workHours = \App\Models\WorkHour::all();
            $location = \App\Models\Location::first();
            return view('admin.dashboard', compact('pembimbings', 'pesertas', 'workHours', 'location'));
        }
        
        if ($user->hasRole('pembimbing')) {
            $pesertas = \App\Models\Peserta::where('pembimbing_id', $user->id)->with(['user', 'user.absensi' => function($q) {
                $q->latest('date');
            }])->get();
            $pendingIzin = \App\Models\Absensi::where('status', 'izin')->where('izin_status', 'menunggu')->whereHas('user.peserta', function($q) use ($user) {
                $q->where('pembimbing_id', $user->id);
            })->with('user')->get()->unique(function ($item) {
                return $item->user_id . $item->izin_start_date . $item->izin_end_date;
            });
            
            return view('pembimbing.dashboard', compact('pesertas', 'pendingIzin'));
        }
        
        // Peserta Magang
        $today = Carbon::today();
        $attendance = Absensi::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();
            
        $location = Location::first(); // Asumsi ada satu lokasi utama
        $workHour = WorkHour::where('day_of_week', $this->getDayName($today->dayOfWeek))->first();
            
        return view('peserta.dashboard', compact('attendance', 'location', 'workHour'));
    }
    
    /**
     * Mendapatkan nama hari dalam Bahasa Indonesia.
     */
    private function getDayName($dayOfWeek)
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
    
    /**
     * Melakukan absensi masuk (clock-in).
     */
    public function clockIn(Request $request)
    {
        $request->validate([
            'photo' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy' => 'nullable|numeric',
            'is_mocked' => 'nullable|boolean',
            'is_desktop' => 'nullable|boolean',
        ]);
        
        $today = Carbon::today();
        $location = Location::first();
        $workHour = WorkHour::where('day_of_week', $this->getDayName($today->dayOfWeek))->first();
        
        if (!$workHour) {
            return response()->json(['success' => false, 'message' => 'Hari ini bukan hari kerja.']);
        }

        $distance = $this->calculateDistance($request->latitude, $request->longitude, $location->latitude, $location->longitude);
        
        if ($distance > $location->radius) {
            return response()->json(['success' => false, 'message' => 'Anda berada di luar radius absensi (' . round($distance) . ' meter). Radius maksimal: ' . $location->radius . ' meter.']);
        }

        // Logika deteksi kecurangan (Heuristik)
        $is_mocked = $request->is_mocked ?? false;
        if ($request->accuracy !== null && $request->accuracy < 1) {
            // Akurasi GPS asli jarang di bawah 1m pada browser seluler
            $is_mocked = true;
        }
        
        $now = Carbon::now();
        $startTime = Carbon::createFromFormat('H:i:s', $workHour->start_time);
        
        $status_masuk = $now->gt($startTime) ? 'Terlambat' : 'Tepat Waktu';
        
        $photo = $request->photo;
        $photoName = 'absensi/clock_in_' . Auth::id() . '_' . time() . '.png';
        Storage::disk('public')->put($photoName, base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $photo)));
        
        Absensi::updateOrCreate(
            ['user_id' => Auth::id(), 'date' => $today],
            [
                'clock_in_time' => $now->format('H:i:s'),
                'clock_in_photo' => $photoName,
                'clock_in_latitude' => $request->latitude,
                'clock_in_longitude' => $request->longitude,
                'clock_in_accuracy' => $request->accuracy,
                'clock_in_status' => $status_masuk,
                'is_mocked' => $is_mocked,
                'status' => 'hadir'
            ]
        );
        
        $msg = $status_masuk == 'Terlambat' ? 'Berhasil absen masuk. Anda terlambat!' : 'Berhasil absen masuk tepat waktu.';
        return response()->json(['success' => true, 'message' => $msg]);
    }
    
    /**
     * Melakukan absensi pulang (clock-out).
     */
    public function clockOut(Request $request)
    {
        $request->validate([
            'photo' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'activity_report' => 'required|string',
            'accuracy' => 'nullable|numeric',
            'is_mocked' => 'nullable|boolean',
            'is_desktop' => 'nullable|boolean',
        ]);
        
        $today = Carbon::today();
        $location = Location::first();
        $workHour = WorkHour::where('day_of_week', $this->getDayName($today->dayOfWeek))->first();

        if (!$workHour) {
            return response()->json(['success' => false, 'message' => 'Hari ini bukan hari kerja.']);
        }

        $distance = $this->calculateDistance($request->latitude, $request->longitude, $location->latitude, $location->longitude);
        
        if ($distance > $location->radius) {
            return response()->json(['success' => false, 'message' => 'Anda berada di luar radius absensi (' . round($distance) . ' meter). Radius maksimal: ' . $location->radius . ' meter.']);
        }

        // Logika deteksi kecurangan (Heuristik)
        $is_mocked = $request->is_mocked ?? false;
        if ($request->accuracy !== null && $request->accuracy < 1) {
            $is_mocked = true;
        }
        
        $now = Carbon::now();
        $endTime = Carbon::createFromFormat('H:i:s', $workHour->end_time);
        
        $status_pulang = $now->lt($endTime) ? 'Pulang Awal' : 'Tepat Waktu';
        
        $photo = $request->photo;
        $photoName = 'absensi/clock_out_' . Auth::id() . '_' . time() . '.png';
        Storage::disk('public')->put($photoName, base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $photo)));
        
        Absensi::where('user_id', Auth::id())
            ->whereDate('date', $today)
            ->update([
                'clock_out_time' => $now->format('H:i:s'),
                'clock_out_photo' => $photoName,
                'clock_out_latitude' => $request->latitude,
                'clock_out_longitude' => $request->longitude,
                'clock_out_accuracy' => $request->accuracy,
                'clock_out_status' => $status_pulang,
                'is_mocked' => $is_mocked,
                'activity_report' => $request->activity_report
            ]);
            
        $msg = $status_pulang == 'Pulang Awal' ? 'Berhasil absen pulang. Anda pulang mendahului jam kerja.' : 'Berhasil absen pulang tepat waktu.';
        return response()->json(['success' => true, 'message' => $msg]);
    }
    
    /**
     * Mengajukan izin.
     */
    public function requestLeave(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'photo' => 'required|image|max:2048'
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $today = Carbon::today();

        // Periksa apakah sudah melakukan absen masuk untuk hari ini jika hari ini berada dalam rentang
        if ($startDate->lte($today) && $endDate->gte($today)) {
            $existingToday = Absensi::where('user_id', Auth::id())->whereDate('date', $today)->first();
            if ($existingToday && $existingToday->clock_in_time) {
                return back()->withErrors(['error' => 'Anda tidak dapat mengajukan izin untuk hari ini karena sudah melakukan absen masuk.']);
            }
        }
        
        $photoPath = $request->file('photo')->store('absensi/leave', 'public');
        
        $period = CarbonPeriod::create($startDate, $endDate);
        
        foreach ($period as $date) {
            Absensi::updateOrCreate(
                ['user_id' => Auth::id(), 'date' => $date->format('Y-m-d')],
                [
                    'status' => 'izin',
                    'izin_reason' => $request->reason,
                    'izin_photo' => $photoPath,
                    'izin_status' => 'menunggu',
                    'izin_start_date' => $startDate->format('Y-m-d'),
                    'izin_end_date' => $endDate->format('Y-m-d'),
                ]
            );
        }
        
        return back()->with('success', 'Permohonan izin berhasil dikirim untuk periode ' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y'));
    }

    /**
     * Menampilkan daftar izin yang perlu diverifikasi oleh Pembimbing.
     */
    public function indexIzin()
    {
        $user = Auth::user();
        if (!$user->hasRole('pembimbing')) {
            abort(403);
        }

        // Kelompokkan berdasarkan pengguna dan rentang tanggal untuk menghindari entri ganda untuk permintaan yang sama
        $allIzin = Absensi::where('status', 'izin')
            ->whereHas('user.peserta', function($q) use ($user) {
                $q->where('pembimbing_id', $user->id);
            })
            ->with('user')
            ->latest('date')
            ->get()
            ->unique(function ($item) {
                return $item->user_id . $item->izin_start_date . $item->izin_end_date;
            });

        return view('pembimbing.izin.index', compact('allIzin'));
    }

    /**
     * Menampilkan daftar kehadiran (absensi) untuk Pembimbing.
     */
    public function indexAttendance(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasRole('pembimbing')) {
            abort(403);
        }

        $search = $request->input('search');

        $attendances = Absensi::whereHas('user.peserta', function($q) use ($user) {
                $q->where('pembimbing_id', $user->id);
            })
            ->when($search, function($query) use ($search) {
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->with('user')
            ->latest('date')
            ->latest('clock_in_time')
            ->paginate(20)
            ->withQueryString();

        return view('pembimbing.absensi', compact('attendances', 'search'));
    }

    /**
     * Memverifikasi izin dari peserta magang.
     */
    public function verifyIzin(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'note' => 'nullable|string'
        ]);
        
        $attendance = Absensi::findOrFail($id);
        
        // Jika berupa rentang tanggal, perbarui semua catatan dalam rentang tersebut untuk pengguna ini
        if ($attendance->izin_start_date && $attendance->izin_end_date) {
            Absensi::where('user_id', $attendance->user_id)
                ->whereBetween('date', [$attendance->izin_start_date, $attendance->izin_end_date])
                ->where('status', 'izin')
                ->update([
                    'izin_status' => $request->status,
                    'izin_verification_note' => $request->note,
                    'izin_verified_by' => Auth::id()
                ]);
        } else {
            $attendance->update([
                'izin_status' => $request->status,
                'izin_verification_note' => $request->note,
                'izin_verified_by' => Auth::id()
            ]);
        }
        
        return back()->with('success', 'Status izin berhasil diperbarui.');
    }

    /**
     * Menolak kehadiran absensi peserta magang (mengubah status menjadi alfa).
     */
    public function rejectAbsensi($id)
    {
        $attendance = Absensi::findOrFail($id);
        
        $attendance->update([
            'status' => 'alfa'
        ]);
        
        return back()->with('success', 'Kehadiran peserta magang berhasil ditolak.');
    }

    /**
     * Menampilkan pengaturan lokasi dan jam kerja (Admin).
     */
    public function indexConfig()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $location = Location::first();
        $workHours = WorkHour::all();
        
        return view('admin.config.index', compact('location', 'workHours'));
    }

    /**
     * Memperbarui pengaturan lokasi absensi (Admin).
     */
    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|numeric|min:10'
        ]);

        $location = Location::first();
        if ($location) {
            $location->update([
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'radius' => $request->radius
            ]);
        }
        
        return back()->with('success', 'Lokasi absensi berhasil diperbarui.');
    }

    /**
     * Memperbarui pengaturan jam kerja (Admin).
     */
    public function updateWorkHours(Request $request)
    {
        $request->validate([
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i'
        ]);

        // Cukup perbarui semua untuk kesederhanaan dalam demo ini
        WorkHour::query()->update([
            'start_time' => $request->start_time,
            'end_time' => $request->end_time
        ]);
        
        return back()->with('success', 'Jam kerja berhasil diperbarui untuk semua hari.');
    }
    
    /**
     * Menampilkan riwayat absensi peserta.
     */
    public function history()
    {
        $user = Auth::user();
        if (!$user->hasRole('peserta')) {
            abort(403);
        }

        $attendances = Absensi::where('user_id', $user->id)
            ->latest('date')
            ->get();

        return view('peserta.history', compact('attendances'));
    }

    /**
     * Menghitung jarak antara dua koordinat GPS (Haversine Formula).
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2) {
        $earthRadius = 6371000; // dalam meter
        
        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);
        
        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
             
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return $earthRadius * $c;
    }
}
