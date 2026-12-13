@extends('landing.layouts.app')

@section('title', 'Tanda Terima Suara Sah (Receipt) - ' . ($room['title'] ?? 'E-Voting'))

@section('content')
    <!-- ========================= [ Hero Banner Bukti Suara ] ========================= -->
    <div class="bg-container hero-data-bottom">
        <div class="services-home-hero team-data-bg">
            <div class="title-of-hero">
                <p>Tanda Terima Suara Sah</p>
                <span><a href="{{ route('home') }}">Beranda</a> - Bukti Suara</span>
            </div>
        </div>
    </div>

    <!-- ========================= [ Konten Bukti Suara (Sesuai single-projects.html) ] ========================= -->
    <div class="blog-sec">
        <div class="about-data pt-5 pb-5">
            <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-9 col-md-11">
                    <div class="all-services-box zoom_in shadow-sm">
                        <div class="d-flex align-items-center justify-content-between w-100 flex-wrap gap-2">
                            <div class="box-data-design mb-0">
                                <div class="dot-data"></div>
                                <p class="title-font">Bukti Pemilihan</p>
                            </div>
                            <span style="background-color: #9FD456; color: #10271D; font-weight: 700; font-size: 13px; padding: 5px 16px; border-radius: 20px;">
                                <i class="ri-checkbox-circle-fill me-1"></i> Sah & Terverifikasi
                            </span>
                        </div>
                        
                        <p class="serives-title-detail-box mb-1">Tanda Terima Suara (Vote Receipt)</p>
                        <p class="tile-data-about mt-0" style="color: #666; font-size: 15px;">
                            Suara Anda telah resmi dicatat ke dalam kotak suara digital secara anonim, terenkripsi, dan tidak dapat diubah kembali.
                        </p>

                        <ul class="all-box-about w-100">
                            <li class="lock-about">
                                <span>Kode Resi (Digital Hash Audit)</span>
                                <p class="font-monospace fw-bold" style="color: #10271D; font-size: 20px; letter-spacing: 1px;">
                                    {{ $receipt['receipt_hash'] }}
                                </p>
                            </li>
                            <li class="lock-about">
                                <span>Event Pemilihan</span>
                                <p>{{ $room['title'] }}</p>
                            </li>
                            <li class="lock-about">
                                <span>Room Key Digunakan</span>
                                <p class="font-monospace">
                                    {{ $receipt['token_key'] }}
                                    <span style="font-size: 12px; color: #dc2626; font-weight: 600; margin-left: 6px;">(STATUS: HANGUS / USED)</span>
                                </p>
                            </li>
                            <li class="lock-about">
                                <span>Paslon Pilihan Anda</span>
                                <p style="font-weight: 700; color: #10271D;">
                                    No. {{ $receipt['candidate_number'] }} - {{ $receipt['chairman'] }} & {{ $receipt['vice_chairman'] }}
                                </p>
                            </li>
                            <li class="lock-about">
                                <span>Waktu Rekam Suara</span>
                                <p>{{ $receipt['timestamp'] }}</p>
                            </li>
                        </ul>

                        <div class="d-flex flex-wrap gap-3 w-100 justify-content-center align-items-center mt-3 pt-3" style="border-top: 1px solid #D5E5D8;">
                            <button type="button" class="button mt-0" onclick="window.print()" style="border: none;">
                                <span class="btn-text">Cetak Bukti Suara</span>
                                <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="print">
                            </button>
                            <a href="{{ route('home') }}" class="services-btn align-self-center">
                                <p>Kembali ke Beranda</p>
                                <img src="{{ asset('landing/images/services/trac.png') }}" alt="arrow">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
