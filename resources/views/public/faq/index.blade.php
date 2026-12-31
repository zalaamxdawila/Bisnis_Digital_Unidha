@extends('public.layouts.app')

@section('title', 'Tanya Jawab (FAQ) — ' . ($siteSettings['site_name'] ?? 'S1 Bisnis Digital UNIDHA'))
@section('meta_description', 'Pertanyaan umum dan informasi seputar perkuliahan, beasiswa, dan PMB S1 Bisnis Digital UNIDHA.')

@section('content')
<div class="page-banner">
    <div class="container">
        <div class="public-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <span>Tanya Jawab (FAQ)</span>
        </div>
        <div class="page-banner-tag">
            <x-icon name="alert-circle" size="13" />
            <span>Pusat Bantuan & Tanya Jawab</span>
        </div>
        <h1 class="page-banner-title">Frequently Asked Questions (FAQ)</h1>
        <p class="page-banner-desc">
            Temukan jawaban komprehensif atas pertanyaan yang paling sering diajukan calon mahasiswa dan orang tua.
        </p>
    </div>
</div>

<div class="section">
    <div class="container">
        <div class="faq-wrap" style="max-width:850px;margin:0 auto;display:flex;flex-direction:column;gap:16px;">
            @if(isset($faq) && $faq->count() > 0)
                @foreach($faq as $fq)
                    <div class="faq-item" style="background:#ffffff;border:1px solid var(--border-soft);border-radius:14px;box-shadow:var(--neu-flat);overflow:hidden;">
                        <div class="faq-question" onclick="toggleFaq(this)" style="padding:18px 24px;display:flex;align-items:center;justify-content:space-between;gap:16px;cursor:pointer;font-weight:700;color:var(--navy);font-size:15px;">
                            <span>{{ $fq->pertanyaan }}</span>
                            <x-icon name="chevron-down" size="16" />
                        </div>
                        <div class="faq-answer" style="padding:0 24px 20px;font-size:14px;color:var(--text-muted);line-height:1.75;border-top:1px solid #f1f5f9;margin-top:4px;padding-top:14px;">
                            {!! nl2br(e($fq->jawaban)) !!}
                        </div>
                    </div>
                @endforeach
            @else
                <div class="neu-card" style="text-align:center;padding:48px 24px;">
                    <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Belum Ada FAQ Diterbitkan</h3>
                    <p style="color:var(--text-muted);font-size:14px;">Silakan ajukan pertanyaan Anda langsung melalui formulir kontak.</p>
                </div>
            @endif

            <div class="neu-card" style="text-align:center;margin-top:36px;padding:32px;background:var(--primary-light);border-top:3px solid var(--primary);">
                <h3 style="font-size:18px;font-weight:800;color:var(--navy);margin-bottom:8px;">Masih Memiliki Pertanyaan Lain?</h3>
                <p style="font-size:14px;color:var(--text-muted);max-width:520px;margin:0 auto 20px;">
                    Tim sekretariat dan konselor PMB S1 Bisnis Digital UNIDHA siap membantu menjawab pertanyaan Anda melalui WhatsApp atau formulir pesan.
                </p>
                <a href="{{ route('contact.index') }}" class="btn btn-primary">
                    <x-icon name="mail" size="15" />
                    <span>Hubungi Kami Sekarang</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleFaq(el) {
        const item = el.closest('.faq-item');
        const ans = item.querySelector('.faq-answer');
        if (ans.style.display === 'none') {
            ans.style.display = 'block';
        } else {
            ans.style.display = 'none';
        }
    }
</script>
@endpush
