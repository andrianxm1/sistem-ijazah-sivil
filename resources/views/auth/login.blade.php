@extends('layouts.app')
@section('title', 'Login Admin SIVIL')
@section('content')
<div class="login-wrapper">
    <div class="login-card">
        <div style="text-align:center;margin-bottom:1.5rem;">
            <div style="font-size:2.5rem; color: var(--primary); display: flex; justify-content: center; margin-bottom: 0.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2-1 4-2 7-2s5 1 7 2a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
        </div>
        <h1>Admin SIVIL</h1>
        <p class="subtitle">Masuk ke panel administrasi verifikasi ijazah</p>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="admin@sivil.go.id">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:0.75rem;">Masuk</button>
        </form>
        <p style="text-align:center;margin-top:1.5rem;font-size:0.72rem;color:var(--text-muted);">
            <a href="{{ route('verifikasi.index') }}" style="color:var(--primary);text-decoration:none;">← Kembali ke portal verifikasi</a>
        </p>
    </div>
</div>
@endsection
