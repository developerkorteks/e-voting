@extends('admin.layouts.app')

@section('title', 'Ubah Room - Admin E-Voting')

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">E-Voting</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-rooms.index') }}">Data Room</a></li>
                        <li class="breadcrumb-item active">Ubah</li>
                    </ol>
                </div>
                <h4 class="page-title">Ubah Room Pemilihan</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin-rooms.update', $room->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">KODE ROOM</label>
                                <input type="text" name="room_code" class="form-control @error('room_code') is-invalid @enderror" value="{{ old('room_code', $room->room_code) }}" style="text-transform: uppercase;">
                                @error('room_code')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">STATUS</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="OPEN" {{ old('status', $room->status) === 'OPEN' ? 'selected' : '' }}>OPEN</option>
                                    <option value="CLOSED" {{ old('status', $room->status) === 'CLOSED' ? 'selected' : '' }}>CLOSED</option>
                                </select>
                                @error('status')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">TOTAL DPT</label>
                                <input type="number" name="total_voters" class="form-control @error('total_voters') is-invalid @enderror" value="{{ old('total_voters', $room->total_voters) }}" min="0">
                                @error('total_voters')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">JUDUL PEMILIHAN</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $room->title) }}">
                            @error('title')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">PENYELENGGARA</label>
                            <input type="text" name="organization" class="form-control @error('organization') is-invalid @enderror" value="{{ old('organization', $room->organization) }}">
                            @error('organization')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">WAKTU MULAI</label>
                                <input type="datetime-local" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ \App\Models\Room::toDatetimeLocal(old('start_date', $room->start_date)) }}">
                                @error('start_date')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">WAKTU SELESAI</label>
                                <input type="datetime-local" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ \App\Models\Room::toDatetimeLocal(old('end_date', $room->end_date)) }}">
                                @error('end_date')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">DESKRIPSI</label>
                            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $room->description) }}</textarea>
                            @error('description')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                        <a href="{{ route('admin-rooms.index') }}" class="btn btn-light">KEMBALI</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
