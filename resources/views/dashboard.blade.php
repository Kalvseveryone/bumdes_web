@extends('layouts.app')

@section('title', 'Dashboard Monitoring IoT Jamur')
@section('header_title', 'Dashboard Utama Kumbung Jamur')

@section('content')

<!-- 4 Summary Info Cards -->
<div class="row g-3 mb-4">
    <!-- Card 1: Temperature -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Suhu Saat Ini</span>
                <div class="stat-icon-wrapper stat-icon-temp">
                    <i class="bi bi-thermometer-half"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline justify-content-between">
                <div class="stat-value text-danger" id="card-temp">
                    {{ number_format($latestData['temperature'] ?? 26.0, 1) }} <span class="fs-4 fw-normal">°C</span>
                </div>
                <div class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1" style="font-size: 0.75rem;" id="temp-status">
                    Target: 24 - 28°C
                </div>
            </div>
            <div class="progress mt-3" style="height: 5px;">
                <div class="progress-bar bg-danger" id="temp-bar" role="progressbar" style="width: {{ min(100, max(0, (($latestData['temperature'] ?? 25) / 50) * 100)) }}%;"></div>
            </div>
        </div>
    </div>

    <!-- Card 2: Humidity -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Kelembapan Saat Ini</span>
                <div class="stat-icon-wrapper stat-icon-humidity">
                    <i class="bi bi-droplet-half"></i>
                </div>
            </div>
            <div class="d-flex align-items-baseline justify-content-between">
                <div class="stat-value text-primary" id="card-humidity">
                    {{ number_format($latestData['humidity'] ?? 80.0, 1) }} <span class="fs-4 fw-normal">%</span>
                </div>
                <div class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1" style="font-size: 0.75rem;" id="humidity-status">
                    Target: 75 - 90%
                </div>
            </div>
            <div class="progress mt-3" style="height: 5px;">
                <div class="progress-bar bg-primary" id="humidity-bar" role="progressbar" style="width: {{ min(100, max(0, $latestData['humidity'] ?? 80)) }}%;"></div>
            </div>
        </div>
    </div>

    <!-- Card 3: Irrigation Status -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Status Penyiraman</span>
                <div class="stat-icon-wrapper stat-icon-status">
                    <i class="bi bi-water"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="badge {{ $latestData['status_badge'] ?? 'bg-success' }} fs-6 px-3 py-2 rounded-pill shadow-sm" id="card-status">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ $latestData['status'] ?? 'Ideal' }}
                    </span>
                </div>
                <small class="text-muted" style="font-size: 0.78rem;" id="status-desc">Pompa Otomatis</small>
            </div>
            <div class="mt-3 pt-1 border-top d-flex justify-content-between text-muted" style="font-size: 0.78rem;">
                <span>Mode: Otomatis ESP32</span>
                <span class="text-success fw-semibold" id="device-id">{{ $latestData['device_id'] ?? 'ESP32-JAMUR-01' }}</span>
            </div>
        </div>
    </div>

    <!-- Card 4: Last Updated Time -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="stat-label">Pembaruan Terakhir</span>
                <div class="stat-icon-wrapper stat-icon-time">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
            <div>
                <div class="fw-bold fs-5 text-dark" id="card-time-short">
                    {{ $latestData['time_short'] ?? now()->format('H:i:s') }}
                </div>
                <small class="text-muted d-block text-truncate" style="font-size: 0.78rem;" id="card-time-full">
                    {{ $latestData['formatted_time'] ?? now()->format('d M Y H:i:s') }}
                </small>
            </div>
            <div class="mt-2 pt-1 border-top d-flex align-items-center justify-content-between text-muted" style="font-size: 0.75rem;">
                <span><i class="bi bi-sync"></i> Sync Polling</span>
                <span class="text-primary fw-semibold" id="relative-time">{{ $latestData['relative_time'] ?? 'baru saja' }}</span>
            </div>
        </div>
    </div>
</div>

<!-- 2 Interactive Charts Row -->
<div class="row g-3 mb-4">
    <!-- Chart 1: Temperature Chart -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 mb-0">
            <div class="card-header">
                <h6 class="card-title">
                    <i class="bi bi-graph-up-arrow text-danger"></i>
                    Riwayat Suhu (°C) - 50 Data Terakhir
                </h6>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-sliders me-1"></i> Opsi
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-menu-item dropdown-item" href="#" onclick="resetZoomChart(tempChart)">Reset Zoom</a></li>
                        <li><a class="dropdown-menu-item dropdown-item" href="#" onclick="refreshDashboardData()">Refresh Data</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body p-3">
                <div style="height: 280px; position: relative;">
                    <canvas id="temperatureChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart 2: Humidity Chart -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 mb-0">
            <div class="card-header">
                <h6 class="card-title">
                    <i class="bi bi-water text-primary"></i>
                    Riwayat Kelembapan (%) - 50 Data Terakhir
                </h6>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-sliders me-1"></i> Opsi
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-menu-item dropdown-item" href="#" onclick="refreshDashboardData()">Refresh Data</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body p-3">
                <div style="height: 280px; position: relative;">
                    <canvas id="humidityChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Sensor Readings Table Preview -->
