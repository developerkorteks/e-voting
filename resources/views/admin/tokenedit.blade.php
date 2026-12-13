@extends('admin.layouts.app')

@section('title', 'Ubah Token - Admin E-Voting')

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">E-Voting</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-tokens.index') }}">Data Token</a></li>
                        <li class="breadcrumb-item active">Ubah</li>
                    </ol>
                </div>
                <h4 class="page-title">Ubah Token / Room Key</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin-tokens.update', $token->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">ROOM PEMILIHAN</label>
                                <select name="room_id" class="form-select @error('room_id') is-invalid @enderror">
                                    @foreach($rooms as $room)
                                        <option value="{{ $room->id }}" {{ old('room_id', $token->room_id) == $room->id ? 'selected' : '' }}>
                                            {{ $room->room_code }} - {{ $room->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('room_id')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">STATUS</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="UNUSED" {{ old('status', $token->status) === 'UNUSED' ? 'selected' : '' }}>UNUSED</option>
                                    <option value="USED" {{ old('status', $token->status) === 'USED' ? 'selected' : '' }}>USED</option>
                                </select>
                                @error('status')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">ROOM KEY</label>
                                <input type="text" name="key" class="form-control @error('key') is-invalid @enderror" value="{{ old('key', $token->key) }}" style="text-transform: uppercase;">
                                @error('key')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">KETERANGAN / LABEL</label>
                                <input type="text" name="label" class="form-control @error('label') is-invalid @enderror" value="{{ old('label', $token->label) }}">
                                @error('label')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                        <a href="{{ route('admin-tokens.index') }}" class="btn btn-light">KEMBALI</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
