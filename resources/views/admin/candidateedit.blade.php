@extends('admin.layouts.app')

@section('title', 'Ubah Paslon - Admin E-Voting')

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">E-Voting</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-candidates.index') }}">Data Paslon</a></li>
                        <li class="breadcrumb-item active">Ubah</li>
                    </ol>
                </div>
                <h4 class="page-title">Ubah Pasangan Calon</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin-candidates.update', $candidate->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">ROOM PEMILIHAN</label>
                                <select name="room_id" class="form-select @error('room_id') is-invalid @enderror">
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}" {{ old('room_id', $candidate->room_id) == $room->id ? 'selected' : '' }}>
                                            {{ $room->room_code }} - {{ $room->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('room_id')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">NO. URUT</label>
                                <input type="text" name="candidate_number" class="form-control @error('candidate_number') is-invalid @enderror" value="{{ old('candidate_number', $candidate->candidate_number) }}">
                                @error('candidate_number')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">CALON KETUA</label>
                                <input type="text" name="chairman" class="form-control @error('chairman') is-invalid @enderror" value="{{ old('chairman', $candidate->chairman) }}">
                                @error('chairman')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">CALON WAKIL KETUA</label>
                                <input type="text" name="vice_chairman" class="form-control @error('vice_chairman') is-invalid @enderror" value="{{ old('vice_chairman', $candidate->vice_chairman) }}">
                                @error('vice_chairman')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">FAKULTAS</label>
                                <input type="text" name="faculty" class="form-control @error('faculty') is-invalid @enderror" value="{{ old('faculty', $candidate->faculty) }}">
                                @error('faculty')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">GANTI FOTO (OPSIONAL)</label>
                                <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                                @if($candidate->photo)
                                    <div class="mt-2">
                                        <img src="{{ asset($candidate->photo) }}" alt="{{ $candidate->chairman }}" class="rounded" style="width: 90px; height: 90px; object-fit: cover;">
                                    </div>
                                @endif
                                @error('photo')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">TAGLINE</label>
                            <input type="text" name="tagline" class="form-control @error('tagline') is-invalid @enderror" value="{{ old('tagline', $candidate->tagline) }}">
                            @error('tagline')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">VISI</label>
                            <textarea name="vision" rows="3" class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $candidate->vision) }}</textarea>
                            @error('vision')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">MISI (1 baris per poin)</label>
                            <textarea name="missions" rows="4" class="form-control @error('missions') is-invalid @enderror">{{ old('missions', $candidate->missions) }}</textarea>
                            @error('missions')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                        <a href="{{ route('admin-candidates.index') }}" class="btn btn-light">KEMBALI</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
