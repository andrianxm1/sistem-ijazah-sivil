@extends('layouts.app')
@section('title', 'Hasil Verifikasi')
@section('content')
<div class="portal-wrapper">
    <header class="portal-header">
        <div class="portal-brand">
            <div class="portal-brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2-1 4-2 7-2s5 1 7 2a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <div>
                <h1>SIVIL</h1>
                <small>Sistem Verifikasi Ijazah Luring</small>
            </div>
        </div>
        <a href="{{ route('verifikasi.index') }}" class="btn btn-outline btn-sm">← Verifikasi Ulang</a>
    </header>

    <main class="portal-main">
        <div class="result-card">
            {{-- Header —  Dual verified atau tidak --}}
            <div class="result-header {{ $dualVerified ? 'valid' : 'invalid' }}">
                <div class="result-icon">
                    @if($dualVerified)
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--success);"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--danger);"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                    @endif
                </div>
                <div class="result-title">
                    @if($dualVerified)
                        Ijazah Terverifikasi Ganda
                    @elseif($sivilValid && !$blockchainValid)
                        Terverifikasi SIVIL — Belum di Blockchain
                    @elseif(!$sivilValid && $blockchainValid)
                        Terverifikasi Blockchain — Tidak ada di SIVIL
                    @else
                        Ijazah Tidak Terverifikasi
                    @endif
                </div>
                <div class="result-subtitle">
                    NINA: <strong style="font-family:monospace;letter-spacing:0.05em;">{{ $nina }}</strong>
                </div>
            </div>

            <div class="result-body">
                {{-- Section 1: Verifikasi SIVIL --}}
                <div class="result-section" style="border-color: {{ $sivilValid ? 'rgba(16,185,129,0.3)' : 'rgba(239,68,68,0.3)' }};">
                    <div class="result-section-title" style="color: {{ $sivilValid ? 'var(--success)' : 'var(--danger)' }};">
                        @if($sivilValid)
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--success)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: text-bottom;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: text-bottom;"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                        @endif
                        Verifikasi SIVIL (Data Resmi)
                    </div>

                    @if($sivilValid && $sivilData)
                        <div class="result-row">
                            <span class="result-row-label">Nama Mahasiswa</span>
                            <span class="result-row-value">{{ $sivilData['nama_mahasiswa'] }}</span>
                        </div>
                        <div class="result-row">
                            <span class="result-row-label">NIM</span>
                            <span class="result-row-value">{{ $sivilData['nim'] }}</span>
                        </div>
                        <div class="result-row">
                            <span class="result-row-label">Perguruan Tinggi</span>
                            <span class="result-row-value">{{ $sivilData['perguruan_tinggi'] }}</span>
                        </div>
                        <div class="result-row">
                            <span class="result-row-label">Program Studi</span>
                            <span class="result-row-value">{{ $sivilData['program_studi'] }}</span>
                        </div>
                        <div class="result-row">
                            <span class="result-row-label">Jenjang</span>
                            <span class="result-row-value">{{ $sivilData['jenjang'] }}</span>
                        </div>
                        <div class="result-row">
                            <span class="result-row-label">Tanggal Lulus</span>
                            <span class="result-row-value">{{ $sivilData['tanggal_lulus'] ?? '-' }}</span>
                        </div>
                        <div class="result-row">
                            <span class="result-row-label">NINA Diterbitkan</span>
                            <span class="result-row-value">{{ $sivilData['issued_at'] ?? '-' }}</span>
                        </div>
                    @elseif($sivilStatus === 'revoked')
                        <p style="color:var(--danger);font-size:0.85rem;">⚠️ NINA ini telah <strong>DIREVOKE</strong> — ijazah tidak lagi berlaku.</p>
                    @else
                        <p style="color:var(--text-muted);font-size:0.85rem;">NINA tidak ditemukan di database SIVIL resmi.</p>
                    @endif
                </div>

                {{-- Section 2: Verifikasi Blockchain --}}
                <div class="result-section" style="border-color: {{ $blockchainValid ? 'rgba(16,185,129,0.3)' : 'rgba(239,68,68,0.3)' }};">
                    <div class="result-section-title" style="color: {{ $blockchainValid ? 'var(--success)' : 'var(--danger)' }};">
                        @if($blockchainValid)
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--success)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: text-bottom;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: text-bottom;"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                        @endif
                        Verifikasi Blockchain (Polygon Amoy)
                    </div>

                    @if($blockchainValid)
                        <div class="result-row">
                            <span class="result-row-label">Token ID</span>
                            <span class="result-row-value" style="font-family:monospace;">#{{ $blockchainData['token_id'] }}</span>
                        </div>
                        <div class="result-row">
                            <span class="result-row-label">Owner (Custodial Wallet)</span>
                            <span class="result-row-value" style="font-family:monospace;font-size:0.72rem;">{{ $blockchainData['owner'] ?? '-' }}</span>
                        </div>
                        <div class="result-row">
                            <span class="result-row-label">Non-Transferable (SBT)</span>
                            <span class="result-row-value" style="color:var(--success); display: flex; align-items: center; gap: 4px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                Ya
                            </span>
                        </div>
                        
                        @if(isset($blockchainData['cid']) && $blockchainData['cid'])
                        <div class="result-row" style="margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px dashed rgba(255,255,255,0.1);">
                            <span class="result-row-label">CID IPFS (Encrypted Data)</span>
                            <span class="result-row-value" style="font-family:monospace;font-size:0.75rem;background:rgba(255,255,255,0.05);padding:0.25rem 0.5rem;border-radius:4px;word-break:break-all;">
                                {{ $blockchainData['cid'] }}
                            </span>
                        </div>
                        @endif

                        @if(isset($blockchainData['tx_hash']) && $blockchainData['tx_hash'])
                        <div class="result-row">
                            <span class="result-row-label">Bukti Transaksi (TxHash)</span>
                            <span class="result-row-value">
                                <a href="https://amoy.polygonscan.com/tx/{{ $blockchainData['tx_hash'] }}" target="_blank" style="color:#8b5cf6;text-decoration:none;font-family:monospace;font-size:0.75rem;display:flex;align-items:center;gap:0.25rem;">
                                    Buka di Polygonscan <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                                </a>
                            </span>
                        </div>
                        @endif

                        @if(isset($blockchainData['contract_address']) && $blockchainData['contract_address'])
                        <div class="result-row">
                            <span class="result-row-label">Smart Contract</span>
                            <span class="result-row-value">
                                <a href="https://amoy.polygonscan.com/address/{{ $blockchainData['contract_address'] }}#readContract" target="_blank" style="color:#8b5cf6;text-decoration:none;font-family:monospace;font-size:0.75rem;display:flex;align-items:center;gap:0.25rem;">
                                    Lihat Kontrak (Read) <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                                </a>
                            </span>
                        </div>
                        @endif
                        @if(isset($blockchainData['correct_owner']))
                        <div class="result-row">
                            <span class="result-row-label">Owner Valid</span>
                            <span class="result-row-value" style="color:{{ $blockchainData['correct_owner'] ? 'var(--success)' : 'var(--danger)' }};">
                                @if($blockchainData['correct_owner'])
                                    <span style="display: flex; align-items: center; gap: 4px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                        Cocok dengan wallet Rektor
                                    </span>
                                @else
                                    <span style="display: flex; align-items: center; gap: 4px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                                        Tidak cocok
                                    </span>
                                @endif
                            </span>
                        </div>
                        @endif
                    @else
                        <p style="color:var(--text-muted);font-size:0.85rem;">
                            {{ $blockchainData['message'] ?? 'NFT ijazah tidak ditemukan di blockchain.' }}
                        </p>
                    @endif
                </div>

                {{-- Summary --}}
                <div style="text-align:center;padding:1rem 0;font-size:0.78rem;color:var(--text-muted);">
                    Verifikasi ID: #{{ $logId }} — {{ now()->format('d M Y H:i:s') }}
                </div>

                <div style="text-align:center;">
                    <a href="{{ route('verifikasi.index') }}" class="btn btn-primary" style="padding:0.75rem 2rem;">
                        🔍 Verifikasi NINA Lain
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
