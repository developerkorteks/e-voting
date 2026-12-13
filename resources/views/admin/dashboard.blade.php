@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - E-Voting')

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">E-Voting</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
                <h4 class="page-title">Dashboard Pemilihan</h4>
            </div>
        </div>
    </div>

    @php
        $totalVoters = max(1, (int) ($room->total_voters ?? 1));
        $votesCasted = (int) ($stats['votes_casted'] ?? 0);
        $participationRate = round(($votesCasted / $totalVoters) * 100, 1);
    @endphp

    <div class="row" id="ringkasan-room">
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-9">
                            <p class="text-dark mb-0 fw-semibold">Total Pemilih (DPT)</p>
                            <h3 class="my-1 font-20 fw-bold">{{ number_format($room->total_voters ?? 0) }}</h3>
                            <p class="mb-0 text-muted text-truncate">Room: {{ $room->room_code ?? '-' }}</p>
                        </div>
                        <div class="col-3 align-self-center">
                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                <i class="ti ti-users font-24 align-self-center text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-9">
                            <p class="text-dark mb-0 fw-semibold">Suara Masuk</p>
                            <h3 class="my-1 font-20 fw-bold">{{ number_format($votesCasted) }}</h3>
                            <p class="mb-0 text-muted text-truncate">Partisipasi {{ $participationRate }}%</p>
                        </div>
                        <div class="col-3 align-self-center">
                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                <i class="ti ti-checkbox font-24 align-self-center text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-9">
                            <p class="text-dark mb-0 fw-semibold">Jumlah Paslon</p>
                            <h3 class="my-1 font-20 fw-bold">{{ $stats['total_candidates'] }}</h3>
                            <p class="mb-0 text-muted text-truncate">Status: {{ $room->status ?? 'OPEN' }}</p>
                        </div>
                        <div class="col-3 align-self-center">
                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                <i class="ti ti-award font-24 align-self-center text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-9">
                            <p class="text-dark mb-0 fw-semibold">Token Aktif</p>
                            <h3 class="my-1 font-20 fw-bold">{{ $stats['unused_tokens'] }} / {{ $stats['total_tokens'] }}</h3>
                            <p class="mb-0 text-muted text-truncate">Siap digunakan</p>
                        </div>
                        <div class="col-3 align-self-center">
                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                <i class="ti ti-key font-24 align-self-center text-muted"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row" id="daftar-paslon">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Perolehan Suara Pasangan Calon</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>No. Urut</th>
                                    <th>Pasangan Calon</th>
                                    <th>Fakultas</th>
                                    <th class="text-end">Suara</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($candidates as $candidate)
                                    <tr>
                                        <td><span class="badge bg-soft-primary">{{ $candidate->candidate_number }}</span></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset($candidate->photo) }}" alt="{{ $candidate->chairman }}" class="rounded-circle thumb-sm me-2" style="object-fit: cover;">
                                                <div>
                                                    <div class="fw-semibold">{{ $candidate->chairman }} & {{ $candidate->vice_chairman }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $candidate->faculty }}</td>
                                        <td class="text-end fw-bold">{{ number_format($candidate->votes_count) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada paslon.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $candidates->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5" id="token-akses">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Daftar Token Akses</h4>
                    <a href="{{ route('admin-tokens.index') }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Room Key</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tokens as $token)
                                    <tr>
                                        <td class="fw-semibold">{{ $token->key }}</td>
                                        <td>
                                            @if($token->status === 'UNUSED')
                                                <span class="badge bg-soft-success">UNUSED</span>
                                            @else
                                                <span class="badge bg-soft-danger">USED</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">Belum ada token.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $tokens->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
