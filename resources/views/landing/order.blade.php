@extends('landing.layouts.app')

@section('title', 'Pesan Room Pemilihan - E-Voting')

@section('content')
    <div class="bg-container hero-data-bottom">
        <div class="services-home-hero team-data-bg">
            <div class="title-of-hero">
                <p>Pesan Room Pemilihan</p>
                <span><a href="{{ route('home') }}">Beranda</a> - Pesan Room</span>
            </div>
        </div>
    </div>

    <div class="blog-sec">
        <div class="about-data pt-5 pb-5">
            <div class="container">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <strong>Periksa kembali isian form:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row contact-sperow align-items-start g-4">
                    <div class="col-xl-4 col-lg-4 col-md-12">
                        <div class="left-contact" style="position: sticky; top: 100px;">
                            <p class="contatc-title">Estimasi Biaya Room</p>
                            <p class="contact-desc">Harga menyesuaikan kuota pemilih dan durasi aktif room. Tanpa perlu buat akun.</p>

                            <div class="p-4 mt-3" style="background-color: #10271D; color: #FFFFFF; border-radius: 18px;">
                                <div class="d-flex justify-content-between mb-2" style="font-size: 14px;">
                                    <span style="color: #CBD5E1;">Biaya Aktivasi Room</span>
                                    <span>Rp 25.000</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2" style="font-size: 14px;">
                                    <span style="color: #CBD5E1;">Kuota (<span id="summary-voters">100</span> pemilih x Rp 500)</span>
                                    <span id="summary-voters-cost">Rp 50.000</span>
                                </div>
                                <div class="d-flex justify-content-between mb-3" style="font-size: 14px;">
                                    <span style="color: #CBD5E1;">Durasi (<span id="summary-days">2</span> hari x Rp 15.000)</span>
                                    <span id="summary-days-cost">Rp 30.000</span>
                                </div>
                                <hr style="border-color: rgba(255,255,255,0.2);">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Total Bayar</span>
                                    <span class="fw-bold" id="summary-total" style="color: #9FD456; font-size: 24px;">Rp 105.000</span>
                                </div>
                                <small class="d-block mt-2" style="color: #94A3B8; font-size: 12px;">
                                    Pembayaran diproses lewat QRIS GateQRIS. Setelah lunas, token otomatis dibuat dan Anda mendapat Kode Tracking.
                                </small>
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('order.tracking') }}" class="services-btn w-100 justify-content-center">
                                    <p>Sudah Punya Kode Tracking?</p>
                                    <img src="{{ asset('landing/images/services/trac.png') }}" alt="arrow">
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-8 col-lg-8 col-md-12">
                        <div class="right-contact">
                            <p class="contatc-title">Detail Pemilihan &amp; Daftar Paslon</p>
                            <p class="right-contact-desc">Isi informasi room dan seluruh pasangan calon sekaligus dalam satu form.</p>

                            <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nama Organisasi / Panitia</label>
                                        <input type="text" name="organization" class="form-control" value="{{ old('organization') }}" placeholder="Contoh: HIMA Informatika" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nama Pemesan (PIC)</label>
                                        <input type="text" name="buyer_name" class="form-control" value="{{ old('buyer_name') }}" placeholder="Nama lengkap penanggung jawab" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Kontak (Email / WhatsApp)</label>
                                        <input type="text" name="buyer_contact" class="form-control" value="{{ old('buyer_contact') }}" placeholder="0812xxxx atau email@kampus.ac.id" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Judul Pemilihan</label>
                                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Pemilihan Ketua Umum 2026" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Waktu Mulai</label>
                                        <input type="datetime-local" name="start_date" class="form-control" value="{{ old('start_date', now()->format('Y-m-d\TH:i')) }}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Durasi Aktif (Hari)</label>
                                        <input type="number" name="duration_days" id="duration_days" class="form-control" value="{{ old('duration_days', 2) }}" min="1" max="30" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Kuota Pemilih (Token)</label>
                                        <input type="number" name="total_voters" id="total_voters" class="form-control" value="{{ old('total_voters', 100) }}" min="10" max="5000" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Deskripsi Pemilihan (Opsional)</label>
                                        <textarea name="description" rows="2" class="form-control" placeholder="Keterangan singkat untuk pemilih">{{ old('description') }}</textarea>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3 pt-3" style="border-top: 1px solid #E7F0E9;">
                                    <div>
                                        <h5 class="fw-bold mb-0" style="color: #10271D;">Daftar Pasangan Calon (Min. 2 Paslon)</h5>
                                        <small class="text-muted">Foto opsional; jika kosong akan memakai foto default.</small>
                                    </div>
                                    <button type="button" id="add-candidate-btn" class="btn btn-sm" style="background-color: #9FD456; color: #10271D; font-weight: 700; border-radius: 20px; padding: 8px 16px;">
                                        + Tambah Paslon
                                    </button>
                                </div>

                                <div id="candidates-wrapper" class="d-flex flex-column gap-3 mb-4">
                                    @php
                                        $oldCandidates = old('candidates', [
                                            ['candidate_number' => '01', 'chairman' => '', 'vice_chairman' => '', 'faculty' => '', 'tagline' => '', 'vision' => '', 'missions' => ''],
                                            ['candidate_number' => '02', 'chairman' => '', 'vice_chairman' => '', 'faculty' => '', 'tagline' => '', 'vision' => '', 'missions' => ''],
                                        ]);
                                    @endphp

                                    @foreach($oldCandidates as $idx => $cand)
                                        <div class="candidate-item p-4" style="background-color: #F7FAF7; border: 1px solid #E7F0E9; border-radius: 16px;">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span class="badge" style="background-color: #10271D; color: #9FD456; font-size: 13px;">Paslon #<span class="cand-index">{{ $idx + 1 }}</span></span>
                                                <button type="button" class="btn btn-sm btn-outline-danger remove-candidate-btn" {{ count($oldCandidates) <= 2 ? 'style=display:none;' : '' }}>Hapus</button>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-md-3">
                                                    <label class="form-label fw-semibold">No. Urut</label>
                                                    <input type="text" name="candidates[{{ $idx }}][candidate_number]" class="form-control" value="{{ $cand['candidate_number'] ?? '' }}" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Calon Ketua</label>
                                                    <input type="text" name="candidates[{{ $idx }}][chairman]" class="form-control" value="{{ $cand['chairman'] ?? '' }}" required>
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label fw-semibold">Calon Wakil Ketua</label>
                                                    <input type="text" name="candidates[{{ $idx }}][vice_chairman]" class="form-control" value="{{ $cand['vice_chairman'] ?? '' }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Fakultas / Divisi</label>
                                                    <input type="text" name="candidates[{{ $idx }}][faculty]" class="form-control" value="{{ $cand['faculty'] ?? '' }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Foto Paslon (Opsional)</label>
                                                    <input type="file" name="candidates[{{ $idx }}][photo]" class="form-control" accept="image/*">
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">Tagline</label>
                                                    <input type="text" name="candidates[{{ $idx }}][tagline]" class="form-control" value="{{ $cand['tagline'] ?? '' }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Visi</label>
                                                    <textarea name="candidates[{{ $idx }}][vision]" rows="2" class="form-control" required>{{ $cand['vision'] ?? '' }}</textarea>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Misi (1 baris per poin)</label>
                                                    <textarea name="candidates[{{ $idx }}][missions]" rows="2" class="form-control" required>{{ $cand['missions'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="submit" class="button mt-0" style="border: none;">
                                    <span class="btn-text">Buat Room &amp; Lanjut Bayar QRIS</span>
                                    <img src="{{ asset('landing/images/hero/btn-image.svg') }}" alt="submit">
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const votersInput = document.getElementById('total_voters');
        const daysInput = document.getElementById('duration_days');
        const formatIdr = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

        function updatePrice() {
            const voters = Math.max(10, parseInt(votersInput.value || 10, 10));
            const days = Math.max(1, parseInt(daysInput.value || 1, 10));
            const votersCost = voters * 500;
            const daysCost = days * 15000;
            const total = 25000 + votersCost + daysCost;

            document.getElementById('summary-voters').textContent = voters.toLocaleString('id-ID');
            document.getElementById('summary-voters-cost').textContent = formatIdr(votersCost);
            document.getElementById('summary-days').textContent = days;
            document.getElementById('summary-days-cost').textContent = formatIdr(daysCost);
            document.getElementById('summary-total').textContent = formatIdr(total);
        }

        votersInput.addEventListener('input', updatePrice);
        daysInput.addEventListener('input', updatePrice);
        updatePrice();

        const wrapper = document.getElementById('candidates-wrapper');
        const addBtn = document.getElementById('add-candidate-btn');

        function refreshRemoveButtons() {
            const items = wrapper.querySelectorAll('.candidate-item');
            items.forEach((item, idx) => {
                item.querySelector('.cand-index').textContent = idx + 1;
                const btn = item.querySelector('.remove-candidate-btn');
                btn.style.display = items.length > 2 ? 'inline-block' : 'none';
            });
        }

        addBtn.addEventListener('click', () => {
            const count = wrapper.querySelectorAll('.candidate-item').length;
            const num = String(count + 1).padStart(2, '0');
            const div = document.createElement('div');
            div.className = 'candidate-item p-4';
            div.style.cssText = 'background-color: #F7FAF7; border: 1px solid #E7F0E9; border-radius: 16px;';
            div.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge" style="background-color: #10271D; color: #9FD456; font-size: 13px;">Paslon #<span class="cand-index">${count + 1}</span></span>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-candidate-btn">Hapus</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">No. Urut</label>
                        <input type="text" name="candidates[${count}][candidate_number]" class="form-control" value="${num}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Calon Ketua</label>
                        <input type="text" name="candidates[${count}][chairman]" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Calon Wakil Ketua</label>
                        <input type="text" name="candidates[${count}][vice_chairman]" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fakultas / Divisi</label>
                        <input type="text" name="candidates[${count}][faculty]" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Foto Paslon (Opsional)</label>
                        <input type="file" name="candidates[${count}][photo]" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Tagline</label>
                        <input type="text" name="candidates[${count}][tagline]" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Visi</label>
                        <textarea name="candidates[${count}][vision]" rows="2" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Misi (1 baris per poin)</label>
                        <textarea name="candidates[${count}][missions]" rows="2" class="form-control" required></textarea>
                    </div>
                </div>
            `;
            wrapper.appendChild(div);
            refreshRemoveButtons();
        });

        wrapper.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-candidate-btn')) {
                e.target.closest('.candidate-item').remove();
                refreshRemoveButtons();
            }
        });
    })();
</script>
@endpush
