<?php

namespace App\Http\Controllers;

use App\Models\CaptureRequest;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RfidAccessController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'uid' => ['required', 'string', 'max:50'],
            'timestamp' => ['nullable', 'date'],
        ]);

        $uid = trim($data['uid']);
        $timestamp = isset($data['timestamp'])
            ? Carbon::parse($data['timestamp'])
            : now();

        $pengguna = Pengguna::where('uid', $uid)->first();
        $registered = (bool) $pengguna;
        $command = $registered ? 'Open Relay' : null;

        $captureRequest = CaptureRequest::create([
            'uid' => $uid,
            'nama' => $pengguna?->nama,
            'role' => $pengguna?->role ?? null,
            'timestamp' => $timestamp,
            'registered' => $registered,
            'status' => 'pending_capture',
            'target_collection' => $registered ? 'history_akses' : 'pengguna_tidak_dikenal',
            'response_command' => $command,
            'source_payload' => $request->all(),
        ]);

        return response()->json([
            'message' => $registered
                ? 'UID terdaftar, akses diizinkan.'
                : 'UID belum terdaftar, akses ditolak dan menunggu capture admin.',
            'registered' => $registered,
            'command' => $command,
            'capture_required' => true,
            'capture_request_id' => (string) $captureRequest->id,
            'target_collection' => $captureRequest->target_collection,
            'uid' => $uid,
            'timestamp' => $timestamp->toISOString(),
        ]);
    }
}
