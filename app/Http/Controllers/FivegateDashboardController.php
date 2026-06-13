<?php

namespace App\Http\Controllers;

use App\Models\CaptureRequest;
use App\Models\HistoryAkses;
use App\Models\Pengguna;
use App\Models\PenggunaTidakDikenal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use MongoDB\Laravel\Eloquent\Model;

class FivegateDashboardController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        return view('fivegate.dashboard', $this->dashboardData($request));
    }

    public function liveData(Request $request)
    {
        Carbon::setLocale('id');

        $data = $this->dashboardData($request);
        $version = $this->dashboardVersion($data);

        if ($request->query('version') === $version) {
            return response()->json([
                'changed' => false,
                'version' => $version,
            ]);
        }

        return response()->json([
            'changed' => true,
            'version' => $version,
            'isAdmin' => $data['isAdmin'],
            'currentUser' => $data['currentUser'],
            'stats' => $data['stats'],
            'dailyTrend' => $data['dailyTrend']->values(),
            'penggunaRows' => $data['penggunaRows']->values(),
            'historyRows' => $data['historyRows']->values(),
            'riwayatRows' => $data['riwayatRows']->values(),
            'unknownRows' => $data['unknownRows']->values(),
            'pendingCaptureRows' => $data['pendingCaptureRows']->values(),
            'recentRows' => ($data['isAdmin'] ? $data['historyRows'] : $data['riwayatRows'])->take(6)->values(),
        ]);
    }

    private function dashboardData(Request $request): array
    {
        $currentUser = $this->currentUser($request);
        $isAdmin = $currentUser['role'] === 'admin';
        $allPengguna = Pengguna::orderBy('nama')->get();
        $allHistory = HistoryAkses::orderBy('timestamp', 'desc')->get();
        $allUnknown = PenggunaTidakDikenal::orderBy('timestamp', 'desc')->get();
        $pendingCapture = CaptureRequest::where('status', 'pending_capture')
            ->orderBy('timestamp', 'desc')
            ->get();

        $penggunaRows = $allPengguna
            ->map(fn (Pengguna $pengguna) => $this->penggunaRow($pengguna))
            ->values();
        $historyRows = $allHistory
            ->map(fn (HistoryAkses $history) => $this->historyRow($history))
            ->values();
        $riwayatRows = $allHistory
            ->filter(fn (HistoryAkses $history) => $this->belongsToCurrentUser($history, $currentUser))
            ->map(fn (HistoryAkses $history) => $this->historyRow($history))
            ->values();
        $unknownRows = $allUnknown
            ->map(fn (PenggunaTidakDikenal $unknown) => $this->unknownRow($unknown))
            ->values();
        $pendingCaptureRows = $pendingCapture
            ->map(fn (CaptureRequest $captureRequest) => $this->captureRequestRow($captureRequest))
            ->values();

        $dashboardRows = $isAdmin ? $historyRows : $riwayatRows;
        $today = now('Asia/Jakarta')->toDateString();
        $dashboardRowsToday = $dashboardRows->where('date_key', $today);
        $riwayatHariIni = $riwayatRows->where('date_key', $today);
        $dailyTrend = collect(range(6, 0))->map(function (int $daysAgo) use ($dashboardRows) {
            $date = now('Asia/Jakarta')->subDays($daysAgo);
            $rows = $dashboardRows->where('date_key', $date->toDateString());

            return [
                'label' => $date->format('d/m'),
                'hadir' => $rows->where('absensi_status', 'Hadir')->count(),
                'lambat' => $rows->where('absensi_status', 'Lambat')->count(),
                'total' => $rows->count(),
            ];
        });

        return [
            'currentUser' => $currentUser,
            'isAdmin' => $isAdmin,
            'allPengguna' => $allPengguna,
            'penggunaRows' => $penggunaRows,
            'historyRows' => $historyRows,
            'riwayatRows' => $riwayatRows,
            'unknownRows' => $unknownRows,
            'pendingCaptureRows' => $pendingCaptureRows,
            'dailyTrend' => $dailyTrend,
            'stats' => [
                'totalPengguna' => $allPengguna->count(),
                'totalAdmin' => $penggunaRows->where('role', 'admin')->count(),
                'totalKaryawan' => $penggunaRows->where('role', 'karyawan')->count(),
                'totalTidakDikenal' => $unknownRows->where('status_normalized', '!=', 'terdaftar')->count(),
                'pendingCapture' => $pendingCaptureRows->count(),
                'totalAkses' => $dashboardRows->count(),
                'totalAksesSemua' => $historyRows->count(),
                'aksesHariIni' => $dashboardRowsToday->count(),
                'riwayatSaya' => $riwayatRows->count(),
                'hadirSayaHariIni' => $riwayatHariIni->where('absensi_status', 'Hadir')->count(),
                'lambatSayaHariIni' => $riwayatHariIni->where('absensi_status', 'Lambat')->count(),
                'hadirGlobal' => $dashboardRows->where('absensi_status', 'Hadir')->count(),
                'lambatGlobal' => $dashboardRows->where('absensi_status', 'Lambat')->count(),
                'aksesTerakhir' => $dashboardRows->first()['timestamp_label'] ?? '-',
            ],
        ];
    }

    private function dashboardVersion(array $data): string
    {
        return md5(json_encode([
            'isAdmin' => $data['isAdmin'],
            'user' => data_get($data, 'currentUser.uid'),
            'stats' => $data['stats'],
            'trend' => $data['dailyTrend']->values(),
            'pengguna' => $data['penggunaRows']
                ->map(fn (array $row) => [$row['id'], $row['uid'], $row['nama'], $row['role'], (bool) $row['hasil_capture']])
                ->values(),
            'history' => $data['historyRows']
                ->map(fn (array $row) => [$row['id'], $row['uid'], $row['nama'], $row['absensi_status'], $row['timestamp_label'], (bool) $row['hasil_capture']])
                ->values(),
            'riwayat' => $data['riwayatRows']
                ->map(fn (array $row) => [$row['id'], $row['uid'], $row['absensi_status'], $row['timestamp_label'], (bool) $row['hasil_capture']])
                ->values(),
            'unknown' => $data['unknownRows']
                ->map(fn (array $row) => [$row['id'], $row['uid'], $row['status_normalized'], $row['nama_terdaftar'], $row['role_terdaftar'], (bool) $row['hasil_capture']])
                ->values(),
            'pending' => $data['pendingCaptureRows']
                ->map(fn (array $row) => [$row['id'], $row['uid'], $row['registered'], $row['timestamp_label']])
                ->values(),
        ]));
    }

    public function storePengguna(Request $request)
    {
        $this->ensureAdmin($request);

        $data = $request->validate([
            'uid' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:100'],
            'role' => ['required', Rule::in(['admin', 'karyawan'])],
            'hasil_capture' => ['nullable', 'string'],
        ]);

        $data['uid'] = trim($data['uid']);
        $data['nama'] = trim($data['nama']);
        $data['role'] = strtolower($data['role']);

        if (Pengguna::where('uid', $data['uid'])->exists()) {
            return back()
                ->withErrors(['uid' => 'UID sudah terdaftar.'])
                ->withInput();
        }

        Pengguna::create($data);

        return redirect()
            ->route('fivegate.dashboard')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function registerUnknown(Request $request, string $id)
    {
        $this->ensureAdmin($request);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'role' => ['required', Rule::in(['admin', 'karyawan'])],
        ]);

        $unknown = PenggunaTidakDikenal::find($id);

        if (! $unknown) {
            return back()->withErrors(['unknown' => 'Data pengguna tidak dikenal tidak ditemukan.']);
        }

        if (Pengguna::where('uid', $unknown->uid)->exists()) {
            return back()->withErrors(['uid' => 'UID ini sudah terdaftar di collection pengguna.']);
        }

        Pengguna::create([
            'uid' => $unknown->uid,
            'nama' => trim($data['nama']),
            'role' => strtolower($data['role']),
            'hasil_capture' => $unknown->hasil_capture,
        ]);

        $unknown->update([
            'status' => 'terdaftar',
            'nama_terdaftar' => trim($data['nama']),
            'role_terdaftar' => strtolower($data['role']),
            'registered_at' => now(),
        ]);

        return redirect()
            ->route('fivegate.dashboard')
            ->with('status', 'UID tidak dikenal berhasil didaftarkan sebagai pengguna.');
    }

    public function storeHistoryAkses(Request $request)
    {
        $this->ensureAdmin($request);

        $data = $request->validate([
            'uid' => ['required', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:50'],
            'timestamp' => ['nullable', 'date'],
            'hasil_capture' => ['nullable', 'string'],
        ]);

        $pengguna = Pengguna::where('uid', trim($data['uid']))->first();

        if (! $pengguna) {
            return back()
                ->withErrors(['uid' => 'UID belum terdaftar di collection pengguna.'])
                ->withInput();
        }

        $timestamp = isset($data['timestamp']) ? Carbon::parse($data['timestamp']) : now();

        HistoryAkses::create([
            'uid' => $pengguna->uid,
            'nama' => $pengguna->nama,
            'status' => $data['status'] ?? $this->attendanceStatus($timestamp),
            'timestamp' => $timestamp,
            'hasil_capture' => $data['hasil_capture'] ?? null,
        ]);

        return redirect()
            ->route('fivegate.dashboard')
            ->with('status', 'History akses berhasil ditambahkan.');
    }

    public function destroyPengguna(Request $request, string $uid)
    {
        $this->ensureAdmin($request);

        $pengguna = Pengguna::where('uid', $uid)->first();

        if (! $pengguna) {
            return back()->withErrors(['uid' => 'Pengguna tidak ditemukan.']);
        }

        if (HistoryAkses::where('uid', $uid)->exists()) {
            return back()->withErrors([
                'uid' => 'Pengguna tidak bisa dihapus karena masih memiliki history akses.',
            ]);
        }

        $pengguna->delete();

        return redirect()
            ->route('fivegate.dashboard')
            ->with('status', 'Pengguna berhasil dihapus.');
    }

    public function destroyUnknown(Request $request, string $id)
    {
        $this->ensureAdmin($request);

        $unknown = PenggunaTidakDikenal::find($id);

        if (! $unknown) {
            return back()->withErrors(['unknown' => 'Data pengguna tidak dikenal tidak ditemukan.']);
        }

        $unknown->delete();

        return redirect()
            ->route('fivegate.dashboard')
            ->with('status', 'Data pengguna tidak dikenal berhasil dihapus.');
    }

    public function destroyHistoryAkses(Request $request, string $id)
    {
        $this->ensureAdmin($request);

        $history = HistoryAkses::find($id);

        if (! $history) {
            return back()->withErrors(['history' => 'History akses tidak ditemukan.']);
        }

        $history->delete();

        return redirect()
            ->route('fivegate.dashboard')
            ->with('status', 'History akses berhasil dihapus.');
    }

    private function currentUser(Request $request): array
    {
        $sessionUser = $request->session()->get('fivegate_user', []);
        $pengguna = null;

        if (data_get($sessionUser, 'uid')) {
            $pengguna = Pengguna::where('uid', data_get($sessionUser, 'uid'))->first();
        }

        $role = strtolower((string) ($pengguna?->role ?? data_get($sessionUser, 'role', 'karyawan')));

        if (! in_array($role, ['admin', 'karyawan'], true)) {
            $role = 'karyawan';
        }

        $currentUser = [
            'id' => (string) ($pengguna?->id ?? data_get($sessionUser, 'id', '')),
            'uid' => (string) ($pengguna?->uid ?? data_get($sessionUser, 'uid', '-')),
            'nama' => (string) ($pengguna?->nama ?? data_get($sessionUser, 'nama', 'Pengguna')),
            'role' => $role,
            'hasil_capture' => $pengguna?->hasil_capture,
        ];

        $request->session()->put('fivegate_user', $currentUser);

        return $currentUser;
    }

    private function penggunaRow(Pengguna $pengguna): array
    {
        $role = strtolower((string) ($pengguna->role ?? 'karyawan'));

        return [
            'id' => (string) $pengguna->id,
            'uid' => (string) $pengguna->uid,
            'nama' => (string) $pengguna->nama,
            'role' => $role,
            'role_label' => ucfirst($role),
            'role_badge' => $role === 'admin' ? 'info' : 'success',
            'hasil_capture' => $pengguna->hasil_capture,
            'search_text' => strtolower(implode(' ', [
                $pengguna->uid,
                $pengguna->nama,
                $role,
            ])),
        ];
    }

    private function unknownRow(PenggunaTidakDikenal $unknown): array
    {
        $timestamp = $this->localTimestamp($unknown->timestamp);
        $status = (string) ($unknown->status ?? 'belum_terdaftar');
        $normalizedStatus = strtolower($status);

        return [
            'id' => (string) $unknown->id,
            'uid' => (string) ($unknown->uid ?? '-'),
            'timestamp_label' => $timestamp ? $timestamp->translatedFormat('l, d F Y H:i') . ' WIB' : '-',
            'status' => str_replace('_', ' ', ucfirst($status)),
            'status_normalized' => $normalizedStatus,
            'status_badge' => $this->statusBadge($status),
            'hasil_capture' => $unknown->hasil_capture,
            'nama_terdaftar' => $unknown->nama_terdaftar,
            'role_terdaftar' => $unknown->role_terdaftar,
            'search_text' => strtolower(implode(' ', [
                $unknown->uid,
                $status,
                $timestamp?->translatedFormat('l d F Y H:i'),
                $unknown->nama_terdaftar,
                $unknown->role_terdaftar,
            ])),
        ];
    }

    private function captureRequestRow(CaptureRequest $captureRequest): array
    {
        $timestamp = $this->localTimestamp($captureRequest->timestamp);

        return [
            'id' => (string) $captureRequest->id,
            'uid' => (string) ($captureRequest->uid ?? '-'),
            'nama' => (string) ($captureRequest->nama ?? 'Belum dikenal'),
            'registered' => (bool) $captureRequest->registered,
            'target_collection' => (string) ($captureRequest->target_collection ?? '-'),
            'timestamp_label' => $timestamp ? $timestamp->translatedFormat('l, d F Y H:i') . ' WIB' : '-',
        ];
    }

    private function historyRow(Model $history): array
    {
        $timestamp = $this->localTimestamp($history->timestamp);
        $status = (string) ($history->status ?: $this->attendanceStatus($timestamp));
        $absensiStatus = in_array($status, ['Hadir', 'Lambat'], true)
            ? $status
            : $this->attendanceStatus($timestamp);

        return [
            'id' => (string) $history->id,
            'uid' => (string) ($history->uid ?? '-'),
            'nama' => (string) ($history->nama ?? '-'),
            'akses_status' => $status,
            'akses_status_normalized' => strtolower($status),
            'akses_badge' => $this->statusBadge($status),
            'absensi_status' => $absensiStatus,
            'absensi_badge' => $this->statusBadge($absensiStatus),
            'date_key' => $timestamp?->toDateString(),
            'hari_label' => $timestamp?->translatedFormat('l') ?? '-',
            'tanggal_label' => $timestamp?->translatedFormat('d F Y') ?? '-',
            'waktu_label' => $timestamp ? $timestamp->format('H:i') . ' WIB' : '-',
            'timestamp_label' => $timestamp ? $timestamp->translatedFormat('l, d F Y H:i') . ' WIB' : '-',
            'hasil_capture' => $history->hasil_capture,
            'search_text' => strtolower(implode(' ', [
                $history->uid,
                $history->nama,
                $status,
                $timestamp?->translatedFormat('l d F Y H:i'),
                $absensiStatus,
            ])),
        ];
    }

    private function belongsToCurrentUser(HistoryAkses $history, array $currentUser): bool
    {
        if (($history->uid ?? null) && ($currentUser['uid'] ?? null)) {
            return (string) $history->uid === (string) $currentUser['uid'];
        }

        return strcasecmp((string) $history->nama, (string) ($currentUser['nama'] ?? '')) === 0;
    }

    private function localTimestamp(mixed $timestamp): ?Carbon
    {
        if (! $timestamp) {
            return null;
        }

        if ($timestamp instanceof Carbon) {
            return $timestamp->copy()->timezone('Asia/Jakarta');
        }

        return Carbon::parse($timestamp)->timezone('Asia/Jakarta');
    }

    private function attendanceStatus(?Carbon $timestamp): string
    {
        if (! $timestamp) {
            return 'Tidak diketahui';
        }

        return $timestamp->copy()->timezone('Asia/Jakarta')
            ->gt($timestamp->copy()->timezone('Asia/Jakarta')->setTime(7, 0))
            ? 'Lambat'
            : 'Hadir';
    }

    private function statusBadge(string $status): string
    {
        return match (strtolower($status)) {
            'hadir', 'masuk', 'terdaftar' => 'success',
            'lambat', 'pending_capture' => 'warning',
            'ditolak', 'belum_terdaftar' => 'danger',
            'keluar', 'completed', 'admin' => 'info',
            default => 'warning',
        };
    }

    private function ensureAdmin(Request $request): void
    {
        $sessionUser = $request->session()->get('fivegate_user');
        $role = strtolower((string) data_get($sessionUser, 'role'));

        if ($role !== 'admin' && data_get($sessionUser, 'uid')) {
            $role = strtolower((string) Pengguna::where('uid', data_get($sessionUser, 'uid'))->first()?->role);
        }

        if ($role !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengubah data ini.');
        }
    }
}