<div class="card-custom">
    <div class="card-header">
        <h6 class="card-title">
            <i class="bi bi-table text-success"></i>
            Tabel Data Sensor Terkini
        </h6>
        <a href="{{ route('history') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
            Lihat Semua Log <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="preview-table">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID Perangkat</th>
                        <th>Suhu (°C)</th>
                        <th>Kelembapan (%)</th>
                        <th>Status</th>
                        <th>Waktu Pembaruan</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    @forelse(array_slice($historyData, 0, 10) as $row)
                        <tr>
                            <td class="ps-4 fw-semibold text-secondary">
                                <i class="bi bi-cpu me-1 text-success"></i> {{ $row['device_id'] }}
                            </td>
                            <td>
                                <span class="fw-bold text-danger">{{ $row['temperature'] }} °C</span>
                            </td>
                            <td>
                                <span class="fw-bold text-primary">{{ $row['humidity'] }} %</span>
                            </td>
                            <td>
                                <span class="badge {{ $row['status_badge'] }} rounded-pill px-3 py-1">
                                    {{ $row['status'] }}
                                </span>
                            </td>
                            <td class="text-muted" style="font-size: 0.88rem;">
                                <i class="bi bi-clock me-1"></i> {{ $row['formatted_time'] }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada data sensor yang terekam.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Initial History Data from Server
    let historyRecords = @json($historyData);

    // Chart instances
    let tempChart = null;
    let humidityChart = null;

    // Countdown Timer variable
    let secondsLeft = 5;

    document.addEventListener('DOMContentLoaded', function () {
        initCharts();
        startAutoRefreshLoop();
    });

    // Initialize Chart.js Graphs
    function initCharts() {
        const labels = historyRecords.slice().reverse().map(item => item.time_short || item.formatted_time);
        const tempData = historyRecords.slice().reverse().map(item => item.temperature);
        const humidityData = historyRecords.slice().reverse().map(item => item.humidity);

        // Chart 1: Temperature
        const ctxTemp = document.getElementById('temperatureChart').getContext('2d');
        const gradientTemp = ctxTemp.createLinearGradient(0, 0, 0, 250);
        gradientTemp.addColorStop(0, 'rgba(220, 53, 69, 0.35)');
        gradientTemp.addColorStop(1, 'rgba(220, 53, 69, 0.01)');

        tempChart = new Chart(ctxTemp, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Suhu (°C)',
                    data: tempData,
                    borderColor: '#dc3545',
                    backgroundColor: gradientTemp,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#dc3545'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1b4332',
                        titleFont: { size: 13 },
                        bodyFont: { size: 14, weight: 'bold' },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return 'Suhu: ' + context.parsed.y + ' °C';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 }, maxTicksLimit: 10 }
                    },
                    y: {
                        grid: { color: 'rgba(0,0,0,0.04)' },
                        ticks: { font: { size: 11 }, callback: value => value + '°C' },
                        suggestedMin: 20,
                        suggestedMax: 35
                    }
                }
            }
        });

        // Chart 2: Humidity
        const ctxHum = document.getElementById('humidityChart').getContext('2d');
        const gradientHum = ctxHum.createLinearGradient(0, 0, 0, 250);
        gradientHum.addColorStop(0, 'rgba(13, 110, 253, 0.35)');
        gradientHum.addColorStop(1, 'rgba(13, 110, 253, 0.01)');

        humidityChart = new Chart(ctxHum, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Kelembapan (%)',
                    data: humidityData,
                    borderColor: '#0d6efd',
                    backgroundColor: gradientHum,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#0d6efd'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1b4332',
                        titleFont: { size: 13 },
                        bodyFont: { size: 14, weight: 'bold' },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return 'Kelembapan: ' + context.parsed.y + ' %';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 }, maxTicksLimit: 10 }
                    },
                    y: {
                        grid: { color: 'rgba(0,0,0,0.04)' },
                        ticks: { font: { size: 11 }, callback: value => value + '%' },
                        suggestedMin: 50,
                        suggestedMax: 100
                    }
                }
            }
        });
    }

    // Auto-Refresh 5s Interval Engine
    function startAutoRefreshLoop() {
        setInterval(() => {
            secondsLeft--;
            const timerEl = document.getElementById('countdown-timer');
            if (timerEl) {
                timerEl.textContent = `(${secondsLeft}s)`;
            }

            if (secondsLeft <= 0) {
                secondsLeft = 5;
                refreshDashboardData();
            }
        }, 1000);
    }

    // Fetch Latest Data & Update Cards, Charts, Table
    function refreshDashboardData() {
        // Fetch /api/latest
        fetch('{{ route("web.api.latest") }}')
            .then(res => res.json())
            .then(resData => {
                if (resData.success && resData.data) {
                    updateCards(resData.data);
                }
            })
            .catch(err => console.error('Error fetching latest sensor data:', err));

        // Fetch /api/history
        fetch('{{ route("web.api.history") }}?limit=50')
            .then(res => res.json())
            .then(resData => {
                if (resData.success && resData.data) {
                    updateChartsAndTable(resData.data);
                }
            })
            .catch(err => console.error('Error fetching sensor history:', err));
    }

    // Update 4 Summary Cards UI
    function updateCards(data) {
        // Temp Card
        const tempEl = document.getElementById('card-temp');
        if (tempEl) {
            tempEl.innerHTML = `${parseFloat(data.temperature).toFixed(1)} <span class="fs-4 fw-normal">°C</span>`;
        }
        const tempBar = document.getElementById('temp-bar');
        if (tempBar) {
            tempBar.style.width = Math.min(100, Math.max(0, (data.temperature / 50) * 100)) + '%';
        }

        // Humidity Card
        const humEl = document.getElementById('card-humidity');
        if (humEl) {
            humEl.innerHTML = `${parseFloat(data.humidity).toFixed(1)} <span class="fs-4 fw-normal">%</span>`;
        }
        const humBar = document.getElementById('humidity-bar');
        if (humBar) {
            humBar.style.width = Math.min(100, Math.max(0, data.humidity)) + '%';
        }

        // Status Card
        const statusEl = document.getElementById('card-status');
        if (statusEl) {
            statusEl.className = `badge ${data.status_badge || 'bg-success'} fs-6 px-3 py-2 rounded-pill shadow-sm`;
            statusEl.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i> ${data.status}`;
        }
        const deviceEl = document.getElementById('device-id');
        if (deviceEl) {
            deviceEl.textContent = data.device_id;
        }

        // Time Card
        const timeShortEl = document.getElementById('card-time-short');
        if (timeShortEl) timeShortEl.textContent = data.time_short;

        const timeFullEl = document.getElementById('card-time-full');
        if (timeFullEl) timeFullEl.textContent = data.formatted_time;

        const relativeEl = document.getElementById('relative-time');
        if (relativeEl) relativeEl.textContent = data.relative_time;
    }

    // Update Chart.js Datasets & Table Preview UI
    function updateChartsAndTable(history) {
        if (!history || history.length === 0) return;

        const reversed = history.slice().reverse();
        const labels = reversed.map(item => item.time_short || item.formatted_time);
        const tempData = reversed.map(item => item.temperature);
        const humidityData = reversed.map(item => item.humidity);

        // Update Temperature Chart
        if (tempChart) {
            tempChart.data.labels = labels;
            tempChart.data.datasets[0].data = tempData;
            tempChart.update('none'); // Update without full redraw animation
        }

        // Update Humidity Chart
        if (humidityChart) {
            humidityChart.data.labels = labels;
            humidityChart.data.datasets[0].data = humidityData;
            humidityChart.update('none');
        }

        // Update Table Body Preview (Top 10)
        const tableBody = document.getElementById('table-body');
        if (tableBody) {
            const top10 = history.slice(0, 10);
            let html = '';
            top10.forEach(row => {
                html += `
                    <tr>
                        <td class="ps-4 fw-semibold text-secondary">
                            <i class="bi bi-cpu me-1 text-success"></i> ${row.device_id}
                        </td>
                        <td>
                            <span class="fw-bold text-danger">${row.temperature} °C</span>
                        </td>
                        <td>
                            <span class="fw-bold text-primary">${row.humidity} %</span>
                        </td>
                        <td>
                            <span class="badge ${row.status_badge} rounded-pill px-3 py-1">
                                ${row.status}
                            </span>
                        </td>
                        <td class="text-muted" style="font-size: 0.88rem;">
                            <i class="bi bi-clock me-1"></i> ${row.formatted_time}
                        </td>
                    </tr>
                `;
            });
            tableBody.innerHTML = html;
        }
    }
</script>
@endsection
