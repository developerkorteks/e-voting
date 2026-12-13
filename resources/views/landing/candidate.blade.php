@extends('landing.layouts.app')

@section('title', 'Profil Paslon ' . $candidate['candidate_number'] . ' - ' . $candidate['chairman'] . ' & ' . $candidate['vice_chairman'])

@section('content')
    <!-- ========================= [ Hero Banner Profil Kandidat ] ========================= -->
    <div class="bg-container hero-data-bottom">
        <div class="services-home-hero team-data-bg">
            <div class="title-of-hero">
                <p>Profil & Visi Misi Kandidat</p>
                <span><a href="{{ route('home') }}">Beranda</a> - <a href="{{ route('vote.room') }}">Bilik Suara</a> - Paslon {{ $candidate['candidate_number'] }}</span>
            </div>
        </div>
    </div>

    <!-- ========================= [ Detail Paslon Content (Sesuai single-team.html) ] ========================= -->
    <div class="blog-sec">
        <div class="about-data data-term-team pt-5 pb-5">
            <div class="container">
            <div class="row team-detail-scoot align-items-start">
                {{-- Kolom Kiri: Foto Paslon --}}
                <div class="col-xl-5 col-lg-5 col-md-12 mb-4 mb-lg-0">
                    <div class="detail-image-team" style="border-radius: 20px; overflow: hidden; border: 2px solid #E7F0E9;">
                        <img src="{{ asset($candidate['photo']) }}" alt="{{ $candidate['chairman'] }}" style="width: 100%; display: block;">
                    </div>
                </div>

                {{-- Kolom Kanan: Detail Informasi --}}
                <div class="col-xl-7 col-lg-7 col-md-12">
                    <div class="desc-team">
                        <div class="name-of-all fade_down mb-3">
                            <div class="name-of-expert-detail">
                                <p style="font-size: 32px; line-height: 1.2;">{{ $candidate['chairman'] }}</p>
                                <span>& {{ $candidate['vice_chairman'] }}</span>
                            </div>
                        </div>

                        <p class="team-about fade_down fst-italic mb-4" style="color: #666; font-size: 16px;">
                            "{{ $candidate['tagline'] }}"
                        </p>

                        {{-- Info Card bawaan single-team.html --}}
                        <div class="info-card zoom_in mb-4">
                            <div class="row g-0">
                                <div class="col-md-6 data-four border-data d-flex align-items-center">
                                    <div class="design-boder-width">
                                        <img src="{{ asset('landing/images/team/experience.svg') }}" alt="image">
                                    </div>
                                    <div class="design-name-of-team">
                                        <p>Nomor Urut</p>
                                        <span class="doctef">Kandidat {{ $candidate['candidate_number'] }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 data-four border-data-sec d-flex align-items-center">
                                    <div class="design-boder-width">
                                        <img src="{{ asset('landing/images/team/mail.svg') }}" alt="image">
                                    </div>
                                    <div class="design-name-of-team">
                                        <p>Fakultas</p>
                                        <span class="doctef">{{ $candidate['faculty'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Bagian Visi --}}
                        <div class="mb-4">
                            <div class="box-data-design mb-2">
                                <div class="dot-data"></div>
                                <p class="title-font">Visi Calon</p>
                            </div>
                            <p class="tile-data-about" style="line-height: 28px; color: #555;">
                                {{ $candidate['vision'] }}
                            </p>
                        </div>

                        {{-- Bagian Misi menggunakan arrow bawaan template --}}
                        <div class="mb-5">
                            <div class="box-data-design mb-3">
                                <div class="dot-data"></div>
                                <p class="title-font">Misi & Program Kerja</p>
                            </div>
                            <ul class="service-ul">
                                @foreach(array_filter(explode("\n", $candidate->missions ?? '')) as $mission)
                                    <li class="services-li zoom_in mb-2 d-flex align-items-start">
                                        <img src="{{ asset('landing/images/services/arrow.svg') }}" alt="arrow" style="margin-top: 6px; margin-right: 12px; width: 14px;">
                                        <p style="color: #333; font-size: 15px; line-height: 24px; margin-bottom: 0;">{{ $mission }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- Tombol Aksi Template --}}
                        <div class="d-flex flex-wrap gap-3 align-items-center pt-3" style="border-top: 1px solid #E7F0E9;">
                            @if($activeKey)
                                <button type="button" class="button mt-0" style="border: none;" data-bs-toggle="modal" data-bs-target="#confirmModal{{ $candidate['id'] }}">
                                    <span class="btn-text">Coblos Paslon {{ $candidate['candidate_number'] }}</span>
                                    <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="arrow">
                                </button>
                                <a href="{{ route('vote.room') }}" class="services-btn align-self-center">
                                    <p>Kembali ke Surat Suara</p>
                                    <img src="{{ asset('landing/images/services/trac.png') }}" alt="arrow">
                                </a>
                            @else
                                <a href="{{ route('home') }}#masuk-bilik" class="button mt-0">
                                    <span class="btn-text">Masukkan Token untuk Memilih</span>
                                    <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="arrow">
                                </a>
                                <a href="{{ route('home') }}" class="services-btn align-self-center">
                                    <p>Kembali ke Beranda</p>
                                    <img src="{{ asset('landing/images/services/trac.png') }}" alt="arrow">
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    {{-- Modal Konfirmasi Coblos Sesuai Template --}}
    @if($activeKey)
        @push('modals')
        <div class="modal fade" id="confirmModal{{ $candidate['id'] }}" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none; box-shadow: 0 20px 40px rgba(16, 39, 29, 0.25);">
                    <div class="modal-header p-4" style="background-color: #10271D; border-bottom: 2px solid #9FD456;">
                        <h5 class="modal-title fw-bold" id="confirmModalLabel" style="color: #FFF;">
                            <i class="ri-questionnaire-line me-2" style="color: #9FD456;"></i> Konfirmasi Pilihan Anda
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <span style="background-color: #9FD456; color: #10271D; font-weight: 700; font-size: 13px; padding: 3px 12px; border-radius: 20px; display: inline-block; margin-bottom: 10px;">
                            PASLON NO. URUT {{ $candidate['candidate_number'] }}
                        </span>
                        <h4 class="fw-bold mb-1" style="color: #10271D;">{{ $candidate['chairman'] }} & {{ $candidate['vice_chairman'] }}</h4>
                        <p style="color: #888888; font-size: 14px;" class="mb-3">{{ $candidate['faculty'] }}</p>

                        <div class="p-3 text-start mb-0" style="background-color: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 10px; font-size: 13px; color: #92400e;">
                            <i class="ri-alert-line me-1 fw-bold"></i> <strong>Perhatian:</strong>
                            Setelah konfirmasi, suara Anda dicatat permanen dan Room Key <strong>({{ $activeKey }})</strong> otomatis hangus (berstatus USED). Pilihan tidak dapat diubah kembali.
                        </div>
                    </div>
                    <div class="modal-footer p-3 justify-content-between" style="background-color: #F7FAF7; border-top: 1px solid #E7F0E9;">
                        <button type="button" class="btn btn-sm" data-bs-dismiss="modal" style="background: #FFF; border: 1px solid #E7F0E9; color: #10271D; font-weight: 600; padding: 10px 20px; border-radius: 20px;">
                            Batal
                        </button>
                        <form action="{{ route('vote.cast') }}" method="POST">
                            @csrf
                            <input type="hidden" name="candidate_id" value="{{ $candidate['id'] }}">
                            <button type="submit" class="button mt-0" style="border: none; padding: 10px 24px;">
                                <span class="btn-text" style="font-size: 14px;">Ya, Coblos Sekarang</span>
                                <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="arrow">
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endpush
    @endif
@endsection
