<!-- ========================= [ Appointment Section Start ] ========================= -->
<div class="make-appoint bg-container pt-0 pb-0" id="masuk-bilik">
    <div class="w-apoint">
        <div class="main-div-appoint">
            <a href="https://www.youtube.com/watch?v=k6veDQ6nWUQ" class="appoint-video popup-youtube">
                <img src="{{ asset('landing/images/appointment/play.png') }}" alt="play">
            </a>
        </div>
    </div>
</div>
<div class="container">
    <div class="appoint-ment-data zoom_in">
        <div class="appoit-detail">
            <div class="box-data-design mb-2">
                <div class="dot-data"></div>
                <p class="title-font">Akses Pemungutan Suara</p>
            </div>
            <h2 class="title-about mt-0">
                Bilik Suara: <span>Masukkan Room Key</span>
            </h2>
            <p class="title-desc">
                Silakan masukkan <strong>Room Key (Token Akses)</strong> resmi Anda untuk membuka bilik suara digital.
                Sistem tidak memerlukan registrasi akun sehingga identitas Anda tetap anonim dan rahasia.
            </p>

            {{-- Flash Alert Messages menggunakan warna template --}}
            @if(session('error'))
                <div class="p-3 mb-4 text-start" style="background-color: #fee2e2; border-left: 4px solid #ef4444; border-radius: 12px; color: #991b1b;">
                    <i class="ri-error-warning-fill me-2 fs-5"></i>
                    <strong>Gagal:</strong> {{ session('error') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="p-3 mb-4 text-start" style="background-color: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 12px; color: #92400e;">
                    <i class="ri-alert-fill me-2 fs-5"></i>
                    <strong>Pemberitahuan:</strong> {{ session('warning') }}
                </div>
            @endif

            @if(session('success'))
                <div class="p-3 mb-4 text-start" style="background-color: #E7F0E9; border-left: 4px solid #9FD456; border-radius: 12px; color: #10271D;">
                    <i class="ri-checkbox-circle-fill me-2 fs-5"></i>
                    <strong>Berhasil:</strong> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('vote.enter') }}" method="POST">
                @csrf
                <div class="main-appointment row align-items-center">
                    <div class="col-lg-8 col-md-12 input-appoint">
                        <div class="data-max">
                            <input type="text" name="room_key" id="room_key" placeholder="Contoh Token: VOTE-DEMO-01" required value="{{ old('room_key') }}" style="text-transform: uppercase;">
                            <div class="property-detail">
                                <img src="{{ asset('landing/images/appointment/user.svg') }}" alt="user">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 butn-submit my-auto">
                        <button type="submit" class="button mt-0 w-100 justify-content-center" style="border: none;">
                            <span class="btn-text">Masuk Bilik Suara</span>
                            <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="image">
                        </button>
                    </div>
                </div>
            </form>

            {{-- Kotak Bantuan Token Demo untuk Pengujian dengan Style Template --}}
            @if(isset($demoTokens) && $demoTokens->isNotEmpty())
                <div class="mt-4 p-3 text-start" style="background-color: #F7FAF7; border: 1px solid #E7F0E9; border-radius: 15px;">
                    <p class="mb-2 fw-bold" style="color: #10271D; font-size: 14px;">
                        <i class="ri-information-line me-1" style="color: #9FD456;"></i> Token Demo untuk Pengujian:
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($demoTokens as $tok)
                            <button type="button" class="btn btn-sm" style="background-color: #FFF; border: 1px solid #E7F0E9; border-radius: 20px; color: {{ $tok->status === 'UNUSED' ? '#10271D' : '#888888' }}; font-weight: 600; padding: 6px 14px;" onclick="document.getElementById('room_key').value='{{ $tok->key }}'">
                                @if($tok->status === 'UNUSED')
                                    <i class="ri-key-2-line" style="color: #9FD456;"></i> {{ $tok->key }} (Aktif)
                                @else
                                    <i class="ri-lock-line text-danger"></i> {{ $tok->key }} (Sudah Dipakai)
                                @endif
                            </button>
                        @endforeach
                    </div>
                    <small class="text-muted d-block mt-2" style="font-size: 12px;">*Klik token di atas untuk mengisi form otomatis.</small>
                </div>
            @endif
        </div>
    </div>
</div>
<!-- ========================= [ Appointment Section Exit ] ========================= -->
