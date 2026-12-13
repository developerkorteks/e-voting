<!-- ========================= [ hero Section Start ] ========================= -->
<div class="bg-container data-gap row m-0">
    <div class="col-lg-6 col-md-6 col-12 data-hero-sport">
        <div class="left-data overflow-hidden">
            <div class="text-design-font">
                <h1 class="text-font">E-Voting</h1>
            </div>
            <div class="data-left ">
                <div class="spect-data animation-data">
                    <i class="ri-government-line" style="font-size: 20px; color: #9FD456;"></i>
                    <p class="spect-text">{{ $room['organization'] ?? 'Komisi Pemilihan Umum Mahasiswa' }}</p>
                </div>
                <h1 class="hero-title animation-data">Suara Anda
                    Menentukan <span>Pemimpin Masa Depan</span>
                </h1>
                <p class="hero-desc animation-data">{{ $room['description'] ?? 'Sistem pemilihan digital terpercaya tanpa registrasi akun. Cukup gunakan Room Key (Token) resmi Anda untuk menyalurkan hak suara secara langsung, umum, bebas, dan rahasia.' }}</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#masuk-bilik" class="button">
                        <span class="btn-text">Gunakan Hak Suara</span>
                        <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="image">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-md-6 col-12 data-hero-sport-two">
        <div class="right-data">
            <img src="{{ asset('landing/images/evote/hero-banner.jpg') }}" alt="Kotak Suara Pemilihan Digital">
        </div>
    </div>
</div>
<!-- ========================= [ hero Section Exit ] ========================= -->