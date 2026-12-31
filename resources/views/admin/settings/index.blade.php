@extends('admin.layouts.app')
@section('title', 'Pengaturan Website')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <span class="sep">›</span>
    <span>Pengaturan</span>
</div>

{{-- Tabs --}}
<div style="display:flex;gap:8px;margin-bottom:22px;flex-wrap:wrap;">
    @foreach($groups as $key => $label)
        <a href="{{ route('admin.settings.index', ['group' => $key]) }}"
           class="btn btn-sm {{ $group === $key ? 'btn-primary' : '' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="card">
    <div class="card-header">
        <h3>
            <x-icon name="settings" size="18" style="color:var(--primary);" />
            <span>{{ $groups[$group] ?? 'Pengaturan' }}</span>
        </h3>
    </div>
    <div class="card-body">
        @if($settings->count() > 0)
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @foreach($settings as $setting)
            <div class="form-group">
                <label>{{ $setting->label ?? $setting->key }}</label>
                @if($setting->description)
                    <div class="form-hint" style="margin-bottom:6px;">{{ $setting->description }}</div>
                @endif

                @switch($setting->type)
                    @case('textarea')
                        <textarea name="settings[{{ $setting->key }}]" class="form-control" rows="3">{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
                        @break

                    @case('color')
                        <div style="display:flex;align-items:center;gap:12px;">
                            <input type="color" name="settings[{{ $setting->key }}]" value="{{ old('settings.' . $setting->key, $setting->value ?? '#000000') }}" style="width:48px;height:40px;padding:3px;border:1.5px solid #d8e1ea;border-radius:8px;cursor:pointer;background:#fff;box-shadow:var(--neu-shadow-sm);">
                            <input type="text" value="{{ $setting->value ?? '#000000' }}" class="form-control" style="max-width:130px;" readonly>
                        </div>
                        @break

                    @case('select')
                        @php
                            $options = [];
                            if (str_contains($setting->key, 'font')) {
                                $options = [
                                    'Plus Jakarta Sans' => 'Plus Jakarta Sans (Modern & Tegas)',
                                    'Inter' => 'Inter (Standar UI & Sangat Bersih)',
                                    'Poppins' => 'Poppins (Geometris & Populer)',
                                    'Outfit' => 'Outfit (Elegan & Futuristik)',
                                    'Montserrat' => 'Montserrat (Formal & Akademik)',
                                    'Roboto' => 'Roboto (Klasik & Mudah Dibaca)'
                                ];
                            } elseif (str_contains($setting->key, 'active')) {
                                $options = [
                                    '1' => 'Aktif (Ditampilkan di Website)',
                                    '0' => 'Nonaktif (Disembunyikan)'
                                ];
                            } elseif ($setting->key === 'border_radius') {
                                $options = [
                                    '6px' => 'Minimal (6px)',
                                    '8px' => 'Kecil (8px)',
                                    '10px' => 'Standar Profesional (10px)',
                                    '12px' => 'Sedang (12px)',
                                    '14px' => 'Membulat (14px)',
                                    '18px' => 'Besar (18px)',
                                    '24px' => 'Sangat Bulat (24px)'
                                ];
                            }
                        @endphp
                        <select name="settings[{{ $setting->key }}]" class="form-control" style="max-width:340px;">
                            @foreach($options as $optVal => $optLabel)
                                <option value="{{ $optVal }}" {{ old('settings.' . $setting->key, $setting->value) == (string)$optVal ? 'selected' : '' }}>{{ $optLabel }}</option>
                            @endforeach
                        </select>
                        @break

                    @case('image')
                        @if($setting->value)
                            <div style="margin-bottom:10px;">
                                @php
                                    $imgSrc = \Illuminate\Support\Str::startsWith($setting->value, ['http://', 'https://']) ? $setting->value : asset('storage/' . $setting->value);
                                @endphp
                                <img src="{{ $imgSrc }}" alt="{{ $setting->label }}" style="max-width:240px;max-height:120px;object-fit:contain;border-radius:10px;border:1px solid var(--border);box-shadow:var(--neu-shadow-sm);background:#fff;padding:4px;">
                                <div style="font-size:11.5px;color:var(--muted);margin-top:4px;">Berkas aktif: {{ $setting->value }}</div>
                            </div>
                        @endif
                        <input type="file" name="settings_files[{{ $setting->key }}]" class="form-control" accept="image/*">
                        <div class="form-hint">Pilih berkas baru jika ingin mengganti gambar saat ini. Kosongkan jika tidak ingin mengubah. Format: PNG, JPG, WEBP.</div>
                        @break

                    @case('file')
                        @if($setting->value)
                            <div style="margin-bottom:10px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                                <a href="{{ asset('storage/' . $setting->value) }}" target="_blank" class="btn btn-sm">
                                    <x-icon name="eye" size="14" />
                                    <span>Lihat Berkas ({{ basename($setting->value) }})</span>
                                </a>
                            </div>
                        @endif
                        <input type="file" name="settings_files[{{ $setting->key }}]" class="form-control" accept=".pdf,application/pdf,image/*">
                        <div class="form-hint">Kosongkan jika tidak ingin mengubah berkas. Format: PDF atau gambar (maks 20MB).</div>
                        @break

                    @case('url')
                        <input type="url" name="settings[{{ $setting->key }}]" value="{{ old('settings.' . $setting->key, $setting->value) }}" class="form-control" placeholder="https://...">
                        @break

                    @case('number')
                        <input type="number" name="settings[{{ $setting->key }}]" value="{{ old('settings.' . $setting->key, $setting->value) }}" class="form-control">
                        @break

                    @case('boolean')
                    @case('toggle')
                        <select name="settings[{{ $setting->key }}]" class="form-control" style="max-width:260px;">
                            <option value="1" {{ old('settings.' . $setting->key, $setting->value) == '1' ? 'selected' : '' }}>Aktif (Tampilkan di Website)</option>
                            <option value="0" {{ old('settings.' . $setting->key, $setting->value) == '0' ? 'selected' : '' }}>Nonaktif (Sembunyikan)</option>
                        </select>
                        @break

                    @default
                        <input type="text" name="settings[{{ $setting->key }}]" value="{{ old('settings.' . $setting->key, $setting->value) }}" class="form-control">
                @endswitch
            </div>
            @endforeach

            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:26px;padding-top:18px;border-top:1px solid var(--border);flex-wrap:wrap;">
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="save" size="15" />
                        <span>Simpan Pengaturan</span>
                    </button>
                    <button type="reset" class="btn btn-secondary" onclick="setTimeout(() => document.getElementById('unsavedIndicator')?.classList.remove('visible'), 10)">
                        <x-icon name="refresh" size="14" />
                        <span>Batalkan Perubahan</span>
                    </button>
                </div>

                @if($group === 'theme')
                <button type="submit" formaction="{{ route('admin.settings.reset') }}" onclick="return confirm('Kembalikan seluruh warna tema ke setelan bawaan prodi?')" class="btn btn-danger btn-sm">
                    Kembalikan ke Warna Default
                </button>
                @endif
            </div>
        </form>
        @else
        <div class="empty-state">
            <div class="empty-icon">
                <x-icon name="settings" size="28" />
            </div>
            <h4>Belum ada pengaturan pada grup ini</h4>
            <p>Jalankan seeder untuk menambahkan pengaturan default.</p>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('input[type="color"]').forEach(picker => {
        const textInput = picker.nextElementSibling;
        picker.addEventListener('input', () => { textInput.value = picker.value; });
    });
</script>
@endpush
