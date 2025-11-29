@extends('layouts.app')

@section('title', 'Monitoring Wilayah - Petugas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-map-marked-alt me-2"></i>
                        Monitoring Wilayah {{ auth()->user()->alamat_desa ?? 'Semua Wilayah' }}
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Statistik Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-card-icon bg-primary">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="stat-card-body">
                                    <h3 class="stat-card-title">{{ $statsByType->sum('total') }}</h3>
                                    <p class="stat-card-text">Total Bantuan</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-card-icon bg-success">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="stat-card-body">
                                    <h3 class="stat-card-title">{{ $statsByStatus->where('status', 'Dikirim')->first()->total ?? 0 }}</h3>
                                    <p class="stat-card-text">Bantuan Dikirim</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-card-icon bg-warning">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="stat-card-body">
                                    <h3 class="stat-card-title">{{ $statsByStatus->where('status', 'Diproses')->first()->total ?? 0 }}</h3>
                                    <p class="stat-card-text">Sedang Diproses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <div class="stat-card-icon bg-danger">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                                <div class="stat-card-body">
                                    <h3 class="stat-card-title">{{ $statsByStatus->where('status', 'Ditolak')->first()->total ?? 0 }}</h3>
                                    <p class="stat-card-text">Bantuan Ditolak</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Distribusi Jenis Bantuan</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="bantuanTypeChart" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Status Bantuan</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="bantuanStatusChart" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bantuan Table -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Daftar Bantuan Wilayah</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Petani</th>
                                            <th>Jenis Bantuan</th>
                                            <th>Jumlah</th>
                                            <th>Status</th>
                                            <th>Tanggal Pengajuan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($bantuans as $bantuan)
                                        <tr>
                                            <td>{{ $bantuan->id }}</td>
                                            <td>{{ $bantuan->user->name }}</td>
                                            <td>{{ $bantuan->jenis_bantuan }}</td>
                                            <td>{{ $bantuan->jumlah }}</td>
                                            <td>
                                                <span class="badge
                                                    @if($bantuan->status == 'Diproses') bg-warning
                                                    @elseif($bantuan->status == 'Dikirim') bg-success
                                                    @elseif($bantuan->status == 'Ditolak') bg-danger
                                                    @else bg-secondary
                                                    @endif">
                                                    {{ $bantuan->status }}
                                                </span>
                                            </td>
                                            <td>{{ $bantuan->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="{{ route('petugas.bantuan.show', $bantuan->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada data bantuan</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            @if($bantuans->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $bantuans->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart untuk jenis bantuan
    const bantuanTypeCtx = document.getElementById('bantuanTypeChart');
    if (bantuanTypeCtx) {
        new Chart(bantuanTypeCtx, {
            type: 'pie',
            data: {
                labels: [
                    @foreach($statsByType as $stat)
                        '{{ $stat->jenis_bantuan }}',
                    @endforeach
                ],
                datasets: [{
                    data: [
                        @foreach($statsByType as $stat)
                            {{ $stat->total }},
                        @endforeach
                    ],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 205, 86, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(153, 102, 255, 0.8)',
                    ],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    }

    // Chart untuk status bantuan
    const bantuanStatusCtx = document.getElementById('bantuanStatusChart');
    if (bantuanStatusCtx) {
        new Chart(bantuanStatusCtx, {
            type: 'doughnut',
            data: {
                labels: [
                    @foreach($statsByStatus as $stat)
                        '{{ $stat->status }}',
                    @endforeach
                ],
                datasets: [{
                    data: [
                        @foreach($statsByStatus as $stat)
                            {{ $stat->total }},
                        @endforeach
                    ],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 205, 86, 0.8)',
                        'rgba(153, 102, 255, 0.8)',
                    ],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    }
});
</script>
@endsection
