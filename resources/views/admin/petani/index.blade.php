@extends('layouts.app')

@section('title', 'Kelola Petani - Sistem Pertanian Toba')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-modern.css') }}">
<style>
    /* Page-specific modern styles */
    .page-header-modern {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 20px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 20px 40px rgba(16, 185, 129, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .page-header-modern::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    

    
    .table-modern-wrapper {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        overflow: hidden;
    }
    
    .table-modern thead {
        background: linear-gradient(to right, #f9fafb, #f3f4f6);
    }
    
    .table-modern thead th {
        color: #374151;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 1.25rem 1.5rem;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .table-modern tbody td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }
    
    .table-modern tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-modern tbody tr:hover {
        background: #f9fafb;
    }
    
    .avatar-modern-table {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: white;
        font-size: 1.125rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3);
    }
    
    .badge-verified {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }
    
    .badge-pending {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }
    
    .action-btn-group {
        display: flex;
        gap: 0.5rem;
    }
    
    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        color: white;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    
    .action-btn-info {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }
    
    .action-btn-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
    
    .action-btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }
    
    .action-btn:hover {
        opacity: 0.8;
    }
    

    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }
    
    .empty-state-icon {
        width: 120px;
        height: 120px;
        margin: 0 auto 2rem;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: #9ca3af;
    }
    
    /* Welcome Icon Styling - Simplified */
    .welcome-icon {
        width: 48px;
        height: 48px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        flex-shrink: 0;
    }

    .welcome-icon i {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        font-size: 1.5rem !important;
        color: white !important;
    }

    /* Simple Pagination Styling */
    .pagination-simple {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 0;
        list-style: none;
        flex-wrap: wrap;
    }

    .pagination-simple .page-item {
        margin: 0;
    }

    .pagination-simple .page-link {
        min-width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        color: #10b981;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s ease;
        background: white;
    }

    .pagination-simple .page-link:hover {
        background: #10b981;
        color: white;
        border-color: #10b981;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
    }

    .pagination-simple .page-item.active .page-link {
        background: #10b981;
        color: white;
        border-color: #10b981;
    }

    .pagination-simple .page-item.disabled .page-link {
        background: #f3f4f6;
        color: #9ca3af;
        border-color: #e5e7eb;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .pagination-simple .page-item.disabled .page-link:hover {
        transform: none;
        box-shadow: none;
        background: #f3f4f6;
    }

</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header-modern">
        <div class="row align-items-center position-relative">
            <div class="col-12">
                <div>
                    <h1 class="mb-2" style="font-size: 2rem; font-weight: 800;">
                        Manajemen Petani
                    </h1>
                    <p class="mb-0" style="font-size: 1rem; opacity: 0.95;">
                        Kelola dan monitoring akun petani dalam sistem
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert-modern alert-modern-success mb-4 animate-fade-in">
            <i class="fas fa-check-circle"></i>
            <div>
                <div class="fw-bold">Berhasil!</div>
                <small>{{ session('success') }}</small>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-modern alert-modern-danger mb-4 animate-fade-in">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <div class="fw-bold">Error!</div>
                <small>{{ session('error') }}</small>
            </div>
        </div>
    @endif
    
    @if(session('warning'))
        <div class="alert-modern alert-modern-warning mb-4 animate-fade-in">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <div class="fw-bold">Peringatan!</div>
                <small>{{ session('warning') }}</small>
            </div>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card-modern">
                <div class="stat-card-content">
                    <div class="stat-info">
                        <h6 class="stat-label">Total Petani</h6>
                        <h2 class="stat-value">{{ $petani->total() }}</h2>
                        <p class="stat-desc">
                            Terdaftar dalam sistem
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card-modern">
                <div class="stat-card-content">
                    <div class="stat-info">
                        <h6 class="stat-label">Terverifikasi</h6>
                        <h2 class="stat-value">{{ $petani->where('is_verified', true)->count() }}</h2>
                        <p class="stat-desc">
                            Petani verified
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card-modern">
                <div class="stat-card-content">
                    <div class="stat-info">
                        <h6 class="stat-label">Belum Verifikasi</h6>
                        <h2 class="stat-value">{{ $petani->where('is_verified', false)->count() }}</h2>
                        <p class="stat-desc">
                            Menunggu verifikasi
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="stat-card-modern">
                <div class="stat-card-content">
                    <div class="stat-info">
                        <h6 class="stat-label">Bulan Ini</h6>
                        <h2 class="stat-value">{{ \App\Models\User::where('role', 'petani')->whereMonth('created_at', now()->month)->count() }}</h2>
                        <p class="stat-desc">
                            Petani baru bergabung
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="table-modern-wrapper">
        @if($petani->count() > 0)
            <!-- Table Header with Search and Info -->
            <div class="d-flex justify-content-between align-items-center p-4" style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <div class="pagination-info-text">
                    Menampilkan <strong>{{ $petani->firstItem() }}</strong> - <strong>{{ $petani->lastItem() }}</strong>
                    dari <strong>{{ $petani->total() }}</strong> petani
                </div>
                <div class="d-flex align-items-center gap-4">
                    <div class="search-box-modern position-relative" style="width: 320px;">
                        <i class="fas fa-search position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%); color: #6b7280; z-index: 2;"></i>
                        <input type="text"
                               class="form-control ps-5"
                               id="searchInput"
                               placeholder="Cari nama, email, atau alamat petani..."
                               style="border: 2px solid #e5e7eb; border-radius: 10px; padding: 0.75rem 1rem; font-size: 0.9rem; transition: all 0.3s ease;">
                    </div>
                    <a href="{{ route('admin.petani.create') }}" class="btn-modern-success d-inline-flex align-items-center justify-content-center" style="padding: 0.75rem 1.25rem; font-size: 0.9rem; font-weight: 600; border-radius: 10px; gap: 0.5rem; white-space: nowrap;">
                        <i class="fas fa-plus-circle"></i>
                        <span>Tambah Petani Baru</span>
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-modern mb-0" id="petaniTable">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Petani</th>
                            <th width="15%">No. HP</th>
                            <th width="25%">Alamat</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($petani as $index => $p)
                            <tr>
                                <td>
                                    <div class="fw-bold text-gray-700">
                                        {{ $petani->firstItem() + $index }}
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($p->profile_picture)
                                            <img src="{{ asset('storage/' . $p->profile_picture) }}"
                                                 alt="{{ $p->name }}"
                                                 class="avatar-modern-table"
                                                 style="object-fit: cover;">
                                        @else
                                            <div class="avatar-modern-table">
                                                {{ strtoupper(substr($p->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-gray-900">{{ $p->name }}</div>
                                            <small class="text-gray-500">{{ $p->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($p->telepon)
                                        <span class="text-gray-700">{{ $p->telepon }}</span>
                                    @else
                                        <small class="text-gray-400">-</small>
                                    @endif
                                </td>
                                <td>
                                    @if($p->alamat_kecamatan || $p->alamat_desa)
                                        <div>
                                            <div class="text-gray-700">{{ $p->alamat_desa ?? '-' }}</div>
                                            <small class="text-gray-500">{{ $p->alamat_kecamatan ?? '-' }}</small>
                                        </div>
                                    @else
                                        <small class="text-gray-400">-</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-btn-group justify-content-center">
                                        <a href="{{ route('admin.petani.show', $p->id) }}"
                                           class="action-btn action-btn-info"
                                           data-bs-toggle="tooltip"
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.petani.edit', $p->id) }}"
                                           class="action-btn action-btn-warning"
                                           data-bs-toggle="tooltip"
                                           title="Edit Data">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button"
                                                class="action-btn action-btn-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteModal{{ $p->id }}"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $p->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="border-radius: 16px; border: none;">
                                        <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border-radius: 16px 16px 0 0;">
                                            <h5 class="modal-title fw-bold">
                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                Konfirmasi Hapus
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <p class="text-gray-700 mb-3">Apakah Anda yakin ingin menghapus petani:</p>
                                            <div class="alert-modern alert-modern-warning mb-3">
                                                <i class="fas fa-user"></i>
                                                <div>
                                                    <div class="fw-bold">{{ $p->name }}</div>
                                                    <small>{{ $p->email }}</small>
                                                </div>
                                            </div>
                                            <div class="alert-modern alert-modern-danger">
                                                <i class="fas fa-info-circle"></i>
                                                <div>
                                                    <div class="fw-bold">Peringatan!</div>
                                                    <small>Petani dengan data laporan/bantuan tidak dapat dihapus. Aksi ini tidak dapat dibatalkan!</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer" style="border-top: 1px solid #f3f4f6;">
                                            <button type="button" class="btn-modern-outline" data-bs-dismiss="modal">
                                                <i class="fas fa-times me-1"></i> Batal
                                            </button>
                                            <form action="{{ route('admin.petani.destroy', $p->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; padding: 0.75rem 1.5rem; border-radius: 12px; font-weight: 600;">
                                                    <i class="fas fa-trash me-1"></i> Ya, Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Simple Pagination -->
            @if($petani->hasPages())
            <div class="d-flex justify-content-center align-items-center p-3" style="background: #f9fafb; border-top: 1px solid #e5e7eb;">
                <nav aria-label="Petani pagination">
                    <ul class="pagination pagination-simple mb-0">
                        {{-- Previous Page Link --}}
                        @if ($petani->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">Sebelumnya</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $petani->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($petani->getUrlRange(1, $petani->lastPage()) as $page => $url)
                            @if ($page == $petani->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($petani->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $petani->nextPageUrl() }}" rel="next">Selanjutnya</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">Selanjutnya</span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif

        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h4 class="text-gray-900 fw-bold mb-2">Belum Ada Petani Terdaftar</h4>
                <p class="text-gray-500 mb-4">
                    Mulai tambahkan petani ke dalam sistem untuk memulai manajemen data pertanian
                </p>
                <a href="{{ route('admin.petani.create') }}" class="btn-modern-success">
                    <i class="fas fa-plus-circle me-2"></i>
                    Tambah Petani Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        filterTable(searchValue);
    });

    function filterTable(searchValue) {
        const table = document.getElementById('petaniTable');
        const rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const text = row.textContent.toLowerCase();
            const showRow = !searchValue || text.includes(searchValue);

            row.style.display = showRow ? '' : 'none';
        }
    }
</script>
@endpush
