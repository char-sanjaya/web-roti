@extends('dashboards.templates.base') {{-- Sesuaikan dengan path layout utama Anda --}}

@section('title', 'Dashboard')

{{-- SECTION UNTUK SCRIPT CHART (HANYA UNTUK ADMIN) --}}
@if (auth()->user()->role == 'admin' || auth()->user()->role == 'owner')
    @push('scripts')
        {{-- Pastikan Anda sudah memuat library ApexCharts di layout utama Anda --}}
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Pastikan variabel ada sebelum digunakan
                const orderCounts = {{ Js::from($orderCounts ?? []) }};
                const months = {{ Js::from($months ?? []) }};

                if (orderCounts.length && months.length) {
                    const options = {
                        series: [{
                            name: 'Jumlah Pesanan',
                            data: orderCounts
                        }],
                        chart: {
                            type: 'bar',
                            height: 350,
                            toolbar: {
                                show: false
                            }
                        },
                        plotOptions: {
                            bar: {
                                horizontal: false,
                                columnWidth: '55%',
                                borderRadius: 5,
                            },
                        },
                        dataLabels: {
                            enabled: false
                        },
                        stroke: {
                            show: true,
                            width: 2,
                            colors: ['transparent']
                        },
                        xaxis: {
                            categories: months,
                            title: {
                                text: 'Bulan di Tahun {{ now()->year }}'
                            }
                        },
                        yaxis: {
                            title: {
                                text: 'Jumlah Pesanan'
                            }
                        },
                        fill: {
                            opacity: 1
                        },
                        tooltip: {
                            y: {
                                formatter: function(val) {
                                    return val + " pesanan"
                                }
                            }
                        }
                    };

                    const chart = new ApexCharts(document.querySelector("#monthlyOrdersChart"), options);
                    chart.render();
                }
            });
        </script>
    @endpush
@endif

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Dashboard</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Ringkasan</li>
        </ol>

        {{-- =================================================================== --}}
        {{-- ======================== TAMPILAN UNTUK ADMIN ======================= --}}
        {{-- =================================================================== --}}
        @if (auth()->user()->role == 'admin')
            <div class="row">
                {{-- Card Metrik --}}
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-info text-white mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Total Pendapatan</h5>
                                    <h3>Rp{{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
                                </div>
                                <i class="fas fa-dollar-sign fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-success text-white mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Total Pesanan</h5>
                                    <h3>{{ $orderCount ?? 0 }}</h3>
                                </div>
                                <i class="fas fa-box-open fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-warning text-white mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Jumlah Produk</h5>
                                    <h3>{{ $productCount ?? 0 }}</h3>
                                </div>
                                <i class="fas fa-tags fa-3x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Grafik dan Tabel --}}
            <div class="row">
                <div class="col-xl-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-chart-bar me-1"></i>
                            Grafik Pesanan Bulanan
                        </div>
                        <div class="card-body">
                            <div id="monthlyOrdersChart"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-receipt me-1"></i> Pesanan Terbaru</div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestOrders ?? [] as $order)
                                <tr>
                                    <td><a
                                            href="{{ route('dashboard.orders.detail', $order->id) }}">{{ $order->order_number }}</a>
                                    </td>
                                    <td>{{ $order->name }}</td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="text-end">Rp{{ number_format($order->total_price) }}</td>
                                    <td class="text-center"><span
                                            class="badge bg-info text-dark">{{ ucfirst($order->status) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada pesanan terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


            {{-- =================================================================== --}}
            {{-- ======================= TAMPILAN UNTUK WORKER ======================= --}}
            {{-- =================================================================== --}}
        @elseif (auth()->user()->role == 'worker')
            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-info text-white mb-4">
                        <div class="card-body">
                            <h5>Tugas Berjalan</h5>
                            <h3>{{ $ongoingTasks ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-success text-white mb-4">
                        <div class="card-body">
                            <h5>Tugas Selesai</h5>
                            <h3>{{ $completedTasks ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-secondary text-white mb-4">
                        <div class="card-body">
                            <h5>Total Semua Tugas</h5>
                            <h3>{{ $totalTasks ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-tasks me-1"></i> Tugas Terbaru Anda</div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Tanggal Penugasan</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAssignments ?? [] as $history)
                                <tr>
                                    <td><a
                                            href="{{ route('dashboard.tasks.show', $history->id) }}">{{ $history->order->order_number }}</a>
                                    </td>
                                    <td>{{ $history->order->name }}</td>
                                    <td>{{ $history->created_at->format('d M Y') }}</td>
                                    <td class="text-center"><span
                                            class="badge bg-info text-dark">{{ ucfirst($history->status) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada tugas terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @elseif (auth()->user()->role == 'owner')
            {{-- =================================================================== --}}
            {{-- ======================= TAMPILAN UNTUK OWNER ======================= --}}
            {{-- =================================================================== --}}
            <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
            <p>Berikut adalah ringkasan dashboard Anda:</p>
            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-primary text-white mb-4">
                        <div class="card-body">
                            <h5 class="text-white">Total Pendapatan</h5>
                            <h3 class="text-white">Rp{{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-success text-white mb-4">
                        <div class="card-body">
                            <h5>Total Pesanan</h5>
                            <h3>{{ $orderCount ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-warning text-white mb-4">
                        <div class="card-body">
                            <h5>Jumlah Produk</h5>
                            <h3>{{ $productCount ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-chart-bar me-1"></i>
                            Grafik Pesanan Bulanan
                        </div>
                        <div class="card-body">
                            <div id="monthlyOrdersChart"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-receipt me-1"></i> Pesanan Terbaru</div>
                <div class="card-body"> 
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestOrders ?? [] as $order)
                                <tr>
                                    <td>{{ $order->order_number }}
                                    </td>
                                    <td>{{ $order->name }}</td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="text-end">Rp{{ number_format($order->total_price) }}</td>
                                    <td class="text-center"><span
                                            class="badge bg-info text-dark">{{ ucfirst($order->status) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada pesanan terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
        @else
            {{-- =================================================================== --}}
            {{-- ======================= TAMPILAN UNTUK USER ======================== --}}
            {{-- =================================================================== --}}
            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-primary text-white mb-4">
                        <div class="card-body">
                            <h5>Pesanan Aktif</h5>
                            <h3>{{ $pendingOrders ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-success text-white mb-4">
                        <div class="card-body">
                            <h5>Pesanan Selesai</h5>
                            <h3>{{ $completedOrders ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card bg-secondary text-white mb-4">
                        <div class="card-body">
                            <h5>Total Pesanan</h5>
                            <h3>{{ $orderCount ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header"><i class="fas fa-receipt me-1"></i> Pesanan Terbaru Anda</div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Tanggal</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders ?? [] as $order)
                                <tr>
                                    <td><a
                                            href="{{ route('account.orders.show', $order->id) }}">{{ $order->order_number }}</a>
                                    </td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="text-end">Rp{{ number_format($order->total_price) }}</td>
                                    <td class="text-center"><span
                                            class="badge bg-info text-dark">{{ ucfirst($order->status) }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Anda belum pernah melakukan pesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
