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


@section('content')
     <div class="container-fluid px-4 py-4">
        <!-- Header Section -->
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center" style="margin-top: -30px">
                <h1 class="text-3xl font-bold" style="color: #1f2937;">Daftar Peminjaman dan Permintaan Saya</h1>

                <!-- TOP RIGHT FILTER -->
                <div class="period-selector" style="margin-top: 20px">
                    <button class="period-btn active switch-btn" data-target="peminjaman">Peminjaman</button>
                    <button class="period-btn switch-btn" data-target="permintaan">Permintaan</button>
                    <button class="period-btn switch-btn" data-target="hilang">Hilang</button>
                </div>
            </div>
            <p class="text-muted" style="margin-top: -15px">Pantau status peminjaman barang Anda</p>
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
                                    <th class="px-4 py-3 text-center">Barang</th>
                                    <th class="px-4 py-3 text-center">Tanggal Pinjam</th>
                                    <th class="px-4 py-3 text-center">Tanggal Kembali</th>
                                    <th class="px-4 py-3 text-center">Status</th>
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
                                    @endphp

                                    <tr class="filter-row {{ $statusClass }}">
                                        <td>{{ $rowNumber++ }}</td>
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
                                    <th class="px-4 py-3 text-center">Barang</th>
                                    <th class="px-4 py-3 text-center">Jumlah</th>
                                    <th class="px-4 py-3 text-center">Tanggal Pengambilan</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="permintaan-tbody">
                                @php
                                    $noPermintaan = 1;
                                @endphp
                                @foreach ($items as $item)
                                    @foreach ($item->detailPeminjaman as $detail)
                                        @if (in_array($detail->kategori, ['Minta', 'Konfirmasi Minta']))
                                            <tr style="text-align:center; border-bottom: 1px solid #e5e7eb;">
                                                <td>{{ $noPermintaan++ }}</td>
                                                <td>{{ $detail->barang->nama_barang }}</td>
                                                <td>{{ $detail->qty }}</td>
                                                <td>{{ $item->tgl_pinjam }}</td>
                                                <td>
                                                    @if($detail->kategori === 'Konfirmasi Minta')
                                                        <span class="badge badge-konfirmasi-minta px-3 py-2 rounded-pill">Menunggu Konfirmasi</span>
                                                    @else
                                                        <span class="badge badge-returned px-3 py-2 rounded-pill">Disetujui</span>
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
                                    <th class="px-4 py-3 text-center">Barang</th>
                                    <th class="px-4 py-3 text-center">Jumlah</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="hilang-tbody">
                                @foreach ($hilang as $row)
                                    <tr style="text-align:center; border-bottom: 1px solid #e5e7eb;">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->barang->nama_barang }}</td>
                                        <td>{{ $row->jumlah }}</td>
                                        <td>
                                            <span class="badge badge-alert px-3 py-2 rounded-pill">Hilang</span>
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

            applyAllFilters() {
                let baseRows = this.allRows;

                // Apply status filter (only for peminjaman)
                if (this.tbody.id === 'peminjaman-tbody' && this.statusFilter !== 'semua') {
                    baseRows = baseRows.filter(row => row.classList.contains(this.statusFilter));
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
    </script>

@endsection
