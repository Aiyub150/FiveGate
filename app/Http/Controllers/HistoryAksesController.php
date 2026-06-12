<?php

namespace App\Http\Controllers;

use App\Models\HistoryAkses;
use App\Models\Pengguna;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class HistoryAksesController extends Controller
{
    public function index(Request $request)
    {
        $query = HistoryAkses::query();

        if ($request->filled('uid')) {
            $query->where('uid', $request->string('uid')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return response()->json(
            $query->orderBy('timestamp', 'desc')->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'uid' => ['required', 'string', 'max:50'],
            'nama' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', 'max:50'],
            'timestamp' => ['nullable', 'date'],
            'hasil_capture' => ['nullable', 'string'],
        ]);

        $pengguna = Pengguna::where('uid', $data['uid'])->first();

        if (! $pengguna) {
            throw ValidationException::withMessages([
                'uid' => 'UID belum terdaftar di collection pengguna.',
            ]);
        }

        $data['nama'] = $data['nama'] ?? $pengguna->nama;
        $data['timestamp'] = isset($data['timestamp'])
            ? Carbon::parse($data['timestamp'])
            : now();

        return response()->json(HistoryAkses::create($data), 201);
    }

    public function show(string $id)
    {
        $history = HistoryAkses::find($id);

        if (! $history) {
            return response()->json([
                'message' => 'History akses tidak ditemukan.',
            ], 404);
        }

        return response()->json($history);
    }

    public function update(Request $request, string $id)
    {
        $history = HistoryAkses::find($id);

        if (! $history) {
            return response()->json([
                'message' => 'History akses tidak ditemukan.',
            ], 404);
        }

        $data = $request->validate([
            'uid' => ['sometimes', 'required', 'string', 'max:50'],
            'nama' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'required', 'string', 'max:50'],
            'timestamp' => ['sometimes', 'required', 'date'],
            'hasil_capture' => ['sometimes', 'nullable', 'string'],
        ]);

        if (array_key_exists('uid', $data)) {
            $pengguna = Pengguna::where('uid', $data['uid'])->first();

            if (! $pengguna) {
                throw ValidationException::withMessages([
                    'uid' => 'UID belum terdaftar di collection pengguna.',
                ]);
            }

            $data['nama'] = $data['nama'] ?? $pengguna->nama;
        }

        if (array_key_exists('timestamp', $data)) {
            $data['timestamp'] = Carbon::parse($data['timestamp']);
        }

        $history->update($data);

        return response()->json($history);
    }

    public function destroy(string $id)
    {
        $history = HistoryAkses::find($id);

        if (! $history) {
            return response()->json([
                'message' => 'History akses tidak ditemukan.',
            ], 404);
        }

        $history->delete();

        return response()->noContent();
    }
}
