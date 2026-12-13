@extends('admin.layouts.app')

@section('title', 'Data Room Pemilihan - Admin E-Voting')

@push('styles')
    <link href="{{ asset('admin-assets/plugins/datatables/datatable.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/plugins/sweet-alert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">E-Voting</a></li>
                        <li class="breadcrumb-item active">Data Room</li>
                    </ol>
                </div>
                <h4 class="page-title">Data Room Pemilihan</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('admin-rooms.create') }}" class="btn btn-md btn-success mb-3">
                        <i class="ti ti-plus me-1"></i> Tambah Data
                    </a>

                    <div class="table-responsive">
                        <table id="datatable_rooms" class="table table-striped table-bordered" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode Room</th>
                                    <th>Judul Pemilihan</th>
                                    <th>Penyelenggara</th>
                                    <th>Status</th>
                                    <th>DPT</th>
                                    <th>Paslon / Token</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rooms as $item)
                                    <tr>
                                        <td><span class="fw-bold">{{ $item->room_code }}</span></td>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->organization }}</td>
                                        <td>
                                            @if($item->status === 'OPEN')
                                                <span class="badge bg-soft-success">OPEN</span>
                                            @else
                                                <span class="badge bg-soft-danger">CLOSED</span>
                                            @endif
                                        </td>
                                        <td>{{ number_format($item->total_voters) }}</td>
                                        <td>{{ $item->candidates_count }} Paslon / {{ $item->tokens_count }} Token</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin-rooms.show', $item->id) }}" class="btn btn-sm btn-light">LIHAT</a>
                                            <a href="{{ route('admin-rooms.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
                                            <form action="{{ route('admin-rooms.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirmDelete(event)">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="alert alert-danger mb-0">Data masih kosong</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('admin-assets/plugins/datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/sweet-alert2/sweetalert2.all.min.js') }}"></script>
    <script>
        if (document.getElementById('datatable_rooms')) {
            new simpleDatatables.DataTable('#datatable_rooms');
        }

        function confirmDelete(event) {
            event.preventDefault();
            const form = event.target;
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Menghapus room akan ikut menghapus paslon dan token di dalamnya.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                showConfirmButton: false,
                timer: 2000
            });
        @endif
    </script>
@endpush
