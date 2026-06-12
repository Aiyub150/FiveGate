<?php

namespace App\Http\Controllers;

use App\Models\CaptureRequest;
use App\Models\HistoryAkses;
use App\Models\Pengguna;
use App\Models\PenggunaTidakDikenal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CaptureRequestController extends Controller
{
    public function pending(Request $request)
    {
        Carbon::setLocale('id');

        $this->ensureAdmin($request);

        $requests = CaptureRequest::where('status', 'pending_capture')
            ->orderBy('timestamp', 'asc')
            ->limit(5)
            ->get()
            ->map(function (CaptureRequest $captureRequest): array {
                $timestamp = $this->localTimestamp($captureRequest->timestamp);

                return [
                    'id' => (string) $captureRequest->id,
                    'uid' => (string) $captureRequest->uid,
                    'nama' => $captureRequest->nama,
                    'registered' => (bool) $captureRequest->registered,
                    'target_collection' => $captureRequest->target_collection,
                    'timestamp' => $timestamp?->toISOString(),
                    'timestamp_label' => $timestamp
                        ? $timestamp->translatedFormat('l, d F Y H:i:s') . ' WIB'
                        : '-',
                ];
            })
            ->values();

        return response()->json([
            'data' => $requests,
        ]);
    }

    public function complete(Request $request, string $id)
    {
        $this->ensureAdmin($request);

        $data = $request->validate([
            'hasil_capture' => ['required', 'string'],
        ]);

        $captureRequest = CaptureRequest::find($id);

        if (! $captureRequest || $captureRequest->status !== 'pending_capture') {
            return response()->json([
                'message' => 'Capture request tidak ditemukan atau sudah diproses.',
            ], 404);
        }

        $timestamp = $this->timestampFromCaptureRequest($captureRequest);
        $pengguna = Pengguna::where('uid', $captureRequest->uid)->first();

        if ($pengguna) {
            $stored = HistoryAkses::create([
                'uid' => $pengguna->uid,
                'nama' => $pengguna->nama,
                'status' => $this->attendanceStatus($timestamp),
                'timestamp' => $timestamp,
                'hasil_capture' => $data['hasil_capture'],
                'capture_request_id' => (string) $captureRequest->id,
            ]);

            $storedCollection = 'history_akses';
            $message = 'Capture disimpan ke history_akses.';
        } else {
            $stored = PenggunaTidakDikenal::create([
                'uid' => (string) $captureRequest->uid,
                'timestamp' => $timestamp,
                'hasil_capture' => $data['hasil_capture'],
                'status' => 'belum_terdaftar',
                'capture_request_id' => (string) $captureRequest->id,
            ]);

            $storedCollection = 'pengguna_tidak_dikenal';
            $message = 'Capture disimpan ke pengguna_tidak_dikenal.';
        }

        $captureRequest->update([
            'status' => 'completed',
            'hasil_capture' => $data['hasil_capture'],
            'completed_at' => now(),
            'stored_collection' => $storedCollection,
            'stored_id' => (string) $stored->id,
        ]);

        return response()->json([
            'message' => $message,
            'stored_collection' => $storedCollection,
            'stored_id' => (string) $stored->id,
        ]);
    }

    private function ensureAdmin(Request $request): void
    {
        $sessionUser = $request->session()->get('fivegate_user');
        $role = strtolower((string) data_get($sessionUser, 'role'));

        if ($role !== 'admin' && data_get($sessionUser, 'uid')) {
            $role = strtolower((string) Pengguna::where('uid', data_get($sessionUser, 'uid'))->first()?->role);
        }

        if ($role !== 'admin') {
            abort(403, 'Hanya admin yang bisa menjalankan capture.');
        }
    }

    private function timestampFromCaptureRequest(CaptureRequest $captureRequest): Carbon
    {
        if ($captureRequest->timestamp instanceof Carbon) {
            return $captureRequest->timestamp->copy();
        }

        return Carbon::parse($captureRequest->timestamp);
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

    private function attendanceStatus(Carbon $timestamp): string
    {
        $localTimestamp = $timestamp->copy()->timezone('Asia/Jakarta');

        return $localTimestamp->gt($localTimestamp->copy()->setTime(7, 0)) ? 'Lambat' : 'Hadir';
    }
}
