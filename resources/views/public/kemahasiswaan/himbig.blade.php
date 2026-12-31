@extends('public.layouts.app')

@section('title', ($siteSettings['himbig_org_name'] ?? 'HIMBIG — Himpunan Mahasiswa Bisnis Digital') . ' — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', Str::limit($siteSettings['himbig_description'] ?? 'Profil Himpunan Mahasiswa Bisnis Digital (HIMBIG) Universitas Dharma Andalas.', 155))

@section('content')
{{-- Page Banner --}}
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Kemahasiswaan</span>
            <span>›</span>
            <span>HIMBIG</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="users" size="13" />
            <span>Organisasi Mahasiswa Resmi • Periode {{ $siteSettings['himbig_periode'] ?? '2026/2027' }}</span>
        </div>

        <div style="display:flex;align-items:center;gap:20px;flex-wrap:wrap;margin-top:12px;">
            @if(!empty($siteSettings['himbig_logo']))
                <div style="width:72px;height:72px;border-radius:18px;background:#ffffff;padding:8px;box-shadow:var(--neu-btn);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <img src="{{ asset('storage/' . $siteSettings['himbig_logo']) }}" alt="Logo HIMBIG" style="max-width:100%;max-height:100%;object-fit:contain;">
                </div>
            @endif
            <div style="flex:1;min-width:280px;">
                <h1 class="page-banner-title" style="margin-bottom:8px;">
                    {{ $siteSettings['himbig_org_name'] ?? 'HIMBIG — Himpunan Mahasiswa Bisnis Digital' }}
                </h1>
                <p class="page-banner-desc">
                    {{ $siteSettings['himbig_description'] ?? 'Organisasi kemahasiswaan tingkat program studi yang menaungi seluruh mahasiswa S1 Bisnis Digital Universitas Dharma Andalas.' }}
                </p>
            </div>
        </div>
    </div>
</div>

