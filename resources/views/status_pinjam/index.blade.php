{{-- resources/views/dashboard.blade.php --}}
@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
    <style>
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

        /* Enhanced period selector */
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
                </div>
            </div>
            <p class="text-muted" style="margin-top: -15px">Kelola dan pantau status peminjaman barang</p>
        </div>


        <!-- PEMINJAMAN SECTION -->
        <div id="peminjaman">

            {{-- Middle Filter Button --}}
            <div class="period-selector" style="width: fit-content">
                <button class="period-btn active filter-btn" data-filter="semua">Semua</button>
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
                                    <th class="px-4 py-3 text-center">Jumlah</th>
                                    <th class="px-4 py-3 text-center">Tanggal Pinjam</th>
                                    <th class="px-4 py-3 text-center">Tanggal Kembali</th>
                                    <th class="px-4 py-3 text-center">Status</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($items as $index => $item)
                                    @foreach ($item->detailPeminjaman as $detail)
                                        @if ($detail->kategori === 'Pinjam')
                                            @php
                                                $deadline = \Carbon\Carbon::parse($item->tgl_pinjam)->addDays(7);
                                                $isLate = now()->gt($deadline);
                                            @endphp
                                            <tr class="filter-row
                                                    {{ $item->status === 'Dipinjam'? ($isLate ? 'terlambat' : 'dipinjam'): 'dikembalikan'}}">
                                                <td>{{ $index + 1 }}</td>
                                                <td class="text-center">{{ $item->karyawan->nama_karyawan ?? '-' }}</td>
                                                <td class="text-center">{{ $detail->barang->nama_barang }}</td>
                                                <td class="text-center">{{ $detail->qty }}</td>
                                                <td class="text-center">{{ $item->tgl_pinjam }}</td>
                                                <td class="text-center">{{ $item->tgl_kembali ?? '-' }}</td>
                                                <td class="text-center">
                                                    @if ($item->status == 'Dipinjam')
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
                                                    @if ($item->status == 'Dipinjam')
                                                        <form action="{{ route('pinjam.kembalikan', $item->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-action px-3 py-2 rounded-pill">
                                                                Tandai dikembalikan
                                                            </button>
                                                        </form>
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
                </div>
            </div>
        </div>


        <!-- PERMINTAAN SECTION (HIDDEN FOR NOW) -->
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
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $index => $item)
                                    @foreach ($item->detailPeminjaman as $detail)
                                        @if ($detail->kategori === "Minta")
                                            <tr style="text-align:center; border-bottom: 1px solid #e5e7eb;">
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $item->karyawan->nama_karyawan }}</td>
                                                <td>{{ $detail->barang->nama_barang }}</td>
                                                <td>{{ $detail->qty }}</td>
                                                <td>{{ $item->tgl_pinjam }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- ========================= JS FILTER ========================= --}}
    <script>
        /* ---------------- TOP RIGHT SWITCH ---------------- */
        document.querySelectorAll(".switch-btn").forEach(btn => {
            btn.addEventListener("click", function () {

                // toggle active button
                document.querySelectorAll(".switch-btn").forEach(b => b.classList.remove("active"));
                this.classList.add("active");

                // hide all sections
                document.querySelectorAll("#peminjaman, #permintaan")
                    .forEach(sec => sec.style.display = "none");

                // show selected section
                let target = this.dataset.target;
                document.getElementById(target).style.display = "block";
            });
        });


        /* ---------------- MIDDLE FILTER INSIDE PEMINJAMAN ---------------- */
        document.querySelectorAll(".filter-btn").forEach(button => {
            button.addEventListener("click", function () {

                // set active state
                document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
                this.classList.add("active");

                let filter = this.dataset.filter;

                document.querySelectorAll(".filter-row").forEach(row => {

                    if (filter === "semua") {
                        row.style.display = "";
                    }
                    else if (row.classList.contains(filter)) {
                        row.style.display = "";
                    }
                    else {
                        row.style.display = "none";
                    }

                });

            });
        });

        /* ---------------- BUTTON CHANGE STATUS ---------------- */
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.btn-kembalikan').forEach(btn => {
                btn.addEventListener('click', function () {
                    const id = this.getAttribute('data-id');
                    const row = this.closest('tr');

                    fetch(`/peminjaman/${id}/kembalikan`, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                            "Content-Type": "application/json"
                        }
                    })
                        .then(res => res.json())
                        .then(res => {
                            if (res.success) {

                                // Ubah badge
                                row.querySelector('.badge').classList.remove('badge-dipinjam');
                                row.querySelector('.badge').classList.add('badge-returned');
                                row.querySelector('.badge').innerHTML = "Dikembalikan";

                                // Ubah tombol → strip
                                this.outerHTML = `<span class="text-muted">-</span>`;
                            }
                        });
                });
            });
        });
    </script>

@endsection
