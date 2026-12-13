@extends('admin.layouts.app')

@section('title', 'Data Token / Room Key - Admin E-Voting')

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
                        <li class="breadcrumb-item active">Data Token</li>
                    </ol>
                </div>
                <h4 class="page-title">Data Token / Room Key</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('admin-tokens.create') }}" class="btn btn-md btn-success mb-3">
                        <i class="ti ti-plus me-1"></i> Generate / Tambah Token
                    </a>

                    <div class="table-responsive">
                        <table id="datatable_tokens" class="table table-striped table-bordered" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Room Key</th>
                                    <th>Room</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Waktu Digunakan</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tokens as $item)
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ $item->key }}</span>
                                            <button type="button" class="btn btn-xs btn-outline-secondary ms-1 copy-token-btn" data-token="{{ $item->key }}" title="Salin Token">
                                                <i class="ti ti-copy"></i>
                                            </button>
                                        </td>
                                        <td>{{ $item->room->room_code ?? '-' }}</td>
                                        <td>{{ $item->label ?? '-' }}</td>
                                        <td>
                                            @if($item->status === 'UNUSED')
                                                <span class="badge bg-soft-success">UNUSED</span>
                                            @else
                                                <span class="badge bg-soft-danger">USED</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->used_at ?? '-' }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin-tokens.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
                                            <form action="{{ route('admin-tokens.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirmDelete(event)">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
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
        if (document.getElementById('datatable_tokens')) {
            new simpleDatatables.DataTable('#datatable_tokens');
        }

        document.querySelectorAll('.copy-token-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const token = btn.getAttribute('data-token');
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(token);
                }
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Token ' + token + ' disalin',
                    showConfirmButton: false,
                    timer: 1500
                });
            });
        });

        function confirmDelete(event) {
            event.preventDefault();
            const form = event.target;
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Token yang dihapus tidak dapat digunakan lagi oleh pemilih.',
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
