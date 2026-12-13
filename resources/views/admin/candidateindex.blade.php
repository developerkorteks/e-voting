@extends('admin.layouts.app')

@section('title', 'Data Paslon - Admin E-Voting')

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
                        <li class="breadcrumb-item active">Data Paslon</li>
                    </ol>
                </div>
                <h4 class="page-title">Data Pasangan Calon</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('admin-candidates.create') }}" class="btn btn-md btn-success mb-3">
                        <i class="ti ti-plus me-1"></i> Tambah Data
                    </a>

                    <div class="table-responsive">
                        <table id="datatable_candidates" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>No. Urut</th>
                                    <th>Foto</th>
                                    <th>Pasangan Calon</th>
                                    <th>Fakultas</th>
                                    <th>Room</th>
                                    <th>Suara</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($candidates as $item)
                                    <tr>
                                        <td><span class="badge bg-soft-primary">{{ $item->candidate_number }}</span></td>
                                        <td class="text-center">
                                            <img src="{{ asset($item->photo) }}" alt="{{ $item->chairman }}" class="rounded" style="width: 72px; height: 72px; object-fit: cover;">
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $item->chairman }} & {{ $item->vice_chairman }}</div>
                                            <small class="text-muted">{{ $item->tagline }}</small>
                                        </td>
                                        <td>{{ $item->faculty }}</td>
                                        <td>{{ $item->room->room_code ?? '-' }}</td>
                                        <td class="fw-bold">{{ number_format($item->votes_count) }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin-candidates.show', $item->id) }}" class="btn btn-sm btn-light">LIHAT</a>
                                            <a href="{{ route('admin-candidates.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
                                            <form action="{{ route('admin-candidates.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirmDelete(event)">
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
        if (document.getElementById('datatable_candidates')) {
            new simpleDatatables.DataTable('#datatable_candidates');
        }

        function confirmDelete(event) {
            event.preventDefault();
            const form = event.target;
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data paslon yang dihapus tidak dapat dikembalikan.',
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
