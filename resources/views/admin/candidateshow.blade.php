@extends('admin.layouts.app')

@section('title', 'Detail Paslon - Admin E-Voting')

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">E-Voting</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-candidates.index') }}">Data Paslon</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
                <h4 class="page-title">Detail Pasangan Calon</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <img src="{{ asset($candidate->photo) }}" alt="{{ $candidate->chairman }}" class="rounded mb-3" style="width: 100%; max-width: 280px; aspect-ratio: 1/1; object-fit: cover;">
                    <div class="mb-2">
                        <span class="badge bg-soft-primary">NO. URUT {{ $candidate->candidate_number }}</span>
                    </div>
                    <h4 class="mb-1">{{ $candidate->chairman }} & {{ $candidate->vice_chairman }}</h4>
                    <p class="text-muted mb-2">{{ $candidate->faculty }}</p>
                    <p class="fst-italic text-muted">"{{ $candidate->tagline }}"</p>
                    <hr>
                    <h5 class="mb-0">{{ number_format($candidate->votes_count) }} Suara</h5>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold">Visi</h5>
                    <p>{{ $candidate->vision }}</p>

                    <h5 class="fw-bold mt-4">Misi</h5>
                    <ul>
                        @foreach(array_filter(explode("\n", $candidate->missions)) as $mission)
                            <li class="mb-2">{{ $mission }}</li>
                        @endforeach
                    </ul>

                    <div class="mt-4">
                        <a href="{{ route('admin-candidates.edit', $candidate->id) }}" class="btn btn-warning me-2">Ubah Data</a>
                        <a href="{{ route('admin-candidates.index') }}" class="btn btn-light">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
