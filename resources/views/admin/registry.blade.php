@extends('layouts.app')
@section('title', 'NINA Registry')
@section('content')
<div class="admin-layout">
    @include('admin.partials.sidebar')
    <main class="admin-main">
        <div class="topbar">
            <h1>NINA Registry</h1>
        </div>
        <div class="page-content">
            <div class="toolbar">
                <form method="GET" style="display:flex;gap:0.5rem;flex:1;">
                    <input type="text" name="search" class="form-control" style="max-width:320px;" placeholder="Cari NINA, NIM, atau nama..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                </form>
            </div>

            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>NINA</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>PT</th>
                            <th>Prodi</th>
                            <th>Jenjang</th>
                            <th>Status NINA</th>
                            <th>Synced</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registries as $r)
                        <tr>
                            <td><strong style="font-family:monospace;color:var(--primary);">{{ $r->nina }}</strong></td>
                            <td>{{ $r->nim }}</td>
                            <td>{{ $r->nama_mahasiswa }}</td>
                            <td style="font-size:0.75rem;">{{ $r->perguruan_tinggi }}</td>
                            <td>{{ $r->program_studi }}</td>
                            <td>{{ $r->jenjang }}</td>
                            <td>
                                @if($r->status === 'aktif')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Direvoke</span>
                                @endif
                            </td>
                            <td style="font-size:0.72rem;color:var(--text-muted);">{{ $r->synced_at?->format('d M Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--text-muted);">Belum ada NINA terdaftar</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($registries->hasPages())
                <div class="pagination">{{ $registries->withQueryString()->links() }}</div>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection
