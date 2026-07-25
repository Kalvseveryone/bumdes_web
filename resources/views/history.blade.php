@extends('layouts.app')

@section('title', 'Riwayat Sensor - IoT Monitoring Jamur')
@section('header_title', 'Riwayat Data Sensor IoT')

@section('content')

<div class="card-custom">
    <!-- Header & Filter Toolbar -->
    <div class="card-header flex-column flex-md-row gap-3 align-items-md-center">
        <h6 class="card-title mb-0">
            <i class="bi bi-clock-history text-success"></i>
            Log Pemantauan Sensor Supabase
        </h6>

        <!-- Action Tools -->
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak Log
            </button>
            <button class="btn btn-sm btn-success rounded-pill px-3" onclick="exportToCSV()">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor CSV
            </button>
        </div>
    </div>

    <div class="card-body p-4 border-bottom bg-light bg-opacity-50">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('history') }}" id="filter-form" class="row g-3">
            <!-- Search Box -->
            <div class="col-12 col-md-4">
                <label class="form-label text-muted small fw-semibold">Pencarian Keyword</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" 
                           placeholder="Cari ID, Suhu, Status, atau Waktu..." 
                           value="{{ request('search', $search) }}" onchange="this.form.submit()">
                </div>
            </div>

            <!-- Status Filter -->
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label text-muted small fw-semibold">Filter Status</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Ideal" {{ request('status', $status) == 'Ideal' ? 'selected' : '' }}>Ideal</option>
                    <option value="Menyiram" {{ request('status', $status) == 'Menyiram' ? 'selected' : '' }}>Menyiram (Aktif)</option>
                    <option value="Suhu Tinggi" {{ request('status', $status) == 'Suhu Tinggi' ? 'selected' : '' }}>Suhu Tinggi</option>
                </select>
            </div>

            <!-- Sort By -->
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label text-muted small fw-semibold">Pengurutan</label>
                <select name="sort_by" class="form-select" onchange="this.form.submit()">
                    <option value="created_at" {{ request('sort_by', $sortBy) == 'created_at' ? 'selected' : '' }}>Waktu (Terbaru)</option>
                    <option value="temperature" {{ request('sort_by', $sortBy) == 'temperature' ? 'selected' : '' }}>Suhu (Nilai)</option>
                    <option value="humidity" {{ request('sort_by', $sortBy) == 'humidity' ? 'selected' : '' }}>Kelembapan (Nilai)</option>
                </select>
            </div>

            <!-- Items Per Page -->
            <div class="col-12 col-md-2">
                <label class="form-label text-muted small fw-semibold">Per Halaman</label>
                <select name="per_page" class="form-select" onchange="this.form.submit()">
                    <option value="10" {{ request('per_page', $paginatedResult['per_page']) == 10 ? 'selected' : '' }}>10 Data</option>
                    <option value="25" {{ request('per_page', $paginatedResult['per_page']) == 25 ? 'selected' : '' }}>25 Data</option>
                    <option value="50" {{ request('per_page', $paginatedResult['per_page']) == 50 ? 'selected' : '' }}>50 Data</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="sensor-history-table">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">No</th>
                        <th>ID Perangkat</th>
                        <th>Suhu (°C)</th>
                        <th>Kelembapan (%)</th>
                        <th>Status Penyiraman</th>
                        <th>Timestamp (WIB)</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paginatedResult['data'] as $index => $row)
                        <tr>
                            <td class="ps-4 text-muted fw-semibold" style="font-size: 0.85rem;">
                                {{ $paginatedResult['from'] + $index }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="badge bg-success bg-opacity-10 text-success p-2 rounded-3">
                                        <i class="bi bi-cpu fs-6"></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark d-block">{{ $row['device_id'] }}</span>
                                        <small class="text-muted">ESP32 Module</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-danger fs-6">{{ $row['temperature'] }} °C</span>
                            </td>
                            <td>
                                <span class="fw-bold text-primary fs-6">{{ $row['humidity'] }} %</span>
                            </td>
                            <td>
                                <span class="badge {{ $row['status_badge'] }} rounded-pill px-3 py-1 fw-semibold">
                                    {{ $row['status'] }}
                                </span>
                            </td>
                            <td>
                                <div>
                                    <span class="d-block text-dark font-monospace" style="font-size: 0.88rem;">
                                        {{ $row['formatted_time'] }}
                                    </span>
                                    <small class="text-muted" style="font-size: 0.75rem;">
                                        <i class="bi bi-clock me-1"></i> {{ $row['relative_time'] }}
                                    </small>
                                </div>
                            </td>
                            <td class="pe-4 text-end">
                                <button class="btn btn-sm btn-light border" onclick="showDetailModal({{ json_encode($row) }})" title="Detail Data">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                                    <h5>Tidak ada data sensor ditemukan</h5>
                                    <p class="small mb-0">Coba ubah kata kunci pencarian atau filter yang digunakan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination Footer -->
    <div class="card-footer bg-transparent border-top p-3 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
        <div class="text-muted small">
            Menampilkan <span class="fw-bold text-dark">{{ $paginatedResult['from'] }}</span> 
            sampai <span class="fw-bold text-dark">{{ $paginatedResult['to'] }}</span> 
            dari <span class="fw-bold text-dark">{{ $paginatedResult['total'] }}</span> entri data
        </div>

        @if($paginatedResult['last_page'] > 1)
            <nav aria-label="Navigasi Halaman Log">
                <ul class="pagination pagination-sm mb-0">
                    <!-- Prev Page -->
                    <li class="page-item {{ $paginatedResult['current_page'] == 1 ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ route('history', array_merge(request()->query(), ['page' => $paginatedResult['current_page'] - 1])) }}">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>

                    <!-- Page Numbers -->
                    @for($p = 1; $p <= $paginatedResult['last_page']; $p++)
                        @if($p == 1 || $p == $paginatedResult['last_page'] || abs($p - $paginatedResult['current_page']) <= 2)
                            <li class="page-item {{ $p == $paginatedResult['current_page'] ? 'active' : '' }}">
                                <a class="page-link" href="{{ route('history', array_merge(request()->query(), ['page' => $p])) }}">
                                    {{ $p }}
                                </a>
                            </li>
                        @elseif($p == 2 || $p == $paginatedResult['last_page'] - 1)
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        @endif
                    @endfor

                    <!-- Next Page -->
                    <li class="page-item {{ $paginatedResult['current_page'] == $paginatedResult['last_page'] ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ route('history', array_merge(request()->query(), ['page' => $paginatedResult['current_page'] + 1])) }}">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        @endif
    </div>
</div>

<!-- Modal Detail Sensor Row -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="detailModalLabel">
                    <i class="bi bi-cpu text-success me-2"></i> Detail Telemetri Sensor ESP32
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="modal-detail-body">
                <!-- Injected via JavaScript -->
            </div>
            <div class="modal-footer border-top bg-light rounded-bottom-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Show Modal Detail
    function showDetailModal(row) {
        const modalBody = document.getElementById('modal-detail-body');
        modalBody.innerHTML = `
            <div class="list-group list-group-flush">
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="text-muted"><i class="bi bi-hash me-2"></i> Record ID</span>
                    <span class="fw-bold text-dark">${row.id}</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="text-muted"><i class="bi bi-cpu me-2"></i> Device Identifier</span>
                    <span class="badge bg-dark">${row.device_id}</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="text-muted"><i class="bi bi-thermometer-half me-2 text-danger"></i> Suhu Kumbung</span>
                    <span class="fw-bold fs-5 text-danger">${row.temperature} °C</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="text-muted"><i class="bi bi-droplet-half me-2 text-primary"></i> Kelembapan Udara</span>
                    <span class="fw-bold fs-5 text-primary">${row.humidity} %</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="text-muted"><i class="bi bi-activity me-2"></i> Status Penyiraman</span>
                    <span class="badge ${row.status_badge} px-3 py-2 fs-6 rounded-pill">${row.status}</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="text-muted"><i class="bi bi-clock me-2"></i> Waktu Pengiriman</span>
                    <span class="font-monospace text-dark fw-semibold">${row.formatted_time}</span>
                </div>
            </div>
        `;
        const modal = new bootstrap.Modal(document.getElementById('detailModal'));
        modal.show();
    }

    // Export Table Data to CSV
    function exportToCSV() {
        const rows = @json($paginatedResult['data']);
        if (!rows || rows.length === 0) {
            alert('Tidak ada data untuk diekspor.');
            return;
        }

        let csvContent = "data:text/csv;charset=utf-8,";
        csvContent += "ID,Device_ID,Suhu_C,Kelembapan_Percent,Status,Formatted_Time\n";

        rows.forEach(r => {
            const line = `${r.id},"${r.device_id}",${r.temperature},${r.humidity},"${r.status}","${r.formatted_time}"`;
            csvContent += line + "\n";
        });

        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", `log_sensor_jamur_${Date.now()}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
@endsection
