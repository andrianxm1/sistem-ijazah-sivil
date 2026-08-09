@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="admin-layout">
    @include('admin.partials.sidebar')

    <main class="admin-main">
        <div class="topbar">
            <h1>Dashboard</h1>
            <div style="font-size:0.75rem;color:var(--text-muted);">SIVIL Admin — Port :8001</div>
        </div>
        <div class="page-content">
            <div style="margin-bottom:1.5rem;">
                <h2 style="font-size:1.25rem;font-weight:800;">Selamat Datang, {{ auth('admin')->user()->name }}</h2>
                <p style="color:var(--text-muted);font-size:0.82rem;">Monitor verifikasi ijazah digital</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(6,182,212,0.12);color:var(--primary);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
                    </div>
                    <div>
                        <div class="stat-value">{{ $stats['total_nina'] }}</div>
                        <div class="stat-label">Total NINA Registry</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.12);color:var(--success);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                    </div>
                    <div>
                        <div class="stat-value">{{ $stats['nina_aktif'] }}</div>
                        <div class="stat-label">NINA Aktif</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(139,92,246,0.12);color:var(--accent);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <div>
                        <div class="stat-value">{{ $stats['total_verifikasi'] }}</div>
                        <div class="stat-label">Total Verifikasi</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.12);color:var(--info);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="18" y1="20" y2="10"/><line x1="12" x2="12" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="14"/></svg>
                    </div>
                    <div>
                        <div class="stat-value">{{ $stats['verifikasi_hari_ini'] }}</div>
                        <div class="stat-label">Verifikasi Hari Ini</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.12);color:var(--success);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 3 4 8 5-5 5 15H2L8 3z"/></svg>
                    </div>
                    <div>
                        <div class="stat-value">{{ $stats['verifikasi_valid'] }}</div>
                        <div class="stat-label">Dual Verified</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <span class="card-title">Verifikasi Terbaru</span>
                    <a href="{{ route('admin.logs') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NINA</th>
                            <th>SIVIL</th>
                            <th>Blockchain</th>
                            <th>Dual</th>
                            <th>IP</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLogs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td style="font-family:monospace;font-size:0.75rem;">{{ $log->nina }}</td>
                            <td>{!! $log->sivil_valid ? '<span class="badge badge-success">Valid</span>' : '<span class="badge badge-danger">Invalid</span>' !!}</td>
                            <td>{!! $log->blockchain_valid ? '<span class="badge badge-success">Valid</span>' : '<span class="badge badge-danger">Invalid</span>' !!}</td>
                            <td>{!! $log->dual_verified ? '<span class="badge badge-success">Valid</span>' : '<span class="badge badge-danger">Invalid</span>' !!}</td>
                            <td style="font-size:0.72rem;color:var(--text-muted);">{{ $log->ip_address }}</td>
                            <td style="font-size:0.72rem;color:var(--text-muted);">{{ $log->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--text-muted);">Belum ada verifikasi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection
