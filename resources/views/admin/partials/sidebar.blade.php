<aside class="sidebar">
    <div class="sidebar-brand">
        <h2 style="display:flex; align-items:center; gap:0.5rem;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2-1 4-2 7-2s5 1 7 2a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
            SIVIL Admin
        </h2>
        <small>Panel Administrasi Verifikasi</small>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-label">Menu</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            📊 Dashboard
        </a>
        <a href="{{ route('admin.registry') }}" class="nav-link {{ request()->routeIs('admin.registry') ? 'active' : '' }}">
            📋 NINA Registry
        </a>
        <a href="{{ route('admin.logs') }}" class="nav-link {{ request()->routeIs('admin.logs') ? 'active' : '' }}">
            📝 Log Verifikasi
        </a>

        <div class="sidebar-label">Portal</div>
        <a href="{{ route('verifikasi.index') }}" class="nav-link">
            🔍 Portal Publik
        </a>
    </nav>

    <div class="sidebar-footer">
        <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.75rem;">
            <div class="user-avatar">{{ strtoupper(substr(auth('admin')->user()->name, 0, 1)) }}</div>
            <div>
                <div style="font-size:0.8rem;font-weight:600;color:#ffffff;">{{ auth('admin')->user()->name }}</div>
                <div style="font-size:0.68rem;color:#cbd5e1;">{{ ucfirst(auth('admin')->user()->role) }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm" style="width:100%;justify-content:center; color:#cbd5e1; border-color:#334155;">Keluar</button>
        </form>
    </div>
</aside>
