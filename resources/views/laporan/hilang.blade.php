@extends('layout.app')

@section('title', 'Laporan Barang Hilang')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
@endsection

@section('content')
    <style>
        .d-flex.gap-2 {
            gap: 12px;
        }

        .btn-download {
            padding: 10px 20px;
            background-color: #22262f;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        }

        .stat-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
        }

        .stat-icon.warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #f59e0b;
        }

        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #1f2937;
            margin: 8px 0;
        }

        .stat-label {
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
        }

        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 24px;
            height: 400px;
        }

        .chart-wrapper {
            position: relative;
            height: 300px;
        }

        .chart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
        }

        .filter-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 24px;
        }

        .filter-row {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-label {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }

        .filter-select {
            padding: 8px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            min-width: 150px;
            transition: all 0.3s;
        }

        .filter-select:focus {
            outline: none;
            border-color: #22262f;
        }

        .btn-export {
            padding: 10px 20px;
            background-color: #22262f;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-export:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        #myTable thead {
            background-color: #1f2937 !important;
            color: #d1d5db !important;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9998;
            animation: fadeIn 0.3s;
        }

        .modal-container {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            z-index: 9999;
            min-width: 500px;
            animation: slideIn 0.3s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translate(-50%, -60%);
            }

            to {
                opacity: 1;
                transform: translate(-50%, -50%);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-title {
            font-size: 24px;
            font-weight: bold;
            color: #1f2937;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 28px;
            color: #9ca3af;
            cursor: pointer;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .modal-close:hover {
            background: #f3f4f6;
            color: #1f2937;
        }

        .modal-body {
            margin-bottom: 24px;
        }

        .modal-subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .download-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .download-option {
            padding: 16px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
        }

        .download-option:hover {
            border-color: #3b82f6;
            background: #eff6ff;
            transform: translateX(4px);
        }

        .download-option svg {
            flex-shrink: 0;
        }

        .option-content {
            flex: 1;
        }

        .option-title {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .option-description {
            font-size: 13px;
            color: #6b7280;
        }

        /* ===== PAGINATION ===== */

    /* Pagination Styles */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: white;
            border-top: 1px solid #e5e7eb;
        }

        .pagination-info {
            color: #6b7280;
            font-size: 14px;
        }

        .pagination-controls {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .pagination-btn {
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            background: white;
            color: #374151;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
        }

        .pagination-btn:hover:not(:disabled) {
            background: #f3f4f6;
            border-color: #d1d5db;
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination-btn.active {
            background: #282d38;
            color: white;
            border-color: #282d38;
        }

        .page-size-selector {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-size-selector select {
            padding: 6px 10px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
        }

        .page-size-selector label,
        .page-size-selector span {
            font-size: 14px;
            color: #6b7280;
        }

    </style>

    <div class="container-fluid px-4 py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="text-3xl font-bold" style="color: #1f2937;">Laporan Barang Hilang</h1>
                <p class="text-muted">Analisis dan statistik barang yang hilang</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn-download" onclick="downloadAllCharts()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="3" y1="9" x2="21" y2="9"></line>
                        <line x1="9" y1="21" x2="9" y2="9"></line>
                    </svg>
                    Download Charts
                </button>
                <button class="btn-export" onclick="exportToExcel()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    Generate Laporan
                </button>
            </div>
        </div>

        <!-- Filter -->
        <div class="filter-container">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label">Tahun:</label>
                    <select id="filter-tahun" class="filter-select" onchange="updateCharts()">
                        <option value="">Semua</option>
                        @for($year = date('Y'); $year >= date('Y') - 5; $year--)
                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Bulan:</label>
                    <select id="filter-bulan" class="filter-select" onchange="updateCharts()">
                        <option value="">Semua</option>
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div>
                            <div class="stat-label">Total Barang Yang Pernah Hilang</div>
                            <div class="stat-value" id="total-hilang">{{ $totalHilang }}</div>
                        </div>
                        <div class="stat-icon danger">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path
                                    d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
                                </path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Total keseluruhan barang yang dilaporkan hilang</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div>
                            <div class="stat-label">Belum Selesai</div>
                            <div class="stat-value" id="total-belum-selesai">{{ $belumSelesai }}</div>
                        </div>
                        <div class="stat-icon warning">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                    </div>
                    <p class="text-muted mb-0">Barang hilang yang belum ditemukan/diselesaikan</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Top Barang Chart -->
            <div class="col-md-6">
                <div class="chart-container">
                    <div class="chart-header">
                        <h3 class="chart-title">Barang Yang Sering Hilang</h3>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="chart-barang"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Karyawan Chart -->
            <div class="col-md-6">
                <div class="chart-container">
                    <div class="chart-header">
                        <h3 class="chart-title">Karyawan Sering Menghilang</h3>
                    </div>
                    <div class="chart-wrapper">
                        <canvas id="chart-karyawan"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="card shadow-sm" style="border: none; background-color: white; border-radius: 12px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="myTable" class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4 py-3" style="width: 80px;">No</th>
                                <th class="px-4 py-3 text-center">Nama Karyawan</th>
                                <th class="px-4 py-3 text-center">Barang</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3 text-center">Keterangan</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-center">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            @forelse ($hilang as $index => $row)
                                <tr style="text-align:center; border-bottom: 1px solid #e5e7eb;"
                                    data-tahun="{{ $row->pinjam ? date('Y', strtotime($row->pinjam->tgl_pinjam)) : '' }}"
                                    data-bulan="{{ $row->pinjam ? date('n', strtotime($row->pinjam->tgl_pinjam)) : '' }}">
                                    <td>{{ $hilang->firstItem() + $index }}</td>
                                    <td>{{ $row->karyawan->nama_karyawan ?? '-' }}</td>
                                    <td>{{ $row->barang->nama_barang ?? '-' }}</td>
                                    <td>{{ $row->jumlah }}</td>
                                    <td>{{ $row->keterangan ?? '-' }}</td>
                                    <td>
                                        @if($row->status == 'Belum')
                                            <span class="badge"
                                                style="background-color: #fbbf24; color: #78350f; padding: 6px 12px; border-radius: 12px;">Belum
                                                Selesai</span>
                                        @else
                                            <span class="badge"
                                                style="background-color: #10b981; color: white; padding: 6px 12px; border-radius: 12px;">Selesai</span>
                                        @endif
                                    </td>
                                    <td>{{ $row->pinjam ? date('d/m/Y', strtotime($row->pinjam->tgl_pinjam)) : '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <p class="text-muted mb-0">Tidak ada data barang hilang</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Custom Pagination -->
                <div class="pagination-container">
                    <div class="page-size-selector">
                        <label>Tampilkan:</label>
                        <select id="hilang-page-size" onchange="window.location.href='{{ route('tampil-hilang') }}?per_page=' + this.value">
                            <option value="5" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>5</option>
                            <option value="10" {{ request('per_page', 5) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('per_page', 5) == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('per_page', 5) == 50 ? 'selected' : '' }}>50</option>
                        </select>
                        <span>data per halaman</span>
                    </div>

                    <div class="pagination-info">
                        Menampilkan {{ $hilang->firstItem() ?? 0 }} - {{ $hilang->lastItem() ?? 0 }} dari {{ $hilang->total() }} data
                    </div>

                    <div class="pagination-controls">
                        {{-- Previous Button --}}
                        <button class="pagination-btn"
                                onclick="window.location.href='{{ $hilang->appends(['per_page' => request('per_page', 5)])->previousPageUrl() }}'"
                                {{ $hilang->onFirstPage() ? 'disabled' : '' }}>
                            ‹ Prev
                        </button>

                        {{-- Page Numbers --}}
                        @if($hilang->lastPage() > 1)
                            @foreach(range(1, $hilang->lastPage()) as $page)
                                @if($page == 1 || $page == $hilang->lastPage() || abs($page - $hilang->currentPage()) <= 2)
                                    <button class="pagination-btn {{ $page == $hilang->currentPage() ? 'active' : '' }}"
                                            onclick="window.location.href='{{ $hilang->appends(['per_page' => request('per_page', 5)])->url($page) }}'">
                                        {{ $page }}
                                    </button>
                                @elseif(abs($page - $hilang->currentPage()) == 3)
                                    <span style="padding: 8px 4px; color: #6b7280;">...</span>
                                @endif
                            @endforeach
                        @else
                            <button class="pagination-btn active">1</button>
                        @endif

                        {{-- Next Button --}}
                        <button class="pagination-btn"
                                onclick="window.location.href='{{ $hilang->appends(['per_page' => request('per_page', 5)])->nextPageUrl() }}'"
                                {{ !$hilang->hasMorePages() ? 'disabled' : '' }}>
                            Next ›
                        </button>
                    </div>
                </div>

    <!-- Modal Download Charts -->
    <div class="modal-overlay" id="modal-overlay" onclick="closeDownloadModal()"></div>
    <div class="modal-container" id="modal-download">
        <div class="modal-header">
            <h3 class="modal-title">Download Charts</h3>
            <button class="modal-close" onclick="closeDownloadModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p class="modal-subtitle">Pilih opsi download yang Anda inginkan:</p>
            <div class="download-options">
                <!-- Download All -->
                <div class="download-option" onclick="downloadAllChartsConfirm()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="#3b82f6" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="3" y1="9" x2="21" y2="9"></line>
                        <line x1="9" y1="21" x2="9" y2="9"></line>
                    </svg>
                    <div class="option-content">
                        <div class="option-title">Download Semua Chart</div>
                        <div class="option-description">Download semua chart dalam 1 file PNG</div>
                    </div>
                </div>

                <!-- Download Top Barang Chart -->
                <div class="download-option" onclick="downloadIndividualChart('chart-barang', 'Top_5_Barang_Hilang')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="#ef4444" stroke-width="2">
                        <line x1="12" y1="20" x2="12" y2="10"></line>
                        <line x1="18" y1="20" x2="18" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="16"></line>
                    </svg>
                    <div class="option-content">
                        <div class="option-title">Top 5 Barang Hilang</div>
                        <div class="option-description">Download chart barang yang sering hilang</div>
                    </div>
                </div>

                <!-- Download Top Karyawan Chart -->
                <div class="download-option" onclick="downloadIndividualChart('chart-karyawan', 'Top_5_Karyawan')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="#f59e0b" stroke-width="2">
                        <line x1="12" y1="20" x2="12" y2="10"></line>
                        <line x1="18" y1="20" x2="18" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="16"></line>
                    </svg>
                    <div class="option-content">
                        <div class="option-title">Top 5 Karyawan</div>
                        <div class="option-description">Download chart karyawan yang sering menghilangkan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- External Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>

<script>
    // Data dari Backend
    const dataBarang = @json($topBarang);
    const dataKaryawan = @json($topKaryawan);
    let chartBarang, chartKaryawan;

    // Initialize Charts
        function initCharts(barangData, karyawanData) {
        if (chartBarang) chartBarang.destroy();
        if (chartKaryawan) chartKaryawan.destroy();

        const ctxBarang = document.getElementById('chart-barang').getContext('2d');
        chartBarang = new Chart(ctxBarang, {
            type: 'bar',
            data: {
                labels: barangData.map(item => item.nama_barang),
                datasets: [{
                    label: 'Jumlah Hilang',
                    data: barangData.map(item => item.total),
                    backgroundColor: 'rgba(239, 68, 68, 0.8)',
                    borderColor: 'rgba(220, 38, 38, 1)',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        }
                    }
                }
            }
        });

        const ctxKaryawan = document.getElementById('chart-karyawan').getContext('2d');
        chartKaryawan = new Chart(ctxKaryawan, {
            type: 'bar',
            data: {
                labels: karyawanData.map(item => item.nama_karyawan),
                datasets: [{
                    label: 'Jumlah Kejadian',
                    data: karyawanData.map(item => item.total),
                    backgroundColor: 'rgba(251, 191, 36, 0.8)',
                    borderColor: 'rgba(245, 158, 11, 1)',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        }
                    }
                }
            }
        });
    }

    // Update Charts - FIXED VERSION
    function updateCharts() {
    const tahun = document.getElementById('filter-tahun').value;
    const bulan = document.getElementById('filter-bulan').value;

    const url = new URL(window.location.origin + '/laporan/hilang/filter');
    if (tahun) url.searchParams.append('tahun', tahun);
    if (bulan) url.searchParams.append('bulan', bulan);

    fetch(url)
        .then(response => response.json())
        .then(data => {
            document.getElementById('total-hilang').textContent = data.totalHilang;
            document.getElementById('total-belum-selesai').textContent = data.belumSelesai;

            // Only pass 2 parameters
            initCharts(data.topBarang, data.topKaryawan);
            filterTableRows(tahun, bulan);
        })
        .catch(error => {
            console.error('Error fetching data:', error);
            alert('Terjadi kesalahan saat memfilter data');
        });
}

    // Filter table rows
    function filterTableRows(tahun, bulan) {
        const rows = document.querySelectorAll('#table-body tr');
        rows.forEach(row => {
            const rowTahun = row.dataset.tahun;
            const rowBulan = row.dataset.bulan;

            let show = true;
            if (tahun && rowTahun != tahun) show = false;
            if (bulan && rowBulan != bulan) show = false;

            row.style.display = show ? '' : 'none';
        });
    }

    // Export to Excel
    function exportToExcel() {
        const tahun = document.getElementById('filter-tahun').value || 'Semua';
        const bulan = document.getElementById('filter-bulan').value;
        const bulanNama = bulan ? ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][bulan] : 'Semua';

        const rows = Array.from(document.querySelectorAll('#table-body tr'))
            .filter(row => row.style.display !== 'none');

        const excelData = rows.map(row => {
            const cells = row.querySelectorAll('td');
            return {
                'No': cells[0].textContent,
                'Nama Karyawan': cells[1].textContent,
                'Barang': cells[2].textContent,
                'Jumlah': cells[3].textContent,
                'Keterangan': cells[4].textContent,
                'Status': cells[5].textContent.trim(),
                'Tanggal': cells[6].textContent
            };
        });

        const ws = XLSX.utils.json_to_sheet(excelData);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Laporan");

        const filename = `Laporan_Barang_Hilang_${tahun}_${bulanNama}.xlsx`;
        XLSX.writeFile(wb, filename);
    }

    // Show Download Modal
    function downloadAllCharts() {
        document.getElementById('modal-overlay').style.display = 'block';
        document.getElementById('modal-download').style.display = 'block';
    }

    // Close Download Modal
    function closeDownloadModal() {
        document.getElementById('modal-overlay').style.display = 'none';
        document.getElementById('modal-download').style.display = 'none';
    }

    // Download All Charts Confirmed
    function downloadAllChartsConfirm() {
        closeDownloadModal();

        const charts = [
            { id: 'chart-barang', title: 'Top 5 Barang Sering Hilang' },
            { id: 'chart-karyawan', title: 'Top 5 Karyawan Sering Menghilangkan' }
        ];

        const chartWidth = 1200;
        const chartHeight = 400;
        const padding = 40;
        const titleHeight = 50;
        const spacing = 60;

        const totalHeight = (chartHeight + titleHeight + spacing) * charts.length + padding * 2;

        const combinedCanvas = document.createElement('canvas');
        const ctx = combinedCanvas.getContext('2d');

        combinedCanvas.width = chartWidth + padding * 2;
        combinedCanvas.height = totalHeight;

        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, combinedCanvas.width, combinedCanvas.height);

        ctx.fillStyle = '#1f2937';
        ctx.font = 'bold 28px Arial';
        ctx.textAlign = 'center';
        const tahun = document.getElementById('filter-tahun').value || 'Semua Tahun';
        const bulan = document.getElementById('filter-bulan').value;
        const bulanNama = bulan ? ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][bulan] : 'Semua Bulan';
        ctx.fillText(`Laporan Barang Hilang - ${tahun} ${bulanNama}`, combinedCanvas.width / 2, padding + 20);

        let currentY = padding + titleHeight + spacing;

        charts.forEach((chart, index) => {
            const canvas = document.getElementById(chart.id);

            ctx.fillStyle = '#374151';
            ctx.font = 'bold 20px Arial';
            ctx.textAlign = 'left';
            ctx.fillText(chart.title, padding, currentY - 10);

            ctx.strokeStyle = '#e5e7eb';
            ctx.lineWidth = 2;
            ctx.strokeRect(padding, currentY, chartWidth, chartHeight);

            ctx.drawImage(canvas, padding, currentY, chartWidth, chartHeight);

            currentY += chartHeight + spacing + titleHeight;
        });

        ctx.fillStyle = '#9ca3af';
        ctx.font = '14px Arial';
        ctx.textAlign = 'center';
        const now = new Date();
        const dateStr = `${now.getDate()}/${now.getMonth() + 1}/${now.getFullYear()} ${now.getHours()}:${String(now.getMinutes()).padStart(2, '0')}`;
        ctx.fillText(`Generated on ${dateStr}`, combinedCanvas.width / 2, totalHeight - 20);

        combinedCanvas.toBlob(function (blob) {
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.download = `Laporan_Charts_${tahun}_${bulanNama.replace(' ', '_')}.png`;
            link.href = url;
            link.click();
            URL.revokeObjectURL(url);
        });
    }

    // Download Individual Chart
    function downloadIndividualChart(chartId, filename) {
        closeDownloadModal();

        const canvas = document.getElementById(chartId);

        const tempCanvas = document.createElement('canvas');
        const tempCtx = tempCanvas.getContext('2d');

        tempCanvas.width = canvas.width;
        tempCanvas.height = canvas.height;

        tempCtx.fillStyle = '#ffffff';
        tempCtx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);

        tempCtx.drawImage(canvas, 0, 0);

        tempCanvas.toBlob(function (blob) {
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            const tahun = document.getElementById('filter-tahun').value || 'Semua';
            const bulan = document.getElementById('filter-bulan').value;
            const bulanNama = bulan ? ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'][bulan] : 'Semua';

            link.download = `${filename}_${tahun}_${bulanNama}.png`;
            link.href = url;
            link.click();

            URL.revokeObjectURL(url);
        });
    }

    // Close modal when pressing ESC key
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDownloadModal();
        }
    });

    // Initialize on Page Load
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize with default data
        initCharts(dataBarang, dataKaryawan);

        // Load initial filtered data
        updateCharts();
    });
</script>

@endsection
