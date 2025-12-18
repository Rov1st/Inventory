{{-- resources/views/dashboard.blade.php --}}
@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        .badge-warning {
            background-color: #f59e0b;
            color: #ffffff;
        }

        .badge-dipinjam {
            background-color: #fbbf24;
            color: #78350f;
        }

        .badge-returned {
            background-color: rgb(86, 185, 99);
            color: white;
        }

        .badge-alert {
            background-color: rgb(223, 76, 76);
            color: white;
        }

        .badge-konfirmasi-minta {
            background-color: #8b5cf6;
            color: white;
        }

        .btn-alert {
            background-color: rgb(223, 76, 76);
            color: white;
            transition: all 0.3s;
        }

        .btn-alert:hover {
            background-color: rgb(218, 42, 42);
            color: white;
            transition: all 0.3s;
        }

        .btn-action {
            background-color: #3b82f6;
            color: white;
            transition: all 0.3s;
        }

        .btn-action:hover {
            background-color: #2563eb;
            transform: translateY(-1px);
        }

        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }

        .period-selector {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            padding: 6px;
            border: 1px solid rgba(131, 122, 182, 0.2);
            margin-bottom: 24px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 16px rgba(131, 122, 182, 0.1);
        }

        .period-btn {
            padding: 8px 16px;
            border: none;
            background: transparent;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .period-btn:hover {
            background: rgba(131, 122, 182, 0.1);
            transform: translateY(-1px);
        }

        .period-btn.active {
            background: #282d38;
            color: white;
            box-shadow: 0 4px 12px rgba(131, 122, 182, 0.3);
        }

        #myTable thead,
        #myTable thead th,
        #myTable thead tr {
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
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 40px;
            border-radius: 16px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            margin-bottom: 30px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 15px;
        }

        .modal-title {
            font-size: 24px;
            font-weight: bold;
            color: #1f2937;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 13px;
            color: #374151;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.3s ease;
            background-color: #f9fafb;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #22262f;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(34, 38, 47, 0.1);
        }

        .barang-hilang-item {
            padding: 20px;
            margin-bottom: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            background-color: #fafbfc;
            position: relative;
        }

        .barang-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .barang-number {
            background: #22262f;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-danger-small {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 6px 12px;
            font-size: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-add-barang {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #22262f 0%, #2c3240 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-submit {
            flex: 1;
            padding: 14px;
            background: linear-gradient(135deg, #22262f 0%, #2c3240 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-cancel {
            flex: 1;
            padding: 14px;
            background: white;
            color: #374151;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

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
    </style>



    <div class="container-fluid px-4 py-4">
        <!-- Header Section -->
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center" style="margin-top: -30px">
                <h1 class="text-3xl font-bold" style="color: #1f2937;">Daftar Peminjaman dan Permintaan</h1>

                <!-- TOP RIGHT FILTER -->
                <div class="period-selector" style="margin-top: 20px">
                    <button class="period-btn active switch-btn" data-target="peminjaman">Peminjaman</button>
                    <button class="period-btn switch-btn" data-target="permintaan">Permintaan</button>
                    <button class="period-btn switch-btn" data-target="hilang">Hilang</button>
                </div>
            </div>
            <p class="text-muted" style="margin-top: -15px">Kelola dan pantau status peminjaman barang</p>
        </div>

        <!-- Filter Bulanan -->
        <div class="card bg-white rounded-lg mb-4"
            style="padding: 20px; border: 1px solid #e5e7eb; box-shadow: 0 4px 12px rgba(131, 122, 182, 0.3);">
            <div class="row align-items-end">
                <div class="col-md-5">
                    <label class="form-label" style="font-weight: 600; font-size: 13px; color: #374151;">BULAN AWAL</label>
                    <input type="month" id="startMonth" class="form-control" style="height: 40px;">
                </div>
                <div class="col-md-5">
                    <label class="form-label" style="font-weight: 600; font-size: 13px; color: #374151;">BULAN AKHIR</label>
                    <input type="month" id="endMonth" class="form-control" style="height: 40px;">
                </div>
                <div class="col-md-2">
                    <button id="resetFilter" class="btn btn-asabri w-100" style="height: 40px;">Reset</button>
                </div>
            </div>
        </div>


        <!-- PEMINJAMAN SECTION -->
        <div id="peminjaman">
            {{-- Middle Filter Button --}}
            <div class="period-selector" style="width: fit-content">
                <button class="period-btn active filter-btn" data-filter="semua">Semua</button>
                <button class="period-btn filter-btn" data-filter="menunggu">Menunggu Konfirmasi</button>
                <button class="period-btn filter-btn" data-filter="dipinjam">Dipinjam</button>
                <button class="period-btn filter-btn" data-filter="dikembalikan">Dikembalikan</button>
                <button class="period-btn filter-btn" data-filter="terlambat">Terlalu lama</button>
            </div>

            <!-- Table Card -->
            <div class="card shadow-sm" style="border: none; background-color: white;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3" style="width: 80px;">No</th>
                                    <th class="px-4 py-3 text-center">Nama</th>
                                    <th class="px-4 py-3 text-center">Barang</th>
                                    <th class="px-4 py-3 text-center">Tanggal Pinjam</th>
                                    <th class="px-4 py-3 text-center">Tanggal Kembali</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="peminjaman-tbody">
                                @php
                                    $rowNumber = 1;
                                @endphp
                                @foreach ($items as $item)
                                    @php
                                        $barangPinjam = $item->detailPeminjaman->where('kategori', 'Pinjam');
                                        $totalBarang = $barangPinjam->count();

                                        if ($totalBarang == 0)
                                            continue;

                                        $deadline = \Carbon\Carbon::parse($item->tgl_pinjam)->addDays(7);
                                        $isLate = now()->gt($deadline);

                                        if ($item->status === 'Menunggu Konfirmasi') {
                                            $statusClass = 'menunggu';
                                        } elseif ($item->status === 'Dikembalikan') {
                                            $statusClass = 'dikembalikan';
                                        } elseif ($isLate) {
                                            $statusClass = 'terlambat';
                                        } else {
                                            $statusClass = 'dipinjam';
                                        }

                                        $barangList = $barangPinjam->map(function ($detail) {
                                            return $detail->barang->nama_barang . ' (' . $detail->qty . ')';
                                        })->join('<br>');
                                    @endphp

                                    <tr class="filter-row {{ $statusClass }}" data-transaction-id="{{ $item->id }}">
                                        <td>{{ $rowNumber++ }}</td>
                                        <td class="text-center">
                                            {{ $item->karyawan->nama_karyawan ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            @foreach($barangPinjam as $detail)
                                                {{ $detail->barang->nama_barang }} ({{ $detail->qty }})<br>
                                            @endforeach
                                        </td>
                                        <td class="text-center">{{ $item->tgl_pinjam }}</td>
                                        <td class="text-center">{{ $item->tgl_kembali ?? '-' }}</td>
                                        <td class="text-center">
                                            @if ($item->status == 'Menunggu Konfirmasi')
                                                <span class="badge badge-warning px-3 py-2 rounded-pill">Menunggu Konfirmasi</span>
                                            @elseif ($item->status == 'Dipinjam')
                                                @if ($isLate)
                                                    <span class="badge badge-alert px-3 py-2 rounded-pill">Terlalu lama</span>
                                                @else
                                                    <span class="badge badge-dipinjam px-3 py-2 rounded-pill">Dipinjam</span>
                                                @endif
                                            @else
                                                <span class="badge badge-returned px-3 py-2 rounded-pill">Dikembalikan</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="flex justify-content-center space-x-1">
                                                @if ($item->status == 'Menunggu Konfirmasi')
                                                    @if (session('role') === 'admin')
                                                        <form action="{{ route('pinjam.konfirmasi', $item->id) }}" method="POST"
                                                            style="display: inline-block;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-action px-3 py-2 rounded-pill">
                                                                Konfirmasi Peminjaman
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-muted">Menunggu Konfirmasi Admin</span>
                                                    @endif
                                                @elseif ($item->status == 'Dipinjam')
                                                    <form action="{{ route('pinjam.kembalikan', $item->id) }}" method="POST"
                                                        style="display: inline-block;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-action px-3 py-2 rounded-pill">
                                                            Tandai dikembalikan
                                                        </button>
                                                    </form>
                                                    <button type="button"
                                                        class="btn btn-sm btn-alert px-3 py-2 rounded-pill btn-hilang"
                                                        data-id="{{ $item->id }}" data-nama="{{ $item->karyawan->nama_karyawan }}"
                                                        data-peminjam="{{ $item->id_peminjam }}" data-id-pinjam="{{ $item->id }}"
                                                        data-barang='@json($barangPinjam->values()->map(fn($d) => ["id" => $d->id_barang, "nama" => $d->barang->nama_barang, "qty" => $d->qty]))'>
                                                        Tandai Hilang
                                                    </button>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination for Peminjaman -->
                    <div class="pagination-container">
                        <div class="page-size-selector">
                            <label>Tampilkan:</label>
                            <select id="peminjaman-page-size">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <span>data per halaman</span>
                        </div>

                        <div id="peminjaman-info" class="pagination-info">
                            Menampilkan 0 - 0 dari 0 data
                        </div>

                        <div id="peminjaman-pagination" class="pagination-controls">
                            <!-- Pagination buttons will be generated by JS -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PERMINTAAN SECTION -->
        <div id="permintaan" style="display: none">
            <div class="card shadow-sm" style="border: none; background-color: white;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3" style="width: 80px;">No</th>
                                    <th class="px-4 py-3 text-center">Nama</th>
                                    <th class="px-4 py-3 text-center">Barang</th>
                                    <th class="px-4 py-3 text-center">Jumlah</th>
                                    <th class="px-4 py-3 text-center">Tanggal Pengambilan</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="permintaan-tbody">
                                @php
                                    $noPermintaan = 1;
                                @endphp
                                @foreach ($items as $index => $item)
                                    @foreach ($item->detailPeminjaman as $detail)
                                        @if (in_array($detail->kategori, ['Minta', 'Konfirmasi Minta']))
                                            @php $hasPermintaan = true; @endphp
                                            <tr style="text-align:center; border-bottom: 1px solid #e5e7eb;" data-transaction-id="{{ $item->id }}">
                                                <td>{{ $noPermintaan++ }}</td>
                                                <td>{{ $item->karyawan->nama_karyawan }}</td>
                                                <td>{{ $detail->barang->nama_barang }}</td>
                                                <td>{{ $detail->qty }}</td>
                                                <td>{{ $item->tgl_pinjam }}</td>
                                                <td>
                                                    @if($detail->kategori === 'Konfirmasi Minta')
                                                        <span class="badge badge-konfirmasi-minta px-3 py-2 rounded-pill">Menunggu
                                                            Konfirmasi</span>
                                                    @else
                                                        <span class="badge badge-returned px-3 py-2 rounded-pill">Disetujui</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($detail->kategori === 'Konfirmasi Minta' && session('role') === 'admin')
                                                        <form action="{{ route('pinjam.konfirmasi-permintaan', $item->id) }}" method="POST"
                                                            style="display: inline-block;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-action px-3 py-2 rounded-pill">
                                                                Konfirmasi Permintaan
                                                            </button>
                                                        </form>
                                                    @elseif($detail->kategori === 'Konfirmasi Minta')
                                                        <span class="text-muted">Menunggu Konfirmasi Admin</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination for Permintaan -->
                    <div class="pagination-container">
                        <div class="page-size-selector">
                            <label>Tampilkan:</label>
                            <select id="permintaan-page-size">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <span>data per halaman</span>
                        </div>
                        <div id="permintaan-info" class="pagination-info">
                            Menampilkan 0 - 0 dari 0 data
                        </div>

                        <div id="permintaan-pagination" class="pagination-controls">
                            <!-- Pagination buttons will be generated by JS -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- HILANG SECTION -->
        <div id="hilang" style="display: none">
            <div class="card shadow-sm" style="border: none; background-color: white;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3" style="width: 80px;">No</th>
                                    <th class="px-4 py-3 text-center">Nama</th>
                                    <th class="px-4 py-3 text-center">Barang</th>
                                    <th class="px-4 py-3 text-center">Jumlah</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="hilang-tbody">
                                @foreach ($hilang as $index => $row)
                                    <tr style="text-align:center; border-bottom: 1px solid #e5e7eb;">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->karyawan->nama_karyawan }}</td>
                                        <td>{{ $row->barang->nama_barang }}</td>
                                        <td>{{ $row->jumlah }}</td>
                                        <td>
                                            <form action="{{ route('barang-hilang.selesai') }}" method="POST"
                                                style="display: inline-block;"
                                                onsubmit="return confirm('Apakah barang ini sudah ditemukan dan akan dikembalikan ke stok?')">
                                                @csrf
                                                <input type="hidden" name="id_pinjam" value="{{ $row->id_pinjam }}">
                                                <input type="hidden" name="id_barang" value="{{ $row->id_barang }}">
                                                <input type="hidden" name="jumlah" value="{{ $row->jumlah }}">
                                                <button type="submit" class="btn btn-sm btn-action px-3 py-2 rounded-pill">
                                                    Tandai Selesai
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination for Hilang -->
                    <div class="pagination-container">
                        <div class="page-size-selector">
                            <label>Tampilkan:</label>
                            <select id="hilang-page-size">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <span>data per halaman</span>
                        </div>
                        <div id="hilang-info" class="pagination-info">
                            Menampilkan 0 - 0 dari 0 data
                        </div>

                        <div id="hilang-pagination" class="pagination-controls">
                            <!-- Pagination buttons will be generated by JS -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form Barang Hilang -->
    <div id="modal-hilang" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Form Barang Hilang</h3>
            </div>

            <form id="form-hilang">
                <input type="hidden" id="id-pinjam" name="id_pinjam">
                <input type="hidden" id="id-peminjam" name="id_peminjam">

                <!-- Nama Peminjam (Read Only) -->
                <div class="form-group">
                    <label class="form-label">Nama Peminjam</label>
                    <input type="text" id="nama-peminjam" class="form-input" readonly>
                </div>

                <!-- Container Barang Hilang -->
                <div id="barang-hilang-container"></div>

                <!-- Button Tambah Barang (Hidden by default) -->
                <button type="button" id="btn-tambah-barang" class="btn-add-barang" style="display: none;">
                    + Tambah Barang Hilang
                </button>

                <!-- Keterangan -->
                <div class="form-group">
                    <label class="form-label">Keterangan</label>
                    <textarea id="keterangan" class="form-textarea" rows="4"
                        placeholder="Tambahkan keterangan..."></textarea>
                </div>

                <!-- Actions -->
                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn-submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        class Pagination {
            constructor(tbodyId, infoId, controlsId, pageSizeId) {
                this.tbody = document.getElementById(tbodyId);
                this.infoEl = document.getElementById(infoId);
                this.controlsEl = document.getElementById(controlsId);
                this.pageSizeSelect = document.getElementById(pageSizeId);

                this.currentPage = 1;
                this.pageSize = parseInt(this.pageSizeSelect.value);
                this.allRows = Array.from(this.tbody.querySelectorAll("tr"));
                this.filteredRows = [...this.allRows];
                this.monthFilterActive = false;
                this.statusFilter = 'semua';

                this.pageSizeSelect.addEventListener("change", () => {
                    this.pageSize = parseInt(this.pageSizeSelect.value);
                    this.currentPage = 1;
                    this.render();
                });

                this.render();
            }

            applyStatusFilter(statusFilter) {
                this.statusFilter = statusFilter;
                this.applyAllFilters();
            }

            applyMonthFilter(startMonth, endMonth) {
                this.monthFilterActive = !!(startMonth || endMonth);
                this.startMonth = startMonth;
                this.endMonth = endMonth;
                this.applyAllFilters();
            }

            applyAllFilters() {
                let baseRows = this.allRows;

                // Apply status filter first (only for peminjaman)
                if (this.tbody.id === 'peminjaman-tbody' && this.statusFilter !== 'semua') {
                    baseRows = baseRows.filter(row => row.classList.contains(this.statusFilter));
                }

                // Apply month filter
                if (this.monthFilterActive && (this.startMonth || this.endMonth)) {
                    baseRows = baseRows.filter(row => {
                        let dateCell;

                        if (this.tbody.id === 'peminjaman-tbody') {
                            dateCell = row.cells[3];
                        } else if (this.tbody.id === 'permintaan-tbody') {
                            dateCell = row.cells[4];
                        } else if (this.tbody.id === 'hilang-tbody') {
                            return true;
                        }

                        if (!dateCell) return true;

                        const dateText = dateCell.textContent.trim();
                        if (!dateText || dateText === '-') return false;

                        const rowDate = new Date(dateText);
                        if (isNaN(rowDate.getTime())) return false;

                        const rowYearMonth = `${rowDate.getFullYear()}-${String(rowDate.getMonth() + 1).padStart(2, '0')}`;

                        if (this.startMonth && this.endMonth) {
                            return rowYearMonth >= this.startMonth && rowYearMonth <= this.endMonth;
                        }
                        if (this.startMonth) {
                            return rowYearMonth >= this.startMonth;
                        }
                        if (this.endMonth) {
                            return rowYearMonth <= this.endMonth;
                        }

                        return true;
                    });
                }

                this.filteredRows = baseRows;
                this.currentPage = 1;
                this.render();
            }

            setFilteredRows(rows) {
                this.filteredRows = rows;
                this.currentPage = 1;
                this.render();
            }

            totalPages() {
                return Math.ceil(this.filteredRows.length / this.pageSize);
            }

            render() {
                const start = (this.currentPage - 1) * this.pageSize;
                const end = start + this.pageSize;
                const visibleRows = this.filteredRows.slice(start, end);

                this.allRows.forEach(row => row.style.display = "none");
                visibleRows.forEach(row => row.style.display = "");

                visibleRows.forEach((row, i) => {
                    const numberCell = row.querySelector("td:first-child");
                    if (numberCell) numberCell.textContent = start + i + 1;
                });

                if (this.filteredRows.length === 0) {
                    this.infoEl.textContent = "Tidak ada data";
                } else {
                    this.infoEl.textContent =
                        `Menampilkan ${start + 1}-${Math.min(end, this.filteredRows.length)} dari ${this.filteredRows.length} data`;
                }

                this.renderControls();
            }

            renderControls() {
                const total = this.totalPages();
                this.controlsEl.innerHTML = "";

                const prev = this.makeBtn("‹ Prev", this.currentPage === 1, () => this.go(this.currentPage - 1));
                this.controlsEl.appendChild(prev);

                const range = 2;
                const currentPage = this.currentPage;

                // First page
                if (currentPage > range + 2 && total > 1) {
                    const btn = this.makeBtn(1, false, () => this.go(1), false);
                    this.controlsEl.appendChild(btn);
                    const dots = document.createElement('span');
                    dots.style.padding = '8px 4px';
                    dots.style.color = '#6b7280';
                    dots.textContent = '...';
                    this.controlsEl.appendChild(dots);
                }

                // Range around current page
                for (let i = Math.max(1, currentPage - range); i <= Math.min(total, currentPage + range); i++) {
                    const btn = this.makeBtn(i, false, () => this.go(i), i === currentPage);
                    this.controlsEl.appendChild(btn);
                }

                // Last page
                if (currentPage < total - range - 1 && total > 1) {
                    const dots = document.createElement('span');
                    dots.style.padding = '8px 4px';
                    dots.style.color = '#6b7280';
                    dots.textContent = '...';
                    this.controlsEl.appendChild(dots);
                    const btn = this.makeBtn(total, false, () => this.go(total), false);
                    this.controlsEl.appendChild(btn);
                }

                const next = this.makeBtn("Next ›", this.currentPage === total || total === 0, () => this.go(this.currentPage + 1));
                this.controlsEl.appendChild(next);
            }

            makeBtn(text, disabled, action, active = false) {
                const btn = document.createElement("button");
                btn.textContent = text;
                btn.className = "pagination-btn" + (active ? " active" : "");
                btn.disabled = disabled;
                btn.onclick = action;
                return btn;
            }

            go(page) {
                this.currentPage = page;
                this.render();
            }
        }

        /* ================= INIT ON LOAD ================= */
        let paginators = {};

        document.addEventListener("DOMContentLoaded", () => {
            paginators = {
                peminjaman: new Pagination("peminjaman-tbody", "peminjaman-info", "peminjaman-pagination", "peminjaman-page-size"),
                permintaan: new Pagination("permintaan-tbody", "permintaan-info", "permintaan-pagination", "permintaan-page-size"),
                hilang: new Pagination("hilang-tbody", "hilang-info", "hilang-pagination", "hilang-page-size"),
            };

            // Setup Month Filter Event Listeners
            const startMonthInput = document.getElementById('startMonth');
            const endMonthInput = document.getElementById('endMonth');
            const resetBtn = document.getElementById('resetFilter');

            function applyMonthFilterToAll() {
                const startMonth = startMonthInput.value;
                const endMonth = endMonthInput.value;

                Object.values(paginators).forEach(paginator => {
                    paginator.applyMonthFilter(startMonth, endMonth);
                });
            }

            startMonthInput.addEventListener('change', applyMonthFilterToAll);
            endMonthInput.addEventListener('change', applyMonthFilterToAll);

            resetBtn.addEventListener('click', () => {
                startMonthInput.value = '';
                endMonthInput.value = '';
                applyMonthFilterToAll();
            });
        });

        /* ================= TAB SWITCHING ================= */
        document.querySelectorAll(".switch-btn").forEach(btn => {
            btn.addEventListener("click", function () {
                document.querySelectorAll(".switch-btn").forEach(b => b.classList.remove("active"));
                this.classList.add("active");

                const target = this.dataset.target;

                document.getElementById("peminjaman").style.display = target === "peminjaman" ? "block" : "none";
                document.getElementById("permintaan").style.display = target === "permintaan" ? "block" : "none";
                document.getElementById("hilang").style.display = target === "hilang" ? "block" : "none";

                if (paginators[target]) paginators[target].render();
            });
        });

        /* ================= FILTER LOGIC (PEMINJAMAN) ================= */
        document.querySelectorAll(".filter-btn").forEach(button => {
            button.addEventListener("click", function () {
                document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
                this.classList.add("active");

                const filter = this.dataset.filter;
                paginators.peminjaman.applyStatusFilter(filter);
            });
        });

        /* ================= MODAL BARANG HILANG ================= */
        let barangList = [];
        let barangHilangCounter = 0;

        // Open Modal
        document.querySelectorAll('.btn-hilang').forEach(btn => {
            btn.addEventListener('click', function () {
                const idPinjam = this.getAttribute('data-id-pinjam');
                const idPeminjam = this.getAttribute('data-peminjam');
                const namaPeminjam = this.getAttribute('data-nama');
                barangList = JSON.parse(this.getAttribute('data-barang'));

                document.getElementById('id-pinjam').value = idPinjam;
                document.getElementById('id-peminjam').value = idPeminjam;
                document.getElementById('nama-peminjam').value = namaPeminjam;

                const container = document.getElementById('barang-hilang-container');
                container.innerHTML = '';
                barangHilangCounter = 0;

                addBarangHilangItem();

                const btnTambah = document.getElementById('btn-tambah-barang');
                if (barangList.length > 1) {
                    btnTambah.style.display = 'block';
                } else {
                    btnTambah.style.display = 'none';
                }

                document.getElementById('modal-hilang').style.display = 'flex';
            });
        });

        // Close Modal
        function closeModal() {
            document.getElementById('modal-hilang').style.display = 'none';
            document.getElementById('form-hilang').reset();
        }

        // Add Barang Hilang Item
        function addBarangHilangItem() {
            const container = document.getElementById('barang-hilang-container');
            const itemNumber = barangHilangCounter + 1;

            const div = document.createElement('div');
            div.className = 'barang-hilang-item';
            div.dataset.index = barangHilangCounter;

            let optionsHtml = '<option value="">Pilih Barang</option>';
            barangList.forEach(b => {
                optionsHtml += `<option value="${b.id}" data-max="${b.qty}">${b.nama} (Maks: ${b.qty})</option>`;
            });

            div.innerHTML = `
                <div class="barang-header">
                    <div class="barang-number">${itemNumber}</div>
                    ${barangHilangCounter > 0 ? '<button type="button" class="btn-danger-small" onclick="removeBarangHilang(this)">Hapus</button>' : ''}
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Barang</label>
                    <select class="form-select barang-select-hilang" required onchange="updateMaxQty(this)">
                        ${optionsHtml}
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Hilang</label>
                    <input type="number" class="form-input qty-hilang" min="1" value="1" required>
                    <small class="text-muted max-qty-text"></small>
                </div>
            `;

            container.appendChild(div);
            barangHilangCounter++;
        }

        // Remove Barang Hilang Item
        function removeBarangHilang(btn) {
            btn.closest('.barang-hilang-item').remove();
            updateBarangNumbers();
        }

        // Update numbering
        function updateBarangNumbers() {
            const items = document.querySelectorAll('.barang-hilang-item');
            items.forEach((item, index) => {
                const badge = item.querySelector('.barang-number');
                if (badge) badge.textContent = index + 1;
            });
        }

        // Update Max Qty ketika barang dipilih
        function updateMaxQty(select) {
            const selectedOption = select.options[select.selectedIndex];
            const maxQty = selectedOption.dataset.max || 1;
            const item = select.closest('.barang-hilang-item');
            const qtyInput = item.querySelector('.qty-hilang');
            const maxText = item.querySelector('.max-qty-text');

            qtyInput.max = maxQty;
            qtyInput.value = Math.min(qtyInput.value, maxQty);
            maxText.textContent = `Maksimal: ${maxQty}`;

            qtyInput.addEventListener('input', function () {
                if (parseInt(this.value) > parseInt(maxQty)) {
                    this.value = maxQty;
                    alert(`Jumlah tidak boleh melebihi ${maxQty}`);
                }
            });
        }

        // Button Tambah Barang
        document.getElementById('btn-tambah-barang').addEventListener('click', addBarangHilangItem);

        // Submit Form
        document.getElementById('form-hilang').addEventListener('submit', async function (e) {
            e.preventDefault();

            const idPinjam = document.getElementById('id-pinjam').value;
            const idPeminjam = document.getElementById('id-peminjam').value;
            const keterangan = document.getElementById('keterangan').value;

            if (!idPinjam) {
                alert('ID Peminjaman tidak ditemukan');
                return;
            }

            const items = document.querySelectorAll('.barang-hilang-item');
            const barangHilang = [];

            for (let item of items) {
                const idBarang = item.querySelector('.barang-select-hilang').value;
                const jumlah = item.querySelector('.qty-hilang').value;

                if (!idBarang) {
                    alert('Silakan pilih semua barang');
                    return;
                }

                barangHilang.push({
                    id_barang: parseInt(idBarang),
                    jumlah: parseInt(jumlah)
                });
            }

            const data = {
                id_pinjam: parseInt(idPinjam),
                id_peminjam: parseInt(idPeminjam),
                keterangan: keterangan || null,
                barang: barangHilang
            };

            try {
                const response = await fetch('/barang-hilang', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    alert('Barang hilang berhasil dilaporkan');
                    closeModal();
                    location.reload();
                } else {
                    let errorMsg = result.message || 'Terjadi kesalahan';

                    if (result.errors) {
                        errorMsg += '\n\nDetail error:\n';
                        for (let field in result.errors) {
                            errorMsg += result.errors[field].join('\n') + '\n';
                        }
                    }

                    if (result.error) {
                        errorMsg += '\n' + result.error;
                    }

                    alert(errorMsg);
                }
            } catch (error) {
                console.error('Error saat submit:', error);
                alert('Gagal menyimpan data: ' + error.message);
            }
        });

        // ========== DEBUG KONFIRMASI PERMINTAAN ==========
        document.addEventListener('DOMContentLoaded', function () {
            console.log('=== DEBUG KONFIRMASI PERMINTAAN ===');

            // Cek apakah ada form konfirmasi permintaan
            const forms = document.querySelectorAll('form[action*="konfirmasi-permintaan"]');
            console.log('Jumlah form konfirmasi permintaan:', forms.length);

            forms.forEach((form, index) => {
                console.log(`Form ${index + 1}:`, form);
                console.log('Action:', form.action);

                const button = form.querySelector('button[type="submit"]');
                console.log('Button:', button);

                // Test apakah button bisa diklik
                if (button) {
                    button.addEventListener('click', function (e) {
                        console.log('Button diklik!');
                    });
                }
            });

            // Cek session role
            console.log('Session role dari PHP:', '{{ session("role") }}');

            // Cek semua row permintaan
            const rows = document.querySelectorAll('#permintaan-tbody tr');
            console.log('Total rows permintaan:', rows.length);

            rows.forEach((row, index) => {
                const badge = row.querySelector('.badge-konfirmasi-minta');
                if (badge) {
                    console.log(`Row ${index + 1} kategori: Konfirmasi Minta`);
                    const actionCell = row.querySelector('td:last-child');
                    console.log('Action cell content:', actionCell?.innerHTML);
                }
            });
        });

    </script>

@endsection
