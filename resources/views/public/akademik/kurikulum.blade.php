@extends('public.layouts.app')

@section('title', 'Kurikulum & Mata Kuliah — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Struktur Kurikulum dan Sebaran Mata Kuliah S1 Bisnis Digital Universitas Dharma Andalas.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Akademik</span>
            <span>›</span>
            <span>Kurikulum</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="book-open" size="13" />
            <span>Kurikulum Berbasis OBE & MBKM</span>
        </div>
        <h1 class="page-banner-title">Kurikulum & Struktur Mata Kuliah</h1>
        <p class="page-banner-desc">
            {{ $kurikulum->nama ?? 'Kurikulum Berbasis Capaian Pembelajaran (Outcome-Based Education)' }}
            @if($kurikulum && $kurikulum->total_sks > 0)
                — Terdaftar {{ $kurikulum->total_sks }} SKS
            @endif
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        @if($kurikulum && $kurikulum->deskripsi)
            <div class="neu-card" style="margin-bottom:32px;">
                <h3 style="font-size:17px;font-weight:700;color:var(--navy);margin-bottom:8px;">Deskripsi Kurikulum</h3>
                <p style="font-size:14px;color:#334155;line-height:1.7;">{{ $kurikulum->deskripsi }}</p>
            </div>
        @endif

        @if($kurikulum && $kurikulum->mataKuliah && $kurikulum->mataKuliah->count() > 0)
            @php
                $grouped = $kurikulum->mataKuliah->groupBy('semester');
            @endphp
            <div style="display:flex;flex-direction:column;gap:28px;">
                @foreach($grouped as $smt => $mkList)
                    <div class="neu-card" style="padding:0;overflow:hidden;">
                        <div style="padding:16px 22px;background:var(--navy);color:#ffffff;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                            <h3 style="font-size:16px;font-weight:800;color:#ffffff;">Semester {{ $smt }}</h3>
                            <span style="font-size:12px;background:rgba(255,255,255,0.15);padding:3px 10px;border-radius:999px;">
                                Total: {{ $mkList->sum('sks') }} SKS ({{ $mkList->count() }} Mata Kuliah)
                            </span>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th style="width:120px;">Kode MK</th>
                                        <th>Nama Mata Kuliah</th>
                                        <th style="width:80px;text-align:center;">SKS</th>
                                        <th style="width:120px;">Jenis</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mkList as $mk)
                                        <tr>
                                            <td style="font-weight:700;color:var(--primary);">{{ $mk->kode ?: '-' }}</td>
                                            <td style="font-weight:600;color:var(--navy);">{{ $mk->nama }}</td>
                                            <td style="text-align:center;font-weight:700;">{{ $mk->sks }}</td>
                                            <td>
                                                <span class="badge {{ $mk->jenis === 'wajib' ? 'badge-info' : 'badge-warning' }}">
                                                    {{ ucfirst($mk->jenis) }}
                                                </span>
                                            </td>
                                            <td class="text-muted">{{ $mk->deskripsi ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Default Curriculum preview if empty --}}
            <div class="neu-card" style="text-align:center;padding:48px 24px;">
                <div style="width:56px;height:56px;border-radius:14px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:var(--neu-btn);">
                    <x-icon name="book-open" size="28" />
                </div>
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Informasi Kurikulum Sedang Disinkronkan</h3>
                <p style="color:var(--text-muted);font-size:14px;max-width:540px;margin:0 auto 20px;">
                    Program Studi S1 Bisnis Digital menerapkan kurikulum 144 SKS siap kerja dengan program magang industri bersertifikat (MBKM).
                </p>
                <a href="{{ route('contact.index') }}" class="btn btn-primary">
                    <x-icon name="mail" size="14" />
                    <span>Konsultasi Kurikulum PMB</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
