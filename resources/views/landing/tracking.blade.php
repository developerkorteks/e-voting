@extends('landing.layouts.app')

@section('title', 'Tracking Room & Pemilih - E-Voting')

@section('content')
    <div class="bg-container hero-data-bottom">
        <div class="services-home-hero team-data-bg">
            <div class="title-of-hero">
                <p>Tracking Order &amp; Pemilih</p>
                <span><a href="{{ route('home') }}">Beranda</a> - Tracking Room</span>
            </div>
        </div>
    </div>

    <div class="blog-sec">
        <div class="about-data pt-5 pb-5">
            <div class="container">
                <div class="row justify-content-center mb-4">
                    <div class="col-xl-8 col-lg-10">
                        <div class="appoit-detail text-start" style="padding: 30px; box-shadow: 0px 5px 20px rgba(16, 39, 29, 0.08);">
                            <h3 class="fw-bold mb-2" style="color: #10271D;">Masukkan Kode Tracking</h3>
                            <p class="text-muted mb-3">Pantau status pembayaran QRIS, daftar token pemilih, dan hasil suara room Anda tanpa login.</p>

                            <form action="{{ route('order.tracking') }}" method="GET" class="row g-2 align-items-center">
                                <div class="col-md-8">
                                    <input type="text" name="code" class="form-control form-control-lg" placeholder="Contoh: TRK-XXXXXX" value="{{ $code }}" style="text-transform: uppercase;" required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="button mt-0 w-100 justify-content-center" style="border: none;">
                                        <span class="btn-text">Lacak Room</span>
                                        <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="cari">
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($code !== '' && !$room)
                    <div class="p-4 text-center" style="background-color: #fee2e2; border-radius: 16px; color: #991b1b;">
                        Kode Tracking <strong>{{ $code }}</strong> tidak ditemukan. Pastikan kode yang Anda masukkan benar.
                    </div>
                @endif

                @if($room)
                    <div class="row g-4">
                        <div class="col-lg-5">
                            <div class="all-services-box shadow-sm">
                                <div class="d-flex align-items-center justify-content-between w-100 flex-wrap gap-2">
                                    <span class="fw-bold font-monospace" style="color: #10271D; font-size: 18px;">{{ $room->tracking_code }}</span>
                                    <span style="background-color: {{ $room->payment_status === 'PAID' ? '#9FD456' : '#fef3c7' }}; color: {{ $room->payment_status === 'PAID' ? '#10271D' : '#92400e' }}; font-weight: 700; font-size: 13px; padding: 5px 14px; border-radius: 20px;">
                                        {{ $room->payment_status }}
                                    </span>
                                </div>

                                <p class="serives-title-detail-box mb-1">{{ $room->title }}</p>
                                <p class="text-muted mb-3">{{ $room->organization }} &bull; Kode Room: <strong>{{ $room->room_code }}</strong></p>

                                <ul class="all-box-about w-100">
                                    <li class="lock-about">
                                        <span>Status Bilik Suara</span>
                                        <p class="fw-bold">{{ $room->status }}</p>
                                    </li>
                                    <li class="lock-about">
                                        <span>Jadwal &amp; Durasi</span>
                                        <p>{{ $room->start_date }} s/d {{ $room->end_date }} ({{ $room->duration_days }} hari)</p>
                                    </li>
                                    <li class="lock-about">
                                        <span>Total Tagihan QRIS</span>
                                        <p class="fw-bold" style="color: #10271D;">Rp {{ number_format($room->gateway_total_amount ?? $room->total_price, 0, ',', '.') }}</p>
                                    </li>
                                    <li class="lock-about">
                                        <span>Kuota &amp; Suara Masuk</span>
                                        <p>{{ number_format($usedCount) }} / {{ number_format($room->total_voters) }} pemilih</p>
                                    </li>
                                </ul>

                                @if($room->payment_status === 'PENDING')
                                    <div class="w-100 p-3 mt-3 text-center" style="background-color: #FFFFFF; border: 1px solid #D5E5D8; border-radius: 14px;">
                                        <p class="fw-bold mb-2" style="color: #10271D;">Scan QRIS untuk Mengaktifkan Room</p>
                                        <div id="qris-canvas" class="d-flex justify-content-center my-3"></div>
                                        <small class="text-muted d-block mb-3">Pastikan nominal transfer sesuai kode unik: <strong>Rp {{ number_format($room->gateway_total_amount ?? $room->total_price, 0, ',', '.') }}</strong></small>

                                        <div class="d-flex flex-column gap-2">
                                            <form action="{{ route('order.simulate') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="tracking_code" value="{{ $room->tracking_code }}">
                                                <button type="submit" class="button mt-0 w-100 justify-content-center" style="border: none;">
                                                    <span class="btn-text">Simulasikan Pembayaran (Sandbox)</span>
                                                    <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="bayar">
                                                </button>
                                            </form>
                                            <form action="{{ route('order.check') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="tracking_code" value="{{ $room->tracking_code }}">
                                                <button type="submit" class="services-btn w-100 justify-content-center">
                                                    <p>Cek Status Pembayaran</p>
                                                    <img src="{{ asset('landing/images/services/trac.png') }}" alt="cek">
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="p-4 mb-4" style="background-color: #FFFFFF; border: 1px solid #E7F0E9; border-radius: 20px;">
                                <h4 class="fw-bold mb-3" style="color: #10271D;">Perolehan Suara Paslon ({{ $candidates->count() }})</h4>
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Pasangan Calon</th>
                                                <th>Fakultas</th>
                                                <th class="text-end">Suara</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($candidates as $cand)
                                                <tr>
                                                    <td><span class="badge" style="background-color: #9FD456; color: #10271D;">{{ $cand->candidate_number }}</span></td>
                                                    <td class="fw-semibold">{{ $cand->chairman }} &amp; {{ $cand->vice_chairman }}</td>
                                                    <td class="text-muted">{{ $cand->faculty }}</td>
                                                    <td class="text-end fw-bold">{{ number_format($cand->votes_count) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="p-4" style="background-color: #FFFFFF; border: 1px solid #E7F0E9; border-radius: 20px;">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="fw-bold mb-0" style="color: #10271D;">Daftar Token Pemilih</h4>
                                    <span class="text-muted" style="font-size: 13px;">{{ $room->payment_status === 'PAID' ? 'Bagikan token ke pemilih Anda' : 'Tersedia setelah pembayaran lunas' }}</span>
                                </div>

                                @if($room->payment_status === 'PAID')
                                    <div class="table-responsive">
                                        <table class="table align-middle mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Room Key</th>
                                                    <th>Status</th>
                                                    <th>Waktu Vote</th>
                                                    <th>Resi Hash</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($tokens as $tok)
                                                    <tr>
                                                        <td>
                                                            <span class="font-monospace fw-bold">{{ $tok->key }}</span>
                                                            <button type="button" class="btn btn-sm btn-link p-0 ms-1 copy-token-btn" data-token="{{ $tok->key }}" title="Salin">
                                                                <i class="ri-file-copy-line"></i>
                                                            </button>
                                                        </td>
                                                        <td>
                                                            @if($tok->status === 'UNUSED')
                                                                <span class="badge bg-success-subtle text-success">UNUSED</span>
                                                            @else
                                                                <span class="badge bg-danger-subtle text-danger">USED</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $tok->used_at ?? '-' }}</td>
                                                        <td class="font-monospace" style="font-size: 12px;">{{ $tok->receipt_hash ?? '-' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center text-muted">Belum ada token.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-3">
                                        {{ $tokens->links('pagination::bootstrap-5') }}
                                    </div>
                                @else
                                    <div class="alert alert-warning mb-0">
                                        Token pemilih otomatis di-generate setelah pembayaran QRIS terkonfirmasi <strong>PAID</strong>.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@if($room && $room->payment_status === 'PENDING' && $room->gateway_qris_string)
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    if (typeof QRCode !== 'undefined') {
        new QRCode(document.getElementById('qris-canvas'), {
            text: @json($room->gateway_qris_string),
            width: 200,
            height: 200
        });
    }
</script>
@endif
<script>
    document.querySelectorAll('.copy-token-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const token = btn.getAttribute('data-token');
            if (navigator.clipboard) {
                navigator.clipboard.writeText(token);
            }
            btn.innerHTML = '<i class="ri-check-line text-success"></i>';
            setTimeout(() => { btn.innerHTML = '<i class="ri-file-copy-line"></i>'; }, 1200);
        });
    });
</script>
@endpush
