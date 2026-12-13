@extends('admin.layouts.app')

@section('title', 'History Transaksi & Cashflow - Admin E-Voting')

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
                        <li class="breadcrumb-item active">History Transaksi</li>
                    </ol>
                </div>
                <h4 class="page-title">History Transaksi &amp; Cashflow</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-9">
                            <p class="text-dark mb-0 fw-semibold">Cashflow Masuk (PAID)</p>
                            <h3 class="my-1 font-20 fw-bold">Rp {{ number_format($stats['total_paid'], 0, ',', '.') }}</h3>
                            <p class="mb-0 text-muted text-truncate">Total transaksi lunas</p>
                        </div>
                        <div class="col-3 align-self-center">
                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                <i class="ti ti-cash font-24 align-self-center text-success"></i>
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
                            <p class="text-dark mb-0 fw-semibold">Menunggu Bayar</p>
                            <h3 class="my-1 font-20 fw-bold">Rp {{ number_format($stats['total_pending'], 0, ',', '.') }}</h3>
                            <p class="mb-0 text-muted text-truncate">Status PENDING</p>
                        </div>
                        <div class="col-3 align-self-center">
                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                <i class="ti ti-clock font-24 align-self-center text-warning"></i>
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
                            <p class="text-dark mb-0 fw-semibold">Room Order Aktif</p>
                            <h3 class="my-1 font-20 fw-bold">{{ $stats['active_rooms'] }}</h3>
                            <p class="mb-0 text-muted text-truncate">Status OPEN</p>
                        </div>
                        <div class="col-3 align-self-center">
                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                <i class="ti ti-circle-check font-24 align-self-center text-success"></i>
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
                            <p class="text-dark mb-0 fw-semibold">Room Order Nonaktif</p>
                            <h3 class="my-1 font-20 fw-bold">{{ $stats['inactive_rooms'] }}</h3>
                            <p class="mb-0 text-muted text-truncate">Status CLOSED</p>
                        </div>
                        <div class="col-3 align-self-center">
                            <div class="d-flex justify-content-center align-items-center thumb-md bg-light-alt rounded-circle mx-auto">
                                <i class="ti ti-lock font-24 align-self-center text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="card-title mb-0">Cashflow Bulanan ({{ $selectedYear }})</h4>
                    <form action="{{ route('admin.transactions.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}" {{ (int) $selectedYear === (int) $year ? 'selected' : '' }}>
                                    Tahun {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="card-body">
                    <div id="chart_monthly_cashflow" class="apex-charts"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Daftar Transaksi Order Room</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable_transactions" class="table table-striped table-bordered" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kode Tracking</th>
                                    <th>Pemesan &amp; Organisasi</th>
                                    <th>Kuota / Durasi</th>
                                    <th>Nominal</th>
                                    <th>Pembayaran</th>
                                    <th>Status Room</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $item)
                                    <tr>
                                        <td>{{ $item->created_at?->format('d M Y H:i') ?? '-' }}</td>
                                        <td>
                                            <div class="fw-bold">{{ $item->tracking_code }}</div>
                                            <small class="text-muted">{{ $item->room_code }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $item->buyer_name ?? '-' }}</div>
                                            <small class="text-muted">{{ $item->organization }} ({{ $item->buyer_contact ?? '-' }})</small>
                                        </td>
                                        <td>{{ number_format($item->total_voters) }} pemilih / {{ $item->duration_days }} hari</td>
                                        <td class="fw-bold">Rp {{ number_format($item->gateway_total_amount ?? $item->total_price, 0, ',', '.') }}</td>
                                        <td>
                                            @if($item->payment_status === 'PAID')
                                                <span class="badge bg-soft-success">PAID</span>
                                            @else
                                                <span class="badge bg-soft-warning">PENDING</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->status === 'OPEN')
                                                <span class="badge bg-soft-success">AKTIF (OPEN)</span>
                                            @else
                                                <span class="badge bg-soft-danger">NONAKTIF (CLOSED)</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin-rooms.show', $item->id) }}" class="btn btn-sm btn-light">DETAIL</a>
                                            <form action="{{ route('admin.transactions.toggle', $item->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $item->status === 'OPEN' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                    {{ $item->status === 'OPEN' ? 'NONAKTIFKAN' : 'AKTIFKAN' }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">Belum ada transaksi order room.</td>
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
    <script src="{{ asset('admin-assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('admin-assets/plugins/sweet-alert2/sweetalert2.all.min.js') }}"></script>
    <script>
        if (document.getElementById('datatable_transactions')) {
            new simpleDatatables.DataTable('#datatable_transactions');
        }

        const cashflowData = @json($monthlyCashflow);
        if (document.querySelector('#chart_monthly_cashflow')) {
            new ApexCharts(document.querySelector('#chart_monthly_cashflow'), {
                chart: { type: 'bar', height: 320, toolbar: { show: false } },
                plotOptions: { bar: { borderRadius: 6, columnWidth: '48%' } },
                dataLabels: { enabled: false },
                series: [{ name: 'Cashflow (Rp)', data: cashflowData }],
                xaxis: {
                    categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']
                },
                yaxis: {
                    labels: {
                        formatter: (val) => 'Rp ' + Number(val).toLocaleString('id-ID')
                    }
                },
                colors: ['#0b51b7']
            }).render();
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
