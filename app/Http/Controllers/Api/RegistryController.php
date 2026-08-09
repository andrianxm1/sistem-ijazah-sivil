<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SivilNinaRegistry;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RegistryController extends Controller
{
    /**
     * POST /api/registry/sync
     * Menerima sync NINA dari Sistem 2 (Kementerian)
     */
    public function sync(Request $request): JsonResponse
    {
        $request->validate([
            'nina' => 'required|string',
            'nim' => 'required|string',
            'nama_mahasiswa' => 'required|string',
            'perguruan_tinggi' => 'required|string',
            'program_studi' => 'required|string',
            'jenjang' => 'nullable|string',
            'tanggal_lulus' => 'nullable|date',
            'issued_at' => 'nullable|string',
        ]);

        $registry = SivilNinaRegistry::updateOrCreate(
            ['nina' => $request->nina],
            [
                'nim' => $request->nim,
                'nama_mahasiswa' => $request->nama_mahasiswa,
                'perguruan_tinggi' => $request->perguruan_tinggi,
                'program_studi' => $request->program_studi,
                'jenjang' => $request->jenjang ?? 'S1',
                'tanggal_lulus' => $request->tanggal_lulus,
                'status' => 'aktif',
                'issued_at' => $request->issued_at,
                'synced_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'NINA berhasil di-sync ke SIVIL registry',
            'data' => $registry,
        ]);
    }

    /**
     * GET /api/registry/check/{nina}
     * Cek apakah NINA terdaftar di registry
     */
    public function check(string $nina): JsonResponse
    {
        $registry = SivilNinaRegistry::where('nina', $nina)->first();

        if (!$registry) {
            return response()->json([
                'success' => false,
                'registered' => false,
                'message' => 'NINA tidak terdaftar di SIVIL',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'registered' => true,
            'data' => $registry,
        ]);
    }

    /**
     * POST /api/verify/nina
     * API verifikasi NINA (dipanggil Sistem 1)
     */
    public function verifyNina(Request $request): JsonResponse
    {
        $request->validate(['nina' => 'required|string']);

        $nina = $request->input('nina');
        $registry = SivilNinaRegistry::where('nina', $nina)->first();

        if (!$registry) {
            return response()->json([
                'success' => false,
                'valid' => false,
                'message' => 'NINA tidak terdaftar di SIVIL',
            ], 404);
        }

        if ($registry->status !== 'aktif') {
            return response()->json([
                'success' => false,
                'valid' => false,
                'message' => 'NINA telah direvoke',
            ]);
        }

        return response()->json([
            'success' => true,
            'valid' => true,
            'data' => [
                'nina' => $registry->nina,
                'nim' => $registry->nim,
                'nama_mahasiswa' => $registry->nama_mahasiswa,
                'perguruan_tinggi' => $registry->perguruan_tinggi,
                'program_studi' => $registry->program_studi,
                'jenjang' => $registry->jenjang,
                'tanggal_lulus' => $registry->tanggal_lulus?->format('Y-m-d'),
            ],
        ]);
    }

    /**
     * POST /api/registry/revoke/{nina}
     * Revoke NINA di SIVIL
     */
    public function revoke(string $nina): JsonResponse
    {
        $registry = SivilNinaRegistry::where('nina', $nina)->first();

        if (!$registry) {
            return response()->json([
                'success' => false,
                'message' => 'NINA tidak terdaftar di SIVIL',
            ], 404);
        }

        $registry->update(['status' => 'direvoke']);

        return response()->json([
            'success' => true,
            'message' => 'NINA berhasil direvoke di SIVIL',
        ]);
    }
}
