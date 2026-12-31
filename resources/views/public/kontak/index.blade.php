@extends('public.layouts.app')

@section('title', 'Kontak & Lokasi Kampus — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Hubungi Sekretariat Program Studi S1 Bisnis Digital Universitas Dharma Andalas Padang.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Kontak & Lokasi</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="mail" size="13" />
            <span>Layanan Informasi & PMB</span>
        </div>
        <h1 class="page-banner-title">Kontak Kami & Konsultasi Perkuliahan</h1>
        <p class="page-banner-desc">
            Sampaikan pertanyaan, konsultasi pendaftaran, atau inisiasi kemitraan strategis bersama S1 Bisnis Digital UNIDHA.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Informasi Kampus & Maps -->
            <div>
                <div class="neu-card" style="margin-bottom:24px;">
                    <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Sekretariat Program Studi</h3>
                    <p style="font-size:13.5px;color:var(--text-muted);line-height:1.6;">
                        {{ $siteSettings['fakultas_name'] ?? 'Fakultas Ekonomi dan Bisnis' }}, {{ $siteSettings['universitas_name'] ?? 'Universitas Dharma Andalas' }}.
                    </p>

                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <x-icon name="map-pin" size="18" />
                            </div>
                            <div>
                                <div class="contact-info-title">Lokasi Kampus</div>
                                <div class="contact-info-val">{{ $siteSettings['contact_address'] ?? 'Jl. Simpang Haru / Sawahan, Kota Padang, Sumatera Barat 25121' }}</div>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <x-icon name="mail" size="18" />
                            </div>
                            <div>
                                <div class="contact-info-title">Email Resmi</div>
                                <div class="contact-info-val">{{ $siteSettings['contact_email'] ?? 'bisnisdigital@unidha.ac.id' }}</div>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon">
                                <x-icon name="phone" size="18" />
                            </div>
                            <div>
                                <div class="contact-info-title">Layanan WhatsApp PMB</div>
                                <div class="contact-info-val">{{ $siteSettings['contact_whatsapp'] ?? '+62 812-3456-7890' }}</div>
                                <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px;">{{ $siteSettings['contact_hours'] ?? 'Senin - Sabtu: 08:00 - 16:00 WIB' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                @if(!empty($siteSettings['contact_maps_embed']))
                    <div class="neu-card" style="padding:10px;overflow:hidden;height:280px;">
                        <iframe src="{{ $siteSettings['contact_maps_embed'] }}" width="100%" height="100%" style="border:0;border-radius:10px;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                @endif
            </div>

            <!-- Formulir Kirim Pesan -->
            <div class="neu-card">
                <h3 style="font-size:19px;font-weight:800;color:var(--navy);margin-bottom:6px;">Kirim Pesan Langsung</h3>
                <p style="font-size:13px;color:var(--text-muted);margin-bottom:24px;">Pesan Anda tersimpan di sistem CMS admin kami dan akan dibalas secepatnya.</p>

                @if(session('success'))
                    <div style="background:#ecfdf5;color:#065f46;padding:12px 16px;border-radius:10px;font-size:13.5px;margin-bottom:20px;border:1px solid #a7f3d0;display:flex;align-items:center;gap:8px;">
                        <x-icon name="check" size="16" />
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div style="background:#fef2f2;color:#991b1b;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:20px;border:1px solid #fecdd3;">
                        <ul style="padding-left:16px;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Contoh: Ahmad Fauzan" required value="{{ old('nama') }}">
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div class="form-group">
                            <label for="email">Alamat Email *</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required value="{{ old('email') }}">
                        </div>
                        <div class="form-group">
                            <label for="telepon">Nomor WhatsApp / HP</label>
                            <input type="text" id="telepon" name="telepon" class="form-control" placeholder="0812xxxxxxxx" value="{{ old('telepon') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subjek">Topik Pertanyaan</label>
                        <input type="text" id="subjek" name="subjek" class="form-control" placeholder="Pendaftaran PMB / Beasiswa / Kurikulum" value="{{ old('subjek') }}">
                    </div>

                    <div class="form-group">
                        <label for="pesan">Pesan Anda *</label>
                        <textarea id="pesan" name="pesan" class="form-control" rows="5" placeholder="Tuliskan pertanyaan Anda dengan jelas..." required>{{ old('pesan') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;margin-top:10px;">
                        <x-icon name="mail" size="15" />
                        <span>Kirim Pesan Sekarang</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
