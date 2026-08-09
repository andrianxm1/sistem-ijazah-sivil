@extends('layouts.app')
@section('title', 'Log Verifikasi')
@section('content')
<div class="admin-layout">
    @include('admin.partials.sidebar')
    <main class="admin-main">
        <div class="topbar">
            <h1>Log Verifikasi</h1>
        </div>
        <div class="page-content">
            <div class="toolbar">
                <form method="GET" style="display:flex;gap:0.5rem;flex:1;">
                    <input type="text" name="search" class="form-control" style="max-width:320px;" placeholder="Cari NINA..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                </form>
            </div>

            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NINA</th>
                            <th>Tipe</th>
                            <th>SIVIL</th>
                            <th>Blockchain</th>
                            <th>Dual Verified</th>
                            <th>Token ID</th>
                            <th>IP Address</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td style="font-family:monospace;font-size:0.75rem;">{{ $log->nina }}</td>
                            <td><span class="badge badge-info">{{ $log->query_type }}</span></td>
                            <td>
                                @if($log->sivil_valid)
                                    <span class="badge badge-success">Valid</span>
                                @else
                                    <span class="badge badge-danger">{{ $log->sivil_status }}</span>
                                @endif
                            </td>
                            <td>
                                @if($log->blockchain_valid)
                                    <span class="badge badge-success">Valid</span>
                                @else
                                    <span class="badge badge-danger">Invalid</span>
                                @endif
                            </td>
                            <td>
                                @if($log->dual_verified)
                                    <span class="badge badge-success" style="font-weight:700;">DUAL</span>
                                @else
                                    <span class="badge badge-secondary">—</span>
                                @endif
                            </td>
                            <td style="font-family:monospace;font-size:0.72rem;">{{ $log->token_id ?? '-' }}</td>
                            <td style="font-size:0.72rem;color:var(--text-muted);">{{ $log->ip_address }}</td>
                            <td style="font-size:0.72rem;color:var(--text-muted);">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="9" style="text-align:center;padding:2rem;color:var(--text-muted);">Belum ada log verifikasi</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($logs->hasPages())
                <div class="pagination">{{ $logs->withQueryString()->links() }}</div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
