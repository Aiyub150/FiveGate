<?php

namespace App\Http\Controllers;

use App\Models\HistoryAkses;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengguna::query();

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();

            $query->where(function ($builder) use ($search): void {
                $builder->where('uid', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            });
        }

        return response()->json(
            $query->orderBy('nama')->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'uid' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(['admin', 'karyawan'])],
            'hasil_capture' => ['nullable', 'string'],
        ]);

        $data['uid'] = trim($data['uid']);
        $data['nama'] = trim($data['nama']);
        $data['role'] = strtolower($data['role'] ?? 'karyawan');

        if (Pengguna::where('uid', $data['uid'])->exists()) {
            throw ValidationException::withMessages([
                'uid' => 'UID sudah terdaftar.',
            ]);
        }

        return response()->json(Pengguna::create($data), 201);
    }

    public function show(string $uid)
    {
        $pengguna = Pengguna::where('uid', $uid)->first();

        if (! $pengguna) {
            return response()->json([
                'message' => 'Pengguna tidak ditemukan.',
            ], 404);
        }

        return response()->json($pengguna);
    }

    public function update(Request $request, string $uid)
    {
        $pengguna = Pengguna::where('uid', $uid)->first();

        if (! $pengguna) {
            return response()->json([
                'message' => 'Pengguna tidak ditemukan.',
            ], 404);
        }

        $data = $request->validate([
            'nama' => ['sometimes', 'required', 'string', 'max:100'],
            'role' => ['sometimes', 'required', Rule::in(['admin', 'karyawan'])],
            'hasil_capture' => ['sometimes', 'nullable', 'string'],
        ]);

        if (array_key_exists('nama', $data)) {
            $data['nama'] = trim($data['nama']);
        }

        if (array_key_exists('role', $data)) {
            $data['role'] = strtolower($data['role']);
        }

        $pengguna->update($data);

        return response()->json($pengguna);
    }

    public function destroy(string $uid)
    {
        $pengguna = Pengguna::where('uid', $uid)->first();

        if (! $pengguna) {
            return response()->json([
                'message' => 'Pengguna tidak ditemukan.',
            ], 404);
        }

        if (HistoryAkses::where('uid', $uid)->exists()) {
            return response()->json([
                'message' => 'Pengguna tidak bisa dihapus karena masih memiliki history akses.',
            ], 409);
        }

        $pengguna->delete();

        return response()->noContent();
    }
}
