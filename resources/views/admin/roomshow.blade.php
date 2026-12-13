@extends('admin.layouts.app')

@section('title', 'Detail Room - Admin E-Voting')

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">E-Voting</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-rooms.index') }}">Data Room</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
                <h4 class="page-title">Detail Room Pemilihan</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="mb-1">{{ $room->title }}</h4>
                            <p class="text-muted mb-0">{{ $room->organization }} &bull; Kode: <strong>{{ $room->room_code }}</strong></p>
                        </div>
                        <span class="badge {{ $room->status === 'OPEN' ? 'bg-soft-success' : 'bg-soft-danger' }}">
                            {{ $room->status }}
                        </span>
                    </div>

                    <p>{{ $room->description }}</p>
                    <p class="text-muted">
                        Jadwal: {{ $room->start_date ?? '-' }} s/d {{ $room->end_date ?? '-' }} &bull;
                        Total DPT: <strong>{{ number_format($room->total_voters) }}</strong>
                    </p>

                    <hr>
                    <h5 class="fw-bold mb-3">Paslon Terdaftar ({{ $room->candidates->count() }})</h5>
                    <ul>
                        @forelse($room->candidates as $cand)
                            <li>No. {{ $cand->candidate_number }}: {{ $cand->chairman }} & {{ $cand->vice_chairman }} ({{ number_format($cand->votes_count) }} suara)</li>
                        @empty
                            <li class="text-muted">Belum ada paslon.</li>
                        @endforelse
                    </ul>

                    <div class="mt-4">
                        <a href="{{ route('admin-rooms.edit', $room->id) }}" class="btn btn-warning me-2">Ubah Room</a>
                        <a href="{{ route('admin-rooms.index') }}" class="btn btn-light">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
