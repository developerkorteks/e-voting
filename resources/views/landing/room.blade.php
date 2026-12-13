@extends('landing.layouts.app')

@section('title', 'Bilik Suara - ' . ($room['title'] ?? 'E-Voting'))

@section('content')
    <!-- ========================= [ Hero Banner Bilik Suara ] ========================= -->
    <div class="bg-container hero-data-bottom">
        <div class="services-home-hero team-data-bg">
            <div class="title-of-hero">
                <p>Bilik Suara Digital</p>
                <span><a href="{{ route('home') }}">Beranda</a> - Bilik Suara</span>
            </div>
        </div>
    </div>

    <!-- ========================= [ Konten Bilik Suara ] ========================= -->
    <div class="blog-sec">
        <div class="about-data pt-5 pb-5">
            <div class="container">
            {{-- Alert Informasi Sesi Pemilih Menggunakan Style Template --}}
            <div class="appoit-detail mb-5 text-start" style="padding: 30px; box-shadow: 0px 5px 20px rgba(16, 39, 29, 0.08);">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="box-data-design mb-2">
                            <div class="dot-data"></div>
                            <p class="title-font">Hak Suara Terverifikasi</p>
                        </div>
                        <h3 class="fw-bold mb-1" style="color: #10271D;">{{ $room['title'] }}</h3>
                        <p class="mb-0" style="color: #888888; font-size: 14px;">
                            Token Akses: <strong class="font-monospace" style="color: #10271D; font-size: 15px;">{{ $activeKey }}</strong> | Sifat: <strong>Rahasia & Anonim</strong>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <span style="color: #888888; font-size: 13px; display: block;">Batas Waktu Pemilihan:</span>
                        <strong style="color: #10271D;">{{ $room['end_date'] }}</strong>
                    </div>
                </div>
            </div>

            {{-- Pesan Flash Message jika ada --}}
            @if(session('success'))
                <div class="p-3 mb-4 text-start" style="background-color: #E7F0E9; border-left: 4px solid #9FD456; border-radius: 12px; color: #10271D;">
                    <i class="ri-checkbox-circle-fill me-2 fs-5"></i>
                    <strong>Berhasil:</strong> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-3 mb-4 text-start" style="background-color: #fee2e2; border-left: 4px solid #ef4444; border-radius: 12px; color: #991b1b;">
                    <i class="ri-error-warning-fill me-2 fs-5"></i>
                    <strong>Gagal:</strong> {{ session('error') }}
                </div>
            @endif

            <div class="success-detail fade_down text-center mb-5">
                <div class="box-data-design mx-auto">
                    <div class="dot-data"></div>
                    <p class="title-font">Surat Suara Digital</p>
                </div>
                <h2 class="title-about">
                    Tentukan Pilihan <span>Pemimpin Anda</span>
                </h2>
                <p class="tile-data-about mx-auto" style="max-width: 650px;">
                    Silakan tentukan pilihan Anda secara langsung, bebas, dan rahasia. Klik <strong>"Coblos Paslon"</strong> untuk memberikan suara Anda.
                </p>
            </div>

            {{-- Daftar Paslon Kartu Suara Bergaya Template Asli --}}
            <div class="row justify-content-center g-4">
                @foreach($candidates as $c)
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                        <div class="team-card zoom_in">
                            <div class="team-image">
                                <img src="{{ asset($c['photo']) }}" alt="{{ $c['chairman'] }}">
                            </div>
                            <div class="team-content">
                                <div class="d-flex justify-content-between align-items-center w-100 mb-2">
                                    <span style="background-color: #9FD456; color: #10271D; font-weight: 700; font-size: 14px; padding: 4px 14px; border-radius: 20px;">
                                        NO. URUT {{ $c['candidate_number'] }}
                                    </span>
                                    <span style="font-size: 14px; color: #888888; font-weight: 500;">
                                        <i class="ri-building-line me-1" style="color: #9FD456;"></i>{{ $c['faculty'] }}
                                    </span>
                                </div>

                                <h3 class="name mb-1">
                                    {{ $c['chairman'] }} & {{ $c['vice_chairman'] }}
                                </h3>
                                <p class="mt-1 mb-3" style="font-size: 14px; color: #888888; line-height: 22px;">
                                    "{{ $c['tagline'] }}"
                                </p>

                                <div class="d-flex w-100 gap-2 align-items-center pt-3" style="border-top: 1px solid #E7F0E9;">
                                    <a href="{{ route('vote.candidate', $c['id']) }}" class="services-btn" style="flex: 1;">
                                        <p>Visi & Misi</p>
                                        <img src="{{ asset('landing/images/services/trac.png') }}" alt="trac">
                                    </a>

                                    <button type="button" class="button mt-0" style="border: none; padding: 12px 24px;" data-bs-toggle="modal" data-bs-target="#confirmModal{{ $c['id'] }}">
                                        <span class="btn-text" style="font-size: 15px;">Coblos Paslon {{ $c['candidate_number'] }}</span>
                                        <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="arrow">
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

    {{-- Modal Konfirmasi Coblos Menggunakan Style Template Asli --}}
    @push('modals')
    @foreach($candidates as $c)
        <div class="modal fade" id="confirmModal{{ $c['id'] }}" tabindex="-1" aria-labelledby="confirmModalLabel{{ $c['id'] }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none; box-shadow: 0 20px 40px rgba(16, 39, 29, 0.25);">
                    <div class="modal-header p-4" style="background-color: #10271D; border-bottom: 2px solid #9FD456;">
                        <h5 class="modal-title fw-bold" id="confirmModalLabel{{ $c['id'] }}" style="color: #FFF;">
                            <i class="ri-questionnaire-line me-2" style="color: #9FD456;"></i> Konfirmasi Pilihan Anda
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <div class="avatar-holder mb-3 mx-auto" style="width: 100px; height: 100px; border-radius: 50%; overflow: hidden; border: 3px solid #9FD456;">
                            <img src="{{ asset($c['photo']) }}" alt="{{ $c['chairman'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <span style="background-color: #9FD456; color: #10271D; font-weight: 700; font-size: 13px; padding: 3px 12px; border-radius: 20px; display: inline-block; margin-bottom: 10px;">
                            PASLON NO. URUT {{ $c['candidate_number'] }}
                        </span>
                        <h4 class="fw-bold mb-1" style="color: #10271D;">{{ $c['chairman'] }} & {{ $c['vice_chairman'] }}</h4>
                        <p style="color: #888888; font-size: 14px;" class="mb-3">{{ $c['faculty'] }}</p>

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
                            <input type="hidden" name="candidate_id" value="{{ $c['id'] }}">
                            <button type="submit" class="button mt-0" style="border: none; padding: 10px 24px;">
                                <span class="btn-text" style="font-size: 14px;">Ya, Coblos Sekarang</span>
                                <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="arrow">
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    @endpush
@endsection
