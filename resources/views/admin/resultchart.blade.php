@extends('admin.layouts.app')

@section('title', 'Rekap & Grafik Suara - Admin E-Voting')

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="float-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">E-Voting</a></li>
                        <li class="breadcrumb-item active">Rekap & Grafik</li>
                    </ol>
                </div>
                <h4 class="page-title">Rekapitulasi & Grafik Perolehan Suara</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Grafik Perolehan Suara Paslon</h4>
                </div>
                <div class="card-body">
                    <div id="chart_votes_bar" class="apex-charts"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Proporsi Suara (%)</h4>
                </div>
                <div class="card-body">
                    <div id="chart_votes_donut" class="apex-charts"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Tabel Rekapitulasi Resmi</h4>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.print()">
                        <i class="ti ti-printer me-1"></i> Cetak Rekap
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>No. Urut</th>
                                    <th>Pasangan Calon</th>
                                    <th>Fakultas</th>
                                    <th class="text-end">Jumlah Suara</th>
                                    <th class="text-end">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($candidates as $candidate)
                                    @php
                                        $pct = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0;
                                    @endphp
                                    <tr>
                                        <td><span class="badge bg-soft-primary">{{ $candidate->candidate_number }}</span></td>
                                        <td class="fw-semibold">{{ $candidate->chairman }} & {{ $candidate->vice_chairman }}</td>
                                        <td>{{ $candidate->faculty }}</td>
                                        <td class="text-end fw-bold">{{ number_format($candidate->votes_count) }}</td>
                                        <td class="text-end">{{ $pct }}%</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Belum ada data paslon.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="fw-bold">
                                    <td colspan="3" class="text-end">Total Suara Sah</td>
                                    <td class="text-end">{{ number_format($totalVotes) }}</td>
                                    <td class="text-end">100%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('admin-assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
    <script>
        const labels = @json($candidates->map(fn($c) => 'No. ' . $c->candidate_number . ' ' . $c->chairman)->values());
        const series = @json($candidates->pluck('votes_count')->values());

        if (document.querySelector('#chart_votes_bar') && labels.length > 0) {
            new ApexCharts(document.querySelector('#chart_votes_bar'), {
                chart: { type: 'bar', height: 320, toolbar: { show: false } },
                plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
                dataLabels: { enabled: true },
                series: [{ name: 'Perolehan Suara', data: series }],
                xaxis: { categories: labels },
                colors: ['#0b51b7']
            }).render();

            new ApexCharts(document.querySelector('#chart_votes_donut'), {
                chart: { type: 'donut', height: 320 },
                series: series,
                labels: labels,
                legend: { position: 'bottom' },
                colors: ['#0b51b7', '#22b783', '#f59e0b', '#ef4d56']
            }).render();
        }
    </script>
@endpush
