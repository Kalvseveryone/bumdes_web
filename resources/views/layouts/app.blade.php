<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Monitoring IoT Penyiraman Jamur') - Smart Farm</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --primary-dark: #1b4332;
            --primary-medium: #2d6a4f;
            --primary-brand: #40916c;
            --primary-accent: #52b788;
            --primary-light: #d8f3dc;
            --bg-body: #f4f7f5;
            --card-bg: #ffffff;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #133023 0%, #1b4332 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 20px rgba(0,0,0,0.08);
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #52b788 0%, #74c69d 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1b4332;
            font-size: 1.4rem;
            box-shadow: 0 4px 12px rgba(82, 183, 136, 0.3);
        }

        .sidebar-brand-text h5 {
            color: #ffffff;
            font-weight: 700;
            margin: 0;
            font-size: 1.05rem;
            letter-spacing: -0.2px;
        }

        .sidebar-brand-text span {
            color: var(--primary-accent);
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            padding: 1.25rem 0.85rem;
            list-style: none;
            margin: 0;
        }

        .sidebar-heading {
            color: rgba(255, 255, 255, 0.45);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0.75rem 0.85rem 0.35rem;
        }

        .nav-item {
            margin-bottom: 0.35rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.75);
            padding: 0.75rem 1rem;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            font-weight: 500;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }

        .nav-link i {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.6);
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        .nav-link:hover i {
            color: var(--primary-accent);
        }

        .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg, var(--primary-brand) 0%, var(--primary-medium) 100%);
            box-shadow: 0 4px 12px rgba(45, 106, 79, 0.4);
            font-weight: 600;
        }

        .nav-link.active i {
            color: var(--primary-light);
        }

        /* Content Area */
        #main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        /* Top Navbar */
        .top-navbar {
            background-color: var(--card-bg);
            padding: 1rem 1.75rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 990;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        .live-status-pill {
            background: #e8f5e9;
            border: 1px solid #c8e6c9;
            color: #1b5e20;
            padding: 0.4rem 0.9rem;
            border-radius: 50rem;
            font-size: 0.82rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .pulse-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background-color: #2e7d32;
            display: inline-block;
            box-shadow: 0 0 0 0 rgba(46, 125, 50, 0.7);
            animation: pulse-green 2s infinite;
        }

        @keyframes pulse-green {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(46, 125, 50, 0.7);
            }
            70% {
                transform: scale(1);
                box-shadow: 0 0 0 8px rgba(46, 125, 50, 0);
            }
            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(46, 125, 50, 0);
            }
        }

        /* Cards & Layout */
        .content-body {
            padding: 1.75rem;
            flex: 1;
        }

        .stat-card {
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 1.35rem 1.5rem;
            border: 1px solid rgba(0,0,0,0.04);
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        }

        .stat-icon-wrapper {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-icon-temp {
            background: #ffebee;
            color: #d32f2f;
        }

        .stat-icon-humidity {
            background: #e3f2fd;
            color: #0288d1;
        }

        .stat-icon-status {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .stat-icon-time {
            background: #f3e5f5;
            color: #7b1fa2;
        }

        .stat-value {
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.35rem;
        }

        .card-custom {
            background-color: var(--card-bg);
            border-radius: 16px;
            border: 1px solid rgba(0,0,0,0.04);
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
            margin-bottom: 1.5rem;
        }

        .card-custom .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.2rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-custom .card-title {
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        /* Footer */
        footer {
            background-color: var(--card-bg);
            padding: 1rem 1.75rem;
            border-top: 1px solid rgba(0,0,0,0.05);
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        /* Toast floating container */
        #toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1100;
        }

        /* Responsive toggle */
        @media (max-width: 991.98px) {
            #sidebar {
                margin-left: calc(var(--sidebar-width) * -1);
            }
            #sidebar.show {
                margin-left: 0;
            }
            #main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="bi bi-flower1"></i>
            </div>
            <div class="sidebar-brand-text">
                <h5>BUMDes Jamur</h5>
                <span>IoT Smart Farm</span>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li class="sidebar-heading">Menu Utama</li>
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard IoT</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('history') }}" class="nav-link {{ request()->routeIs('history') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Sensor</span>
                </a>
            </li>

            <li class="sidebar-heading">Status Sistem</li>
            <li class="p-3">
                <div class="p-3 rounded-3 bg-dark bg-opacity-25 border border-light border-opacity-10 text-light" style="font-size: 0.82rem;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-white-50"><i class="bi bi-cpu me-1"></i> Perangkat</span>
                        <span class="badge bg-success">ESP32-01</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-white-50"><i class="bi bi-database me-1"></i> Backend</span>
                        <span class="badge {{ $isConfigured ? 'bg-primary' : 'bg-warning text-dark' }}">
                            {{ $isConfigured ? 'Supabase REST' : 'Simulasi/Demo' }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-white-50"><i class="bi bi-table me-1"></i> Sumber Data</span>
                        <span class="badge {{ ($dataSource ?? 'simulasi') === 'supabase' ? 'bg-success' : 'bg-warning text-dark' }}" id="sidebar-datasource">
                            {{ ($dataSource ?? 'simulasi') === 'supabase' ? 'Real ESP32' : 'Simulasi' }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="text-white-50"><i class="bi bi-arrow-repeat me-1"></i> Auto Refresh</span>
                        <span class="fw-bold text-success">5 Detik</span>
                    </div>
                </div>
            </li>
        </ul>
    </aside>

    <!-- Main Wrapper -->
    <div id="main-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none border" id="sidebar-toggle">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h5 class="mb-0 fw-bold" style="font-size: 1.15rem; color: var(--primary-dark);">
                        @yield('header_title', 'Monitoring Penyiraman Jamur')
                    </h5>
                    <small class="text-muted">Sistem Otomasi Microclimate Kumbung Jamur Tiram</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <!-- Status Pill -->
                <div class="live-status-pill d-none d-sm-flex">
                    <span class="pulse-dot"></span>
                    <span>Live Monitoring</span>
                    <span class="text-muted ms-1" style="font-size: 0.75rem;" id="countdown-timer">(5s)</span>
                </div>

                <!-- Simulation Trigger Button -->
                <button class="btn btn-sm btn-outline-success rounded-pill px-3 d-flex align-items-center gap-1 shadow-sm" onclick="triggerSimulation()" title="Kirim Data Sensor Baru (ESP32 Test)">
                    <i class="bi bi-broadcast"></i>
                    <span class="d-none d-md-inline">Simulasi ESP32</span>
                </button>
            </div>
        </header>

        <!-- Main Body -->
        <main class="content-body">
            @if(!$isConfigured)
                <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
                        <div>
                            <strong>Mode Demo Aktif:</strong> <code>SUPABASE_URL</code> atau <code>SUPABASE_KEY</code> belum dikonfigurasi di file <code>.env</code>. Data yang ditampilkan adalah <strong>simulasi otomatis</strong>. Masukkan kredensial Supabase Anda untuk menghubungkan ESP32 asli.
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @elseif(($dataSource ?? 'simulasi') === 'simulasi')
                <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle-fill fs-4 text-info"></i>
                        <div>
                            <strong>Supabase Terhubung — Tabel Masih Kosong:</strong>
                            Koneksi ke Supabase berhasil, namun tabel <code>sensor_temperature</code> belum memiliki data.
                            Data yang ditampilkan saat ini adalah <strong>simulasi sementara</strong>.
                            Jalankan SQL seed di Supabase SQL Editor atau hubungkan ESP32 untuk mulai merekam data nyata.
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="d-flex flex-wrap justify-content-between align-items-center">
            <div>
                &copy; {{ date('Y') }} <strong>IoT Monitoring Jamur</strong> &bull; Laravel 12 &amp; Supabase REST API
            </div>
            <div>
                <span class="badge bg-light text-secondary border">Status: Active 5s Poll</span>
            </div>
        </footer>
    </div>

    <!-- Toast Notifications -->
    <div id="toast-container"></div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar Toggle for Mobile
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
            });
        }

        // Global Toast Notification Helper
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toastId = 'toast-' + Date.now();
            const bgClass = type === 'success' ? 'bg-success text-white' : (type === 'danger' ? 'bg-danger text-white' : 'bg-dark text-white');

            const toastHtml = `
                <div id="${toastId}" class="toast align-items-center ${bgClass} border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle-fill"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', toastHtml);
            const toastElement = document.getElementById(toastId);
            const bsToast = new bootstrap.Toast(toastElement, { delay: 4000 });
            bsToast.show();
            toastElement.addEventListener('hidden.bs.toast', () => toastElement.remove());
        }

        // Trigger ESP32 Data Simulation via /api/simulate
        function triggerSimulation() {
            fetch('{{ route("web.api.simulate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast('Data sensor baru dari ESP32 berhasil dikirim!', 'success');
                    if (typeof refreshDashboardData === 'function') {
                        refreshDashboardData();
                    }
                } else {
                    showToast(data.message || 'Gagal mengirim simulasi', 'danger');
                }
            })
            .catch(err => {
                showToast('Error koneksi simulasi', 'danger');
            });
        }
    </script>
    @yield('scripts')
</body>
</html>
