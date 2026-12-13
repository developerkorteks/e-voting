<!-- ========================= [ Kandidat Section Start ] ========================= -->
<div class="about-data" id="kandidat">
    <div class="data-team-biggest">
        <div class="container">
            <div class="success-detail fade_down text-center mb-4">
                <div class="box-data-design mx-auto">
                    <div class="dot-data"></div>
                    <p class="title-font">Daftar Kandidat</p>
                </div>
                <h2 class="title-about">
                    Pasangan Calon <span>Ketua & Wakil Ketua BEM</span>
                </h2>
                <p class="tile-data-about mx-auto" style="max-width: 650px;">
                    Pelajari visi, misi, dan gagasan dari setiap kandidat sebelum menentukan pilihan terbaik Anda di bilik suara.
                </p>
            </div>
            <div class="row justify-content-center g-4">
                @foreach($candidates as $candidate)
                    <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                        <div class="team-card zoom_in">
                            <div class="team-image">
                                <img src="{{ asset($candidate['photo']) }}" alt="{{ $candidate['chairman'] }}">
                            </div>
                            <div class="team-content">
                                <div class="d-flex justify-content-between align-items-center w-100 mb-2">
                                    <span style="background-color: #9FD456; color: #10271D; font-weight: 700; font-size: 13px; padding: 4px 14px; border-radius: 20px;">
                                        NO. URUT {{ $candidate['candidate_number'] }}
                                    </span>
                                    <span style="font-size: 14px; color: #888888; font-weight: 500;">
                                        <i class="ri-building-line me-1" style="color: #9FD456;"></i>{{ $candidate['faculty'] }}
                                    </span>
                                </div>
                                <a href="{{ route('vote.candidate', $candidate['id']) }}" class="name">
                                    {{ $candidate['chairman'] }} & {{ $candidate['vice_chairman'] }}
                                </a>
                                <p class="mt-2 mb-3" style="font-size: 14px; color: #888888; line-height: 22px;">
                                    "{{ $candidate['tagline'] }}"
                                </p>
                                <div class="d-flex w-100 gap-2 align-items-center pt-2" style="border-top: 1px solid #E7F0E9;">
                                    <a href="{{ route('vote.candidate', $candidate['id']) }}" class="services-btn" style="flex: 1;">
                                        <p>Visi & Misi</p>
                                        <img src="{{ asset('landing/images/services/trac.png') }}" alt="trac">
                                    </a>
                                    <a href="#masuk-bilik" class="button mt-0" style="padding: 10px 22px;">
                                        <span class="btn-text" style="font-size: 15px;">Coblos</span>
                                        <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="arrow">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<!-- ========================= [ Kandidat Section Exit ] ========================= -->
