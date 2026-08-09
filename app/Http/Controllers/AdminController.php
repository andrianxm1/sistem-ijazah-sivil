<?php

namespace App\Http\Controllers;

use App\Models\SivilNinaRegistry;
use App\Models\VerifikasiLog;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_nina' => SivilNinaRegistry::count(),
            'nina_aktif' => SivilNinaRegistry::where('status', 'aktif')->count(),
            'total_verifikasi' => VerifikasiLog::count(),
            'verifikasi_valid' => VerifikasiLog::where('dual_verified', true)->count(),
            'verifikasi_hari_ini' => VerifikasiLog::whereDate('created_at', today())->count(),
        ];

        $recentLogs = VerifikasiLog::latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentLogs'));
    }

    public function registry(Request $request)
    {
        $query = SivilNinaRegistry::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nina', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('nama_mahasiswa', 'like', "%{$search}%");
            });
        }

        $registries = $query->orderBy('synced_at', 'desc')->paginate(15);

        return view('admin.registry', compact('registries'));
    }

    public function logs(Request $request)
    {
        $query = VerifikasiLog::query();

        if ($search = $request->input('search')) {
            $query->where('nina', 'like', "%{$search}%");
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.logs', compact('logs'));
    }
}