<div class="section">
    <div class="container">
        <div style="display:flex;flex-direction:column;gap:36px;">

            {{-- 1. PROFIL ORGANISASI, VISI & MISI --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;" class="himbig-two-col">
                {{-- Visi --}}
                <div class="neu-card" style="display:flex;flex-direction:column;">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                        <div style="width:40px;height:40px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;box-shadow:var(--neu-btn);flex-shrink:0;">
                            <x-icon name="award" size="20" />
                        </div>
                        <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin:0;">Visi HIMBIG</h3>
                    </div>
                    <div style="font-size:14px;color:#334155;line-height:1.8;flex:1;background:#f8fafc;padding:16px;border-radius:10px;border:1px solid var(--border-soft);box-shadow:var(--neu-inset);">
                        {{ $siteSettings['himbig_visi'] ?? 'Menjadi himpunan mahasiswa bisnis digital yang inovatif, berdaya saing, dan berintegritas tinggi dalam mencetak talenta technopreneur unggul.' }}
                    </div>
                </div>

                {{-- Misi HIMBIG --}}
                <div class="neu-card" style="display:flex;flex-direction:column;">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
                        <div style="width:40px;height:40px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;border:1px solid var(--border);flex-shrink:0;">
                            <x-icon name="check" size="20" />
                        </div>
                        <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin:0;">Misi HIMBIG</h3>
                    </div>
                    @php
                        $himbigMisiRaw = !empty($siteSettings['himbig_misi'])
                            ? array_filter(array_map('trim', explode("\n", $siteSettings['himbig_misi'])))
                            : [
                                'Menumbuhkembangkan potensi akademik dan keahlian digital terapan mahasiswa.',
                                'Mengakselerasi kolaborasi dengan industri digital, startup, dan ekosistem technopreneurship.',
                                'Mewadahi aspirasi, solidaritas, dan kreativitas mahasiswa Bisnis Digital UNIDHA.'
                            ];
                    @endphp
                    <div style="display:flex;flex-direction:column;gap:10px;flex:1;">
                        @foreach($himbigMisiRaw as $idx => $misi)
                            @php
                                $cleanMisi = preg_replace('/^(\d+[\.\)\-]\s*|\-\s*)/', '', $misi);
                            @endphp
                            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 14px;background:#ffffff;border:1px solid var(--border-soft);border-radius:10px;box-shadow:var(--neu-flat);">
                                <span style="width:26px;height:26px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:11.5px;flex-shrink:0;">{{ $idx + 1 }}</span>
                                <div style="font-size:13.5px;color:#334155;line-height:1.6;">{{ $cleanMisi }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 2. SUSUNAN PENGURUS HIMBIG (BAGAN HIERARKI ORGANISASI) --}}
            <div class="neu-card" id="pengurus">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;border-bottom:1px solid var(--border-soft);padding-bottom:16px;">
                    <div>
                        <div style="font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">
                            Bagan Struktur Organisasi
                        </div>
                        <h2 style="font-size:22px;font-weight:800;color:var(--navy);margin:0;">
                            Susunan Kepengurusan HIMBIG
                        </h2>
                    </div>
                    <div class="badge" style="background:var(--primary-light);color:var(--primary);padding:6px 14px;font-size:12.5px;font-weight:700;border-radius:999px;">
                        Periode {{ $siteSettings['himbig_periode'] ?? '2026/2027' }}
                    </div>
                </div>

                @php
                    $showWakilHimbig = ($siteSettings['himbig_show_wakil_ketua'] ?? '1') == '1';
                    
                    $ketuaHimbig = null;
                    $wakilHimbig = null;
                    $bphList = collect();
                    $divisiGroups = collect();

                    if (isset($pengurus) && $pengurus->count() > 0) {
                        foreach ($pengurus as $item) {
                            // Prioritaskan jabatan_id jika tersedia, fallback ke string matching
                            $jabId = $item->jabatan_id ?? null;
                            $jabNama = strtolower($item->jabatanRel->nama ?? $item->jabatan ?? '');
                            $isStruktural = $item->jabatanRel->is_struktural ?? false;

                            if (!$ketuaHimbig && $jabId === 1) {
                                // ID 1 = Ketua Umum
                                $ketuaHimbig = $item;
                            } elseif (!$ketuaHimbig && !$jabId && (str_contains($jabNama, 'ketua') || str_contains($jabNama, 'kahim')) && !str_contains($jabNama, 'wakil') && !str_contains($jabNama, 'bidang') && !str_contains($jabNama, 'divisi')) {
                                $ketuaHimbig = $item;
                            } elseif (!$wakilHimbig && $jabId === 2) {
                                // ID 2 = Wakil Ketua
                                $wakilHimbig = $item;
                            } elseif (!$wakilHimbig && !$jabId && str_contains($jabNama, 'wakil')) {
                                $wakilHimbig = $item;
                            } elseif ($isStruktural || (!$jabId && (str_contains($jabNama, 'sekretaris') || str_contains($jabNama, 'bendahara')))) {
                                // Semua jabatan struktural lain (Sekretaris, Bendahara, dst) → BPH
                                $bphList->push($item);
                            } else {
                                $groupName = $item->divisiRel->nama ?? ($item->divisi ? trim($item->divisi) : '') ?: 'Pengurus / Anggota';
                                if (!$divisiGroups->has($groupName)) {
                                    $divisiGroups->put($groupName, collect());
                                }
                                $divisiGroups->get($groupName)->push($item);
                            }
                        }

                        // Fallback jika tidak ada yang cocok sebagai ketua secara nama jabatan
                        if (!$ketuaHimbig && $pengurus->isNotEmpty()) {
                            $ketuaHimbig = $pengurus->first();
                        }
                    }
                @endphp

                @if(isset($pengurus) && $pengurus->count() > 0)
                    <div style="display:flex;flex-direction:column;align-items:center;width:100%;padding:10px 0;">
                        {{-- 1. KETUA UMUM / KETUA HIMBIG --}}
                        @if($ketuaHimbig)
                            <div style="max-width:340px;width:100%;background:#ffffff;border-radius:16px;border:2px solid var(--primary);box-shadow:0 10px 24px -6px rgba(13,148,136,0.18);padding:22px 20px;text-align:center;position:relative;">
                                <div style="width:90px;height:90px;border-radius:50%;overflow:hidden;background:#f1f5f9;border:3px solid #ffffff;box-shadow:0 4px 12px rgba(0,0,0,0.1);margin:0 auto 12px;display:flex;align-items:center;justify-content:center;">
                                    @if($ketuaHimbig->foto)
                                        <img src="{{ asset('storage/' . $ketuaHimbig->foto) }}" alt="{{ $ketuaHimbig->nama }}" style="width:100%;height:100%;object-fit:cover;object-position:center 20%;">
                                    @else
                                        <div style="width:100%;height:100%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:24px;">
                                            {{ strtoupper(substr($ketuaHimbig->nama, 0, 2)) }}
                                        </div>
                                    @endif
                                </div>
                                <span style="display:inline-block;background:var(--primary);color:#fff;font-size:11.5px;font-weight:800;padding:4px 12px;border-radius:999px;margin-bottom:8px;letter-spacing:0.3px;">
                                    {{ $ketuaHimbig->jabatan }}
                                </span>
                                <h4 style="font-size:16px;font-weight:800;color:var(--navy);margin-bottom:3px;line-height:1.35;">
                                    {{ $ketuaHimbig->nama }}
                                </h4>
                                @if($ketuaHimbig->deskripsi)
                                    <p style="font-size:12px;color:#64748b;line-height:1.45;margin:6px 0 0;font-style:italic;">
                                        "{{ $ketuaHimbig->deskripsi }}"
                                    </p>
                                @endif
                            </div>
                        @endif

                        {{-- Garis vertikal 1 --}}
                        <div style="width:2px;height:28px;background:var(--border);margin:0 auto;"></div>

                        {{-- 2. WAKIL KETUA (Hanya jika aktif dan ada) --}}
                        @if($showWakilHimbig && $wakilHimbig)
                            <div style="max-width:320px;width:100%;background:#ffffff;border-radius:12px;border:1.5px solid var(--blue);box-shadow:var(--neu-shadow-sm);padding:18px 16px;text-align:center;">
                                <div style="width:80px;height:80px;border-radius:50%;overflow:hidden;background:#f1f5f9;border:3px solid #ffffff;box-shadow:0 4px 10px rgba(0,0,0,0.08);margin:0 auto 10px;display:flex;align-items:center;justify-content:center;">
                                    @if($wakilHimbig->foto)
                                        <img src="{{ asset('storage/' . $wakilHimbig->foto) }}" alt="{{ $wakilHimbig->nama }}" style="width:100%;height:100%;object-fit:cover;object-position:center 20%;">
                                    @else
                                        <div style="width:100%;height:100%;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:22px;">
                                            {{ strtoupper(substr($wakilHimbig->nama, 0, 2)) }}
                                        </div>
                                    @endif
                                </div>
                                <span style="display:inline-block;background:var(--primary-light);color:var(--blue);font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;margin-bottom:6px;">
                                    {{ $wakilHimbig->jabatan }}
                                </span>
                                <h4 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:3px;">
                                    {{ $wakilHimbig->nama }}
                                </h4>
                                @if($wakilHimbig->deskripsi)
                                    <p style="font-size:11.5px;color:#64748b;line-height:1.4;margin:4px 0 0;font-style:italic;">
                                        "{{ $wakilHimbig->deskripsi }}"
                                    </p>
                                @endif
                            </div>
                            <div style="width:2px;height:28px;background:#cbd5e1;margin:0 auto;"></div>
                        @endif

                        {{-- 3. SEKRETARIS & BENDAHARA (BPH) --}}
                        @if($bphList->count() > 0)
                            <div style="width:100%;max-width:760px;margin:4px 0;">
                                <div style="text-align:center;margin-bottom:14px;">
                                    <span style="font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--primary);background:var(--primary-light);padding:4px 14px;border-radius:999px;">
                                        Sekretariat & Kebendaharaan
                                    </span>
                                </div>
                                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:16px;">
                                    @foreach($bphList as $bph)
                                        <div style="background:#ffffff;border:1px solid var(--border-soft);border-radius:12px;padding:16px;text-align:center;box-shadow:var(--neu-shadow-sm);">
                                            <div style="width:70px;height:70px;border-radius:50%;overflow:hidden;background:#f8fafc;border:2px solid #ffffff;box-shadow:0 3px 8px rgba(0,0,0,0.06);margin:0 auto 10px;display:flex;align-items:center;justify-content:center;">
                                                @if($bph->foto)
                                                    <img src="{{ asset('storage/' . $bph->foto) }}" alt="{{ $bph->nama }}" style="width:100%;height:100%;object-fit:cover;object-position:center 20%;">
                                                @else
                                                    <div style="width:100%;height:100%;background:#e2e8f0;color:#475569;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:18px;">
                                                        {{ strtoupper(substr($bph->nama, 0, 2)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <span style="display:inline-block;background:#f1f5f9;color:#334155;font-size:11px;font-weight:700;padding:2px 8px;border-radius:999px;margin-bottom:4px;">
                                                {{ $bph->jabatan }}
                                            </span>
                                            <h5 style="font-size:14px;font-weight:700;color:var(--navy);margin-bottom:2px;">
                                                {{ $bph->nama }}
                                            </h5>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div style="width:2px;height:28px;background:#cbd5e1;margin:12px auto 0;"></div>
                        @endif

                        {{-- 4. DIVISI & DEPARTEMEN --}}
                        @if($divisiGroups->count() > 0)
                            <div style="width:100%;margin-top:8px;">
                                <div style="text-align:center;margin-bottom:18px;">
                                    <span style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#475569;background:#f1f5f9;padding:4px 14px;border-radius:999px;">
                                        Divisi & Departemen Operasional
                                    </span>
                                </div>
                                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:20px;">
                                    @foreach($divisiGroups as $divisiName => $members)
                                        <div style="background:#ffffff;border:1px solid var(--border-soft);border-radius:14px;overflow:hidden;box-shadow:var(--neu-shadow-sm);display:flex;flex-direction:column;">
                                            <div style="background:var(--surface-subtle);padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:8px;">
                                                <x-icon name="users" size="14" style="color:var(--primary);" />
                                                <h5 style="font-size:13.5px;font-weight:800;color:var(--navy);margin:0;">
                                                    {{ $divisiName }}
                                                </h5>
                                            </div>
                                            <div style="padding:16px;display:flex;flex-direction:column;gap:12px;flex:1;">
                                                @foreach($members as $m)
                                                    <div style="display:flex;align-items:center;gap:12px;padding:8px;background:#f8fafc;border-radius:10px;border:1px solid #f1f5f9;">
                                                        <div style="width:46px;height:46px;border-radius:50%;overflow:hidden;background:#e2e8f0;flex-shrink:0;border:2px solid #ffffff;box-shadow:0 2px 5px rgba(0,0,0,0.06);display:flex;align-items:center;justify-content:center;">
                                                            @if($m->foto)
                                                                <img src="{{ asset('storage/' . $m->foto) }}" alt="{{ $m->nama }}" style="width:100%;height:100%;object-fit:cover;object-position:center 20%;">
                                                            @else
                                                                <span style="font-size:14px;font-weight:700;color:#64748b;">
                                                                    {{ strtoupper(substr($m->nama, 0, 2)) }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <div style="flex:1;min-width:0;">
                                                            <div style="font-size:13px;font-weight:700;color:var(--navy);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                                {{ $m->nama }}
                                                            </div>
                                                            <div style="font-size:11px;color:var(--primary);font-weight:600;">
                                                                {{ $m->jabatan }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div style="text-align:center;padding:36px 16px;background:#f8fafc;border-radius:12px;border:1px dashed var(--border-soft);">
                        <x-icon name="users" size="32" style="color:var(--muted);margin-bottom:8px;" />
                        <h4 style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:4px;">Susunan Pengurus Sedang Disusun</h4>
                        <p style="font-size:13px;color:var(--text-muted);">Data susunan pengurus periode aktif akan segera diperbarui oleh pengurus himpunan.</p>
                    </div>
                @endif
            </div>

            {{-- 3. KEGIATAN MAHASISWA HIMBIG --}}
            <div class="neu-card" id="kegiatan">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;border-bottom:1px solid var(--border-soft);padding-bottom:14px;">
                    <div>
                        <div style="font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">
                            Aktivitas & Event
                        </div>
                        <h2 style="font-size:22px;font-weight:800;color:var(--navy);margin:0;">
                            Kegiatan Mahasiswa HIMBIG
                        </h2>
                    </div>
                </div>

                @if(isset($kegiatan) && $kegiatan->count() > 0)
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px;">
                        @foreach($kegiatan as $kg)
                        <div style="background:#ffffff;border:1px solid var(--border-soft);border-radius:14px;overflow:hidden;box-shadow:var(--neu-shadow-sm);display:flex;flex-direction:column;transition:transform 0.2s;">
                            <div style="height:170px;background:#0f172a;overflow:hidden;position:relative;">
                                @if($kg->foto_utama)
                                    <img src="{{ asset('storage/' . $kg->foto_utama) }}" alt="{{ $kg->judul }}" style="width:100%;height:100%;object-fit:cover;">
                                @else
                                    <div style="width:100%;height:100%;background:var(--navy);display:flex;align-items:center;justify-content:center;color:#cbd5e1;">
                                        <x-icon name="calendar" size="36" />
                                    </div>
                                @endif
                                @if($kg->tanggal)
                                <div style="position:absolute;bottom:10px;left:10px;background:rgba(15,23,42,0.85);backdrop-filter:blur(4px);color:#fff;font-size:11.5px;font-weight:600;padding:3px 10px;border-radius:6px;display:flex;align-items:center;gap:5px;">
                                    <x-icon name="calendar" size="12" />
                                    <span>{{ $kg->formatted_tanggal }}</span>
                                </div>
                                @endif
                            </div>

                            <div style="padding:18px;flex:1;display:flex;flex-direction:column;">
                                <h3 style="font-size:16.5px;font-weight:700;color:var(--navy);margin-bottom:8px;line-height:1.4;">
                                    {{ $kg->judul }}
                                </h3>
                                @if($kg->lokasi)
                                <div style="font-size:12px;color:var(--primary);font-weight:600;margin-bottom:10px;display:flex;align-items:center;gap:4px;">
                                    <x-icon name="map-pin" size="13" />
                                    <span>{{ $kg->lokasi }}</span>
                                </div>
                                @endif
                                @if($kg->deskripsi)
                                <p style="font-size:13px;color:#475569;line-height:1.6;margin-bottom:14px;flex:1;">
                                    {{ Str::limit(strip_tags($kg->deskripsi), 130) }}
                                </p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center;padding:36px 16px;background:#f8fafc;border-radius:12px;border:1px dashed var(--border-soft);">
                        <x-icon name="calendar" size="32" style="color:var(--muted);margin-bottom:8px;" />
                        <h4 style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:4px;">Belum Ada Agenda Kegiatan Baru</h4>
                        <p style="font-size:13px;color:var(--text-muted);">Agenda kegiatan mahasiswa akan diumumkan melalui laman ini.</p>
                    </div>
                @endif
            </div>

            {{-- 4. ALBUM FOTO DOKUMENTASI KEGIATAN --}}
            <div class="neu-card" id="album">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px;border-bottom:1px solid var(--border-soft);padding-bottom:14px;">
                    <div>
                        <div style="font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">
                            Galeri Dokumentasi
                        </div>
                        <h2 style="font-size:22px;font-weight:800;color:var(--navy);margin:0;">
                            Album Foto Kegiatan HIMBIG
                        </h2>
                    </div>
                </div>

                @if(isset($albums) && $albums->count() > 0)
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:24px;">
                        @foreach($albums as $alb)
                        <div class="himbig-album-card" style="background:#ffffff;border:1px solid var(--border-soft);border-radius:14px;overflow:hidden;box-shadow:var(--neu-shadow-sm);display:flex;flex-direction:column;cursor:pointer;transition:transform 0.2s, box-shadow 0.2s;"
                             onclick="openPublicAlbumModal({{ $alb->id }})">
                            <div style="height:180px;background:#0f172a;position:relative;overflow:hidden;">
                                @if($alb->foto_sampul)
                                    <img src="{{ asset('storage/' . $alb->foto_sampul) }}" alt="{{ $alb->judul }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s;" class="album-cover-img">
                                @elseif($alb->photos->first())
                                    <img src="{{ asset('storage/' . $alb->photos->first()->foto) }}" alt="{{ $alb->judul }}" style="width:100%;height:100%;object-fit:cover;" class="album-cover-img">
                                @else
                                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#94a3b8;flex-direction:column;gap:6px;">
                                        <x-icon name="image" size="36" />
                                        <span style="font-size:12px;">Dokumentasi Foto</span>
                                    </div>
                                @endif

                                <div style="position:absolute;top:10px;right:10px;background:rgba(15,23,42,0.85);backdrop-filter:blur(4px);color:#fff;font-size:11.5px;font-weight:700;padding:4px 10px;border-radius:999px;display:flex;align-items:center;gap:5px;">
                                    <x-icon name="camera" size="12" />
                                    <span>{{ $alb->photos_count }} Foto</span>
                                </div>
                            </div>

                            <div style="padding:18px;flex:1;display:flex;flex-direction:column;">
                                <h3 style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:6px;line-height:1.4;">
                                    {{ $alb->judul }}
                                </h3>
                                @if($alb->tanggal_kegiatan)
                                <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px;display:flex;align-items:center;gap:5px;">
                                    <x-icon name="calendar" size="12" />
                                    <span>{{ $alb->formatted_tanggal }}</span>
                                </div>
                                @endif
                                @if($alb->deskripsi)
                                <p style="font-size:12.5px;color:#475569;line-height:1.6;margin-bottom:14px;flex:1;">
                                    {{ Str::limit($alb->deskripsi, 90) }}
                                </p>
                                @endif

                                <div style="display:flex;align-items:center;gap:6px;font-size:13px;font-weight:700;color:var(--primary);margin-top:auto;">
                                    <span>Buka Galeri Foto</span>
                                    <x-icon name="arrow-right" size="13" />
                                </div>
                            </div>
                        </div>

                        {{-- Hidden Data for Public Modal Lightbox --}}
                        <div id="album-data-{{ $alb->id }}" style="display:none;"
                             data-title="{{ $alb->judul }}"
                             data-date="{{ $alb->formatted_tanggal }}"
                             data-desc="{{ $alb->deskripsi }}"
                             data-url="{{ route('kemahasiswaan.himbig.album', $alb->slug) }}"
                             data-photos='@json($alb->photos->map(fn($p) => asset("storage/" . $p->foto)))'>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center;padding:36px 16px;background:#f8fafc;border-radius:12px;border:1px dashed var(--border-soft);">
                        <x-icon name="image" size="32" style="color:var(--muted);margin-bottom:8px;" />
                        <h4 style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:4px;">Belum Ada Album Foto Dokumentasi</h4>
                        <p style="font-size:13px;color:var(--text-muted);">Dokumentasi foto kegiatan mahasiswa akan dipublikasikan pada bagian ini.</p>
                    </div>
                @endif
            </div>

            {{-- 5. KONTAK KHUSUS PENGURUS HIMBIG --}}
            @if(($siteSettings['contact_himbig_visible'] ?? '1') === '1')
                @php
                    $himbigWa = $siteSettings['contact_himbig_whatsapp'] ?? '';
                    $himbigEmail = $siteSettings['contact_himbig_email'] ?? '';
                    $himbigIg = $siteSettings['contact_himbig_instagram'] ?? '';
                    $himbigTiktok = $siteSettings['contact_himbig_tiktok'] ?? '';
                    $himbigYoutube = $siteSettings['contact_himbig_youtube'] ?? '';
                    $himbigAddress = $siteSettings['contact_himbig_address'] ?? '';
                    $himbigBtnLabel = $siteSettings['contact_himbig_btn_label'] ?? 'Hubungi HIMBIG';
                    $himbigWaMsg = $siteSettings['contact_himbig_wa_message'] ?? 'Halo HIMBIG UNIDHA, saya ingin bertanya tentang kegiatan kemahasiswaan.';
                    $hasAnyContact = $himbigWa || $himbigEmail || $himbigIg || $himbigTiktok || $himbigYoutube || $himbigAddress;
                @endphp

                @if($hasAnyContact)
                <div class="neu-card" id="kontak">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;border-bottom:1px solid var(--border-soft);padding-bottom:14px;">
                        <div style="width:40px;height:40px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;box-shadow:var(--neu-btn);flex-shrink:0;">
                            <x-icon name="phone" size="20" />
                        </div>
                        <div>
                            <div style="font-size:12px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;">
                                Kontak Langsung
                            </div>
                            <h2 style="font-size:22px;font-weight:800;color:var(--navy);margin:0;">
                                Kontak Pengurus HIMBIG
                            </h2>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;margin-bottom:24px;">
                        @if($himbigAddress)
                        <div style="display:flex;align-items:flex-start;gap:12px;background:#f8fafc;padding:16px;border-radius:12px;border:1px solid var(--border-soft);box-shadow:var(--neu-inset);">
                            <div style="width:38px;height:38px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:var(--neu-btn);">
                                <x-icon name="map-pin" size="18" />
                            </div>
                            <div>
                                <div style="font-size:11.5px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;">Sekretariat HIMBIG</div>
                                <div style="font-size:13.5px;color:var(--text);line-height:1.5;">{{ $himbigAddress }}</div>
                            </div>
                        </div>
                        @endif

                        @if($himbigEmail)
                        <div style="display:flex;align-items:flex-start;gap:12px;background:#f8fafc;padding:16px;border-radius:12px;border:1px solid var(--border-soft);box-shadow:var(--neu-inset);">
                            <div style="width:38px;height:38px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1px solid var(--border);">
                                <x-icon name="mail" size="18" />
                            </div>
                            <div>
                                <div style="font-size:11.5px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;">Email Pengurus</div>
                                <a href="mailto:{{ $himbigEmail }}" style="font-size:13.5px;color:var(--primary);font-weight:700;">{{ $himbigEmail }}</a>
                            </div>
                        </div>
                        @endif

                        @if($himbigWa)
                        <div style="display:flex;align-items:flex-start;gap:12px;background:#f8fafc;padding:16px;border-radius:12px;border:1px solid var(--border-soft);box-shadow:var(--neu-inset);">
                            <div style="width:38px;height:38px;border-radius:10px;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1px solid var(--border);">
                                <x-icon name="phone" size="18" />
                            </div>
                            <div>
                                <div style="font-size:11.5px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;">WhatsApp Pengurus</div>
                                <div style="font-size:13.5px;color:var(--text);font-weight:700;">+{{ $himbigWa }}</div>
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- Social Media & Action Buttons --}}
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;padding-top:16px;border-top:1px solid var(--border-soft);">
                        @if($himbigIg || $himbigTiktok || $himbigYoutube)
                        <div style="display:flex;align-items:center;gap:12px;">
                            <span style="font-size:12.5px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;">Media Sosial:</span>
                            @if($himbigIg)
                            <a href="{{ $himbigIg }}" target="_blank" rel="noopener noreferrer"
                               style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#f58529,#dd2a7b,#8134af);color:#fff;display:inline-flex;align-items:center;justify-content:center;box-shadow:var(--neu-btn);transition:transform 0.2s;"
                               title="Instagram HIMBIG">
                                <x-icon name="instagram" size="18" />
                            </a>
                            @endif
                            @if($himbigTiktok)
                            <a href="{{ $himbigTiktok }}" target="_blank" rel="noopener noreferrer"
                               style="width:38px;height:38px;border-radius:10px;background:#010101;color:#fff;display:inline-flex;align-items:center;justify-content:center;box-shadow:var(--neu-btn);transition:transform 0.2s;"
                               title="TikTok HIMBIG">
                                <x-icon name="video" size="18" />
                            </a>
                            @endif
                            @if($himbigYoutube)
                            <a href="{{ $himbigYoutube }}" target="_blank" rel="noopener noreferrer"
                               style="width:38px;height:38px;border-radius:10px;background:#ff0000;color:#fff;display:inline-flex;align-items:center;justify-content:center;box-shadow:var(--neu-btn);transition:transform 0.2s;"
                               title="YouTube HIMBIG">
                                <x-icon name="play" size="18" />
                            </a>
                            @endif
                        </div>
                        @endif

                        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-left:auto;">
                            @if($himbigWa)
                                @php
                                    $waClean = preg_replace('/[^0-9]/', '', $himbigWa);
                                    $waLink = 'https://wa.me/' . $waClean . ($himbigWaMsg ? '?text=' . urlencode($himbigWaMsg) : '');
                                @endphp
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                                    <x-icon name="message-circle" size="15" />
                                    <span>{{ $himbigBtnLabel ?: 'Hubungi HIMBIG' }}</span>
                                </a>
                            @endif

                            @if($himbigEmail)
                                <a href="mailto:{{ $himbigEmail }}" class="btn btn-secondary">
                                    <x-icon name="mail" size="15" />
                                    <span>Kirim Email</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            @endif

        </div>
    </div>
</div>

{{-- MODAL LIGHTBOX UNTUK ALBUM FOTO --}}
<div id="publicAlbumModal" class="public-album-modal" style="display:none;">
    <div class="public-album-modal-box">
        <div class="public-album-modal-header">
            <div>
                <h3 id="publicModalTitle" style="font-size:18px;font-weight:800;color:var(--navy);margin:0;"></h3>
                <div id="publicModalMeta" style="font-size:12.5px;color:var(--text-muted);margin-top:2px;"></div>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <a id="publicModalFullLink" href="#" class="btn btn-sm btn-primary" style="display:inline-flex;align-items:center;gap:5px;">
                    <x-icon name="eye" size="13" />
                    <span>Halaman Penuh</span>
                </a>
                <button type="button" class="public-album-modal-close" onclick="closePublicAlbumModal()">&times;</button>
            </div>
        </div>

        <div class="public-album-modal-body">
            <p id="publicModalDesc" style="font-size:13.5px;color:#475569;line-height:1.6;margin-bottom:18px;display:none;"></p>
            <div id="publicModalGrid" class="public-album-gallery-grid"></div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @media (max-width: 768px) {
        .himbig-two-col {
            grid-template-columns: 1fr !important;
        }
    }

    .himbig-album-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--neu-shadow) !important;
    }
    .himbig-album-card:hover .album-cover-img {
        transform: scale(1.04);
    }

    /* Public Album Modal Lightbox */
    .public-album-modal {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(6px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .public-album-modal-box {
        background: #ffffff;
        border-radius: 16px;
        width: 100%;
        max-width: 880px;
        max-height: 85vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
        animation: albumModalPop 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes albumModalPop {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .public-album-modal-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-soft);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
    }
    .public-album-modal-close {
        background: none;
        border: none;
        font-size: 26px;
        line-height: 1;
        color: var(--text-muted);
        cursor: pointer;
        transition: color 0.15s;
    }
    .public-album-modal-close:hover { color: #dc2626; }
    .public-album-modal-body {
        padding: 24px;
        overflow-y: auto;
    }
    .public-album-gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
    }
    .public-album-item {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        background: #0f172a;
        height: 170px;
        box-shadow: var(--neu-shadow-sm);
        cursor: pointer;
    }
    .public-album-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }
    .public-album-item:hover img {
        transform: scale(1.06);
    }
</style>
@endpush

@push('scripts')
<script>
    function openPublicAlbumModal(albumId) {
        const dataEl = document.getElementById('album-data-' + albumId);
        if (!dataEl) return;

        const title = dataEl.getAttribute('data-title');
        const date = dataEl.getAttribute('data-date');
        const desc = dataEl.getAttribute('data-desc');
        const url = dataEl.getAttribute('data-url');
        const photos = JSON.parse(dataEl.getAttribute('data-photos') || '[]');

        document.getElementById('publicModalTitle').innerText = title;
        document.getElementById('publicModalMeta').innerText = (date ? 'Kegiatan: ' + date + ' • ' : '') + photos.length + ' Foto Dokumentasi';
        document.getElementById('publicModalFullLink').href = url;

        const descEl = document.getElementById('publicModalDesc');
        if (desc) {
            descEl.innerText = desc;
            descEl.style.display = 'block';
        } else {
            descEl.style.display = 'none';
        }

        const grid = document.getElementById('publicModalGrid');
        grid.innerHTML = '';

        if (photos.length > 0) {
            photos.forEach(function(src) {
                const item = document.createElement('div');
                item.className = 'public-album-item';
                item.innerHTML = '<a href="' + src + '" target="_blank"><img src="' + src + '" alt="Foto Dokumentasi" loading="lazy"></a>';
                grid.appendChild(item);
            });
        } else {
            grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:32px 16px;color:var(--text-muted);font-size:13.5px;">Belum ada foto dalam album ini.</div>';
        }

        document.getElementById('publicAlbumModal').style.display = 'flex';
    }

    function closePublicAlbumModal() {
        document.getElementById('publicAlbumModal').style.display = 'none';
    }

    document.getElementById('publicAlbumModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closePublicAlbumModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePublicAlbumModal();
        }
    });
</script>
@endpush
@endsection
