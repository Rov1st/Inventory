@extends('layout.app')

@section('content')

    <style>
        .card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .card-img-placeholder {
            width: 100%;
            height: 140px;
            background: linear-gradient(135deg, #e8e8e8 0%, #f0f0f0 100%);
        }

        .card-body {
            background: white;
        }

        .badge-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .badge-success {
            background-color: #4ade80;
            color: white;
        }

        .badge-danger {
            background-color: #ef4444;
            color: white;
        }

        .badge-warning {
            background-color: #fbbf24;
            color: #1f2937;
        }

        .card-title {
            font-size: 15px;
            color: #1f2937;
        }

        .card-text {
            font-size: 13px;
            margin-bottom: 0;
        }

        .btn-dark {
            background-color: #2c3240;
            border: none;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 500;
            border-radius: 4px;
        }

        .btn-dark:hover {
            background-color: #1a1f2e;
        }

        /* ====== MODAL ====== */
        .modalTambah {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow-y: auto;
            overflow-x: hidden;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modalEdit {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow-y: auto;
            overflow-x: hidden;
            background-color: rgba(0, 0, 0, 0.5);
        }

        /* Modal Content/Box */
        .modalTambah .modal-content,
        .modalEdit .modal-content {
            background-color: #fefefe;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #888;
            max-width: 950px;
            width: 90%;
            border-radius: 8px;
            position: relative;
        }

        .modal-content:active {
            transform: translateY(-2px);
            transition: transform 0.2s;
        }

        /* Bootstrap Modal */
        #barangModal .modal-content,
        #confirmDeleteModal .modal-content {
            margin: auto;
            width: 100%;
            max-width: none;
        }

        /* The Close Button */
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        /* ====== CARD ====== */
        .cardTambah {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 50px;
        }

        .cardEdit {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 50px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            margin-top: 20px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .rowTambah {
            display: flex;
            gap: 20px;
        }

        .rowTambah .colTambah {
            flex: 1;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background-color: #fee;
            border: 1px solid #fcc;
            color: #c33;
        }

        .alert ul {
            margin-top: 8px;
            padding-left: 20px;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        /* Jenis Barang Management Styles */
        .jenis-list {
            margin-top: 15px;
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 10px;
            background-color: #f9f9f9;
        }

        .jenis-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            background-color: white;
            border-radius: 4px;
            margin-bottom: 6px;
            border: 1px solid #e0e0e0;
        }

        .jenis-item:last-child {
            margin-bottom: 0;
        }

        .jenis-item-name {
            flex: 1;
            font-size: 14px;
        }

        .jenis-item-actions {
            display: flex;
            gap: 6px;
        }

        .btn-jenis-action {
            padding: 4px 10px;
            font-size: 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn-jenis-action:hover {
            opacity: 0.8;
        }

        .btn-jenis-edit {
            background-color: #0b5ed7;
            color: white;
        }

        .btn-jenis-delete {
            background-color: #ef4444;
            color: white;
        }

        /* Filter chips styling */
        .filter-chip {
            display: inline-block;
            padding: 6px 12px;
            background-color: #e0e0e0;
            border-radius: 16px;
            font-size: 13px;
            margin-right: 8px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-chip:hover {
            background-color: #d0d0d0;
        }

        .filter-chip.active {
            background-color: #2c3240;
            color: white;
        }

        .filter-chip .remove-filter {
            margin-left: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        /* ====MODAL==== */
    </style>

    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-12">
            <div class="col-12 col-lg-auto">
                <h2 class="fw-bold m-0">Barang</h2>
            </div>

            <!-- Search Section -->
            <div class="col-12 col-lg">
                <form action="{{ route('barang.index') }}" method="GET" class="d-flex gap-2 justify-content-lg-center">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama barang..."
                        value="{{ request('search') }}" style="max-width: 400px;">
                    <input type="hidden" name="jenis" value="{{ request('jenis') }}">

                    <button type="submit" class="btn btn-asabri">
                        <i class="bi bi-search"></i>
                        <span class="d-none d-sm-inline">Cari</span>
                    </button>

                    @if(request('search') || request('jenis'))
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                            <span class="d-none d-sm-inline">Reset</span>
                        </a>
                    @endif
                </form>
            </div>

            <!-- Action Buttons Section -->
            <div class="col-12 col-lg-auto">
                <div class="d-flex gap-2 justify-content-lg-end">
                    @if(session('role') === 'admin')
                        <button class="btn btn-asabri" id="TambahBarangBtn">
                            <i class="bi bi-plus-circle"></i>
                            <span class="d-none d-md-inline">Tambah Barang</span>
                            <span class="d-inline d-md-none">Tambah</span>
                        </button>
                    @endif

                    <button class="btn btn-asabri" id="FilterJenisBtn">
                        <i class="bi bi-funnel"></i>
                        @if(session('role') === 'admin')
                            <span class="d-none d-xl-inline">Filter & Kelola Kategori</span>
                        @else
                            <span class="d-none d-md-inline">Filter Kategori</span>
                        @endif
                    </button>
                </div>
            </div>

            <!-- The Modal Tambah Barang -->
            <div id="myModal" class="modalTambah modal-sm">
                <div class="modal-content">

                    <div class="modal-body">
                        <span class="close">&times;</span>
                        <div class="cardTambah">

                            <h2 style="font-weight: bold; font-size: 25px; margin-bottom: 50px;">
                                FORM TAMBAH BARANG
                            </h2>

                            {{-- TAMPILKAN SEMUA ERROR DI ATAS FORM --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Terjadi kesalahan:</strong>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- NAMA BARANG -->
                                <label>NAMA BARANG <span class="text-danger">*</span></label>
                                <input name="nama_barang" placeholder="Value" value="{{ old('nama_barang') }}" required>

                                <!-- STOK -->
                                <label>STOK <span class="text-danger">*</span></label>
                                <input type="number" name="stok" value="{{ old('stok') }}" required>

                                <!-- MIN STOK -->
                                <label>MIN STOK <span class="text-danger">*</span></label>
                                <input type="number" name="min_stok" value="{{ old('min_stok') }}" required>

                                <!-- GAMBAR -->
                                <label>GAMBAR BARANG</label>
                                <input type="file" name="gambar" accept="image/png,image/jpeg,image/jpg,image/webp">

                                <!-- KATEGORI (jadi Jenis) -->
                                <label>JENIS <span class="text-danger">*</span></label>
                                <select name="kategori" class="form-control" required>
                                    <option value="Pinjam">Pinjam</option>
                                    <option value="Minta">Minta</option>
                                </select>

                                <!-- JENIS BARANG (Simple Dropdown) (jadi kategori) -->
                                <label>KATEGORI <span class="text-danger">*</span></label>
                                <select name="jns_barang" id="jenisBarangSelect" class="form-control" required>
                                    <option disabled selected>-- pilih jenis barang --</option>
                                    @foreach ($jenisBarang as $jenis)
                                        <option value="{{ $jenis->nama }}">{{ $jenis->nama }}</option>
                                    @endforeach
                                </select>

                                <!-- DESKRIPSI -->
                                <label>DESKRIPSI BARANG</label>
                                <textarea name="keterangan" rows="3"
                                    placeholder="Deskripsi">{{ old('keterangan') }}</textarea>

                                <!-- SUBMIT -->
                                <button type="submit" class="btn btn-asabri"
                                    style="margin-top: 20px; width: 100%; height: 45px;">
                                    Konfirmasi Penambahan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Filter Display -->
        @if(request('jenis'))
            <div class="mb-3">
                <span class="filter-chip active">
                    {{ request('jenis') }}
                    <a href="{{ route('barang.index', ['search' => request('search')]) }}"
                        class="remove-filter text-white text-decoration-none">×</a>
                </span>
            </div>
        @endif

        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            {{-- TOAST CREATE BARANG --}}
            <div id="toastCreated" class="toast text-bg-success border-0 mb-2">
                <div class="d-flex">
                    <div class="toast-body">{{ session('created') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>

            {{-- TOAST UPDATE BARANG --}}
            <div id="toastUpdated" class="toast text-bg-warning border-0 mb-2 text-white">
                <div class="d-flex">
                    <div class="toast-body">{{ session('updated') }}</div>
                    <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>

            {{-- TOAST DELETE BARANG --}}
            <div id="toastDeleted" class="toast text-bg-danger border-0 mb-2">
                <div class="d-flex">
                    <div class="toast-body">{{ session('deleted') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>

            {{-- TOAST JENIS CREATED --}}
            <div id="toastJenisCreated" class="toast text-bg-info border-0 mb-2">
                <div class="d-flex">
                    <div class="toast-body">{{ session('jenis_created') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>

            {{-- TOAST JENIS UPDATED --}}
            <div id="toastJenisUpdated" class="toast text-bg-primary border-0 mb-2">
                <div class="d-flex">
                    <div class="toast-body text-white">{{ session('jenis_updated') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>

            {{-- TOAST JENIS DELETED --}}
            <div id="toastJenisDeleted" class="toast text-bg-secondary border-0">
                <div class="d-flex">
                    <div class="toast-body text-white">{{ session('jenis_deleted') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>

        <div class="row g-3">
            @forelse($barangList as $barang)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card shadow-sm">
                            @if ($barang->gambar)
                                <img src="{{ asset('storage/' . $barang->gambar) }}" class="card-img-top"
                                    style="height: 180px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/no-image.png') }}" class="card-img-top"
                                    style="height: 180px; object-fit: cover;">
                            @endif

                            <div class="card-body p-3">
                                <span class="badge-status badge-{{ $barang->status_color }}">{{ $barang->status }}</span>
                                <h6 class="card-title mt-2 mb-1 fw-bold">{{ $barang->nama_barang }}</h6>
                                <p class="card-text text-muted small mb-3">stok: {{ $barang->stok }}</p>

                                <button class="btn btn-dark btn-sm w-100" data-barang="{{ json_encode([
                    'id' => $barang->id,
                    'nama_barang' => $barang->nama_barang,
                    'stok' => $barang->stok,
                    'min_stok' => $barang->min_stok,
                    'status' => $barang->status ?? 'Tersedia',
                    'kategori' => $barang->kategori ?? '',
                    'jns_barang' => $barang->jns_barang ?? '',
                    'keterangan' => $barang->keterangan ?? '',
                    'gambar' => $barang->gambar ? asset('storage/' . $barang->gambar) : asset('images/no-image.png')
                ]) }}" onclick="showBarangInfoSafe(this)">
                                    Info Barang
                                </button>
                            </div>
                        </div>
                    </div>
            @empty
                <div class="col-12 text-center py-5" style="margin-top: 150px;">
                    <h5 class="text-muted mt-3">Tidak Ada Barang</h5>
                    <p class="text-muted" style="{{ session('role') === 'admin' ? '' : 'pointer-events:none; opacity:0;' }}">
                        @if(request('jenis'))
                            Tidak ada barang dengan jenis "{{ request('jenis') }}"
                        @else
                            Silakan tambah barang terlebih dahulu
                        @endif
                    </p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- MODAL FILTER & KELOLA JENIS -->
    <div class="modal fade" id="filterJenisModal" tabindex="-1" style="margin-left: 180px;">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        @if(session('role') === 'admin')
                            Filter & Kelola Jenis Barang
                        @else
                            Filter Jenis Barang
                        @endif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Filter Section -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Filter Berdasarkan Jenis</h6>
                        <div id="filterChipsContainer">
                            <a href="{{ route('barang.index', ['search' => request('search')]) }}"
                                class="filter-chip {{ !request('jenis') ? 'active' : '' }}">
                                Semua Barang
                            </a>
                            @foreach ($jenisBarang as $jenis)
                                <a href="{{ route('barang.index', ['jenis' => $jenis->nama, 'search' => request('search')]) }}"
                                    class="filter-chip {{ request('jenis') === $jenis->nama ? 'active' : '' }}">
                                    {{ $jenis->nama }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    @if(session('role') === 'admin')
                        <hr>

                        <!-- CRUD Section (Admin Only) -->
                        <div>
                            <h6 class="fw-bold mb-3">Kelola Jenis Barang</h6>

                            <!-- Add New Jenis Form -->
                            <div class="mb-3">
                                <div class="input-group">
                                    <input type="text" id="newJenisInput" class="form-control"
                                        placeholder="Nama jenis barang baru...">
                                    <button type="button" class="btn btn-asabri" id="btnAddJenis">Tambah</button>
                                </div>
                            </div>

                            <!-- List of Existing Jenis -->
                            @if($jenisBarang->count() > 0)
                                <div class="jenis-list" id="jenisListContainer">
                                    @foreach ($jenisBarang as $jenis)
                                        <div class="jenis-item" data-id="{{ $jenis->id }}">
                                            <span class="jenis-item-name">{{ $jenis->nama }}</span>
                                            <div class="jenis-item-actions">
                                                <button type="button" class="btn-jenis-action btn-jenis-edit"
                                                    onclick="editJenis({{ $jenis->id }}, '{{ addslashes($jenis->nama) }}')">
                                                    Edit
                                                </button>
                                                <button type="button" class="btn-jenis-action btn-jenis-delete"
                                                    onclick="deleteJenis({{ $jenis->id }}, '{{ addslashes($jenis->nama) }}')">
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted text-center" style="font-size: 13px; margin-top: 10px;">Belum ada jenis barang
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT JENIS -->
    <div class="modal fade" id="editJenisModal" tabindex="-1" style="z-index: 10500;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Jenis Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formEditJenis" method="POST">
                        @csrf
                        @method('PUT')
                        <label>Nama Jenis Barang</label>
                        <input type="text" id="editJenisNama" name="nama" class="form-control" required>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btnSaveEditJenis">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DELETE JENIS -->
    <div class="modal fade" id="deleteJenisModal" tabindex="-1" style="z-index: 10500;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <h5 class="mb-3 fw-bold">Hapus Jenis Barang?</h5>
                    <p id="deleteJenisName" class="text-muted"></p>

                    <form id="formDeleteJenis" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger w-100 mb-2">Ya, Hapus</button>
                        <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">
                            Batal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Item Info -->
    <div class="modal fade" id="barangModal" tabindex="-1" aria-labelledby="barangModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="barangModalLabel">Info Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img id="modalGambar" src="" alt="Gambar Barang"
                        style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px;"><br>
                    <p><strong>Nama Barang:</strong> <span id="modalNama"></span></p>
                    <p><strong>Stok:</strong> <span id="modalQty"></span></p>
                    <p><strong>Kategori:</strong> <span id="modalKategori" data-kategori=""></span></p>
                    <p><strong>Deskripsi:</strong> <span id="modalDeskripsi"></span></p>

                    <!-- HIDDEN SPAN UNTUK MIN STOK -->
                    <p style="display:none;"><strong>Jenis Barang:</strong> <span id="modalJenisBarang"></span></p>
                    <p style="display:none;"><strong>Status:</strong> <span id="modalStatus" data-status=""
                            style="display:none;"></span></p>
                    <span id="modalMinStok" style="display:none;"></span>
                </div>
                <div class="modal-footer">
                    <button id="deleteBtn" type="button" class="btn btn-danger"
                        style="{{ session('role') === 'admin' ? '' : 'display:none' }}">Delete</button>
                    <button id="btnEdit" type="button" class="btn btn-primary"
                        style="{{ session('role') === 'admin' ? '' : 'display:none' }}">Edit</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT BARANG --}}
    <div id="myModalEdit" class="modalEdit">
        <div class="modal-content">
            <div class="modal-header">
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <div class="cardEdit">
                    <h2 style="font-weight: bold; font-size: 25px; margin-bottom: 50px;">EDIT BARANG</h2>

                    <form id="formEditBarang" method="POST" enctype="multipart/form-data" action="">
                        @csrf
                        @method('PUT')

                        <!-- Nama -->
                        <label>NAMA BARANG</label>
                        <input id="editNama" name="nama_barang" required>

                        <!-- Stok -->
                        <label>STOK</label>
                        <input id="editStok" name="stok" type="text" required pattern="[0-9]+"
                            title="Hanya angka yang diperbolehkan">

                        <!-- MIN STOK -->
                        <label>MIN STOK</label>
                        <input id="editMinStok" name="min_stok" type="text" required pattern="[0-9]+"
                            title="Hanya angka yang diperbolehkan">

                        <!-- Gambar -->
                        <label>GAMBAR BARANG</label>
                        <input type="file" name="gambar" accept="image/png,image/jpeg,image/jpg,image/webp">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>

                        <!-- KATEGORI (jadi Jenis)-->
                        <label>JENIS <span class="text-danger">*</span></label>
                        <select id="editKategori" name="kategori" class="form-control" required>
                            <option value="Pinjam">Pinjam</option>
                            <option value="Minta">Minta</option>
                        </select>

                        <!-- JENIS BARANG (jadi Kategori) (Simple Dropdown) -->
                        <label>KATEGORI <span class="text-danger">*</span></label>
                        <select name="jns_barang" id="jenisBarangSelectEdit" class="form-control" required>
                            <option disabled selected>-- pilih jenis barang --</option>
                            @foreach ($jenisBarang as $jenis)
                                <option value="{{ $jenis->nama }}">{{ $jenis->nama }}</option>
                            @endforeach
                        </select>

                        <!-- Deskripsi -->
                        <label>DESKRIPSI BARANG</label>
                        <textarea id="editDeskripsi" name="keterangan" rows="3"></textarea>

                        <!-- Submit -->
                        <button type="submit" class="btn btn-asabri" style="margin-top: 20px; width: 100%; height: 45px;">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI DELETE BARANG -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <h5 class="mb-3 fw-bold">Apakah anda yakin ingin menghapus barang?</h5>

                    <form id="formDeleteBarang" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger w-100 mb-2">Ya, Hapus</button>
                        <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">
                            Batal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Script untuk Toast Notifications --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            @if(session('created'))
                new bootstrap.Toast(document.getElementById('toastCreated')).show();
            @endif

            @if(session('updated'))
                new bootstrap.Toast(document.getElementById('toastUpdated')).show();
            @endif

            @if(session('deleted'))
                new bootstrap.Toast(document.getElementById('toastDeleted')).show();
            @endif

            @if(session('jenis_created'))
                new bootstrap.Toast(document.getElementById('toastJenisCreated')).show();
            @endif

            @if(session('jenis_updated'))
                new bootstrap.Toast(document.getElementById('toastJenisUpdated')).show();
            @endif

            @if(session('jenis_deleted'))
                new bootstrap.Toast(document.getElementById('toastJenisDeleted')).show();
            @endif
                });
    </script>

    {{-- Script untuk Error Handling --}}
    @if ($errors->any())
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const isEditError = {{ old('_method') === 'PUT' ? 'true' : 'false' }};
                if (!isEditError) {
                    document.getElementById('myModal').style.display = 'block';
                }
            });
        </script>
    @endif

    {{-- Script Utama --}}
    <script>
        function showBarangInfoSafe(button) {
            const data = JSON.parse(button.getAttribute('data-barang'));

            document.getElementById("modalGambar").src = data.gambar;
            document.getElementById("modalNama").textContent = data.nama_barang;
            document.getElementById("modalQty").textContent = data.stok;
            document.getElementById("modalMinStok").textContent = data.min_stok;
            document.getElementById("modalStatus").textContent = data.status;
            document.getElementById("modalStatus").setAttribute("data-status", data.status);
            document.getElementById("modalKategori").textContent = data.kategori;
            document.getElementById("modalKategori").setAttribute("data-kategori", data.kategori);
            document.getElementById("modalJenisBarang").textContent = data.jns_barang;
            document.getElementById("modalDeskripsi").textContent = data.keterangan;

            document.getElementById("btnEdit").setAttribute("data-id", data.id);
            document.getElementById("deleteBtn").setAttribute("data-id", data.id);

            const modal = new bootstrap.Modal(document.getElementById("barangModal"));
            modal.show();
        }

        // Get the modal
        var modal = document.getElementById("myModal");
        var btn = document.getElementById("TambahBarangBtn");
        var span = document.getElementsByClassName("close")[0];

        // Open modal when button clicked
        btn.onclick = function () {
            modal.style.display = "block";
            document.body.style.overflow = "hidden";
        }

        // Close modal when X clicked
        span.onclick = function () {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        }

        // Close modal when clicking outside
        window.onclick = function (event) {
            if (event.target == modal) {
                modal.style.display = "none";
                document.body.style.overflow = "auto";
            }
            if (event.target == modalEdit) {
                modalEdit.style.display = "none";
                document.body.style.overflow = "auto";
            }
        }

        // MODAL EDIT
        var modalEdit = document.getElementById("myModalEdit");
        var spanEdit = document.querySelector("#myModalEdit .close");

        spanEdit.onclick = function () {
            modalEdit.style.display = "none";
            document.body.style.overflow = "auto";
        }

        /* === EDIT FUNCTIONALITY === */
        @if (session('role') === 'admin')
            document.getElementById("btnEdit").addEventListener("click", function () {
                const id = this.dataset.id;
                if (!id) {
                    alert("ID barang tidak ditemukan!");
                    return;
                }

                document.getElementById("editNama").value = document.getElementById("modalNama").innerText;
                document.getElementById("editStok").value = parseInt(
                    document.getElementById("modalQty").innerText.replace(/\D/g, ''));
                document.getElementById("editMinStok").value = parseInt(
                    document.getElementById("modalMinStok").innerText.replace(/\D/g, ''));
                document.getElementById("editKategori").value = document.getElementById("modalKategori").innerText.trim();

                const jenisBarang = document.getElementById("modalJenisBarang") ? document.getElementById("modalJenisBarang").innerText : '';
                if (jenisBarang) {
                    document.getElementById("jenisBarangSelectEdit").value = jenisBarang;
                }

                document.getElementById("editDeskripsi").value = document.getElementById("modalDeskripsi").innerText;

                document.getElementById("formEditBarang").action = "/barang/" + id;

                bootstrap.Modal.getInstance(document.getElementById("barangModal")).hide();
                document.getElementById("myModalEdit").style.display = "block";
                document.body.style.overflow = "hidden";
            });
        @endif

        document.querySelector("#myModalEdit .close").onclick = function () {
            document.getElementById("myModalEdit").style.display = "none";
            document.body.style.overflow = "auto";
        };

        /* === DELETE FUNCTIONALITY === */
        @if (session('role') === 'admin')
            document.getElementById("deleteBtn").addEventListener("click", function () {
                const id = this.dataset.id;

                if (!id) {
                    alert("ID barang tidak ditemukan!");
                    return;
                }

                document.getElementById("formDeleteBarang").action = "/barang/" + id;
                bootstrap.Modal.getInstance(document.getElementById("barangModal")).hide();
                new bootstrap.Modal(document.getElementById("confirmDeleteModal")).show();
            });
        @endif

        document.getElementById("formEditBarang").addEventListener("submit", function (e) {
            let stokInput = document.getElementById("editStok");
            let minStokInput = document.getElementById("editMinStok");

            stokInput.value = parseInt(stokInput.value) || 0;
            minStokInput.value = parseInt(minStokInput.value) || 0;
        });

        /* === FILTER JENIS BUTTON === */
        document.getElementById("FilterJenisBtn").addEventListener("click", function () {
            const filterModal = new bootstrap.Modal(document.getElementById("filterJenisModal"));
            filterModal.show();
        });

        /* === JENIS BARANG CRUD FUNCTIONALITY === */

        // Add New Jenis (AJAX - No Refresh) - Admin Only
        @if(session('role') === 'admin')
            document.getElementById("btnAddJenis").addEventListener("click", async function () {
                const input = document.getElementById("newJenisInput");
                const nama = input.value.trim();

                if (!nama) {
                    alert("Nama jenis barang tidak boleh kosong!");
                    return;
                }

                try {
                    const response = await fetch("/jenis-barang", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                            "Accept": "application/json"
                        },
                        body: JSON.stringify({ nama: nama })
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Add to dropdowns
                        const select = document.getElementById("jenisBarangSelect");
                        const selectEdit = document.getElementById("jenisBarangSelectEdit");

                        const option = document.createElement("option");
                        option.value = result.jenis.nama;
                        option.textContent = result.jenis.nama;
                        select.appendChild(option);

                        const optionEdit = document.createElement("option");
                        optionEdit.value = result.jenis.nama;
                        optionEdit.textContent = result.jenis.nama;
                        selectEdit.appendChild(optionEdit);

                        // Add to filter chips
                        const filterContainer = document.getElementById("filterChipsContainer");
                        const currentSearch = "{{ request('search') }}";
                        const newChip = document.createElement("a");
                        newChip.href = `/barang?jenis=${encodeURIComponent(result.jenis.nama)}${currentSearch ? '&search=' + currentSearch : ''}`;
                        newChip.className = "filter-chip";
                        newChip.textContent = result.jenis.nama;
                        filterContainer.appendChild(newChip);

                        // Add to list
                        let listContainer = document.getElementById("jenisListContainer");
                        if (!listContainer) {
                            const emptyMessage = document.querySelector('.text-muted.text-center');
                            if (emptyMessage) emptyMessage.remove();

                            listContainer = document.createElement("div");
                            listContainer.className = "jenis-list";
                            listContainer.id = "jenisListContainer";
                            document.querySelector('#filterJenisModal .modal-body > div:last-child').appendChild(listContainer);
                        }

                        const jenisItem = document.createElement("div");
                        jenisItem.className = "jenis-item";
                        jenisItem.setAttribute("data-id", result.jenis.id);
                        jenisItem.innerHTML = `
                                        <span class="jenis-item-name">${result.jenis.nama}</span>
                                        <div class="jenis-item-actions">
                                            <button type="button" class="btn-jenis-action btn-jenis-edit" onclick="editJenis(${result.jenis.id}, '${result.jenis.nama.replace(/'/g, "\\'")}')">
                                                Edit
                                            </button>
                                            <button type="button" class="btn-jenis-action btn-jenis-delete" onclick="deleteJenis(${result.jenis.id}, '${result.jenis.nama.replace(/'/g, "\\'")}')">
                                                Hapus
                                            </button>
                                        </div>
                                    `;
                        listContainer.appendChild(jenisItem);

                        input.value = "";
                        showToast("Jenis barang berhasil ditambahkan!", "success");
                    } else {
                        alert(result.message || "Gagal menambahkan jenis barang");
                    }
                } catch (error) {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan saat menambahkan jenis barang");
                }
            });
        @endif

        // Edit Jenis (AJAX - No Refresh) - Admin Only
        window.editJenis = function(id, nama) {
            @if(session('role') === 'admin')
                document.getElementById("editJenisNama").value = nama;
                document.getElementById("formEditJenis").setAttribute("data-id", id);

                const editModal = new bootstrap.Modal(document.getElementById("editJenisModal"));
                editModal.show();
            @endif
                }

        @if(session('role') === 'admin')
            document.getElementById("btnSaveEditJenis").addEventListener("click", async function () {
                const id = document.getElementById("formEditJenis").getAttribute("data-id");
                const nama = document.getElementById("editJenisNama").value.trim();

                if (!nama) {
                    alert("Nama jenis barang tidak boleh kosong!");
                    return;
                }

                try {
                    const response = await fetch(`/jenis-barang/${id}`, {
                        method: "PUT",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                            "Accept": "application/json"
                        },
                        body: JSON.stringify({ nama: nama })
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Update dropdowns
                        const select = document.getElementById("jenisBarangSelect");
                        const selectEdit = document.getElementById("jenisBarangSelectEdit");
                        const currentSelectedValue = selectEdit.value;

                        [select, selectEdit].forEach(dropdown => {
                            const options = dropdown.querySelectorAll("option");
                            options.forEach(option => {
                                if (option.value === result.oldNama) {
                                    option.value = result.jenis.nama;
                                    option.textContent = result.jenis.nama;
                                }
                            });
                        });

                        if (currentSelectedValue === result.oldNama) {
                            selectEdit.value = result.jenis.nama;
                        }

                        // Update filter chips
                        const filterChips = document.querySelectorAll('.filter-chip');
                        filterChips.forEach(chip => {
                            if (chip.textContent.trim() === result.oldNama) {
                                const currentSearch = "{{ request('search') }}";
                                chip.href = `/barang?jenis=${encodeURIComponent(result.jenis.nama)}${currentSearch ? '&search=' + currentSearch : ''}`;
                                chip.textContent = result.jenis.nama;
                            }
                        });

                        // Update in list
                        const jenisItem = document.querySelector(`#jenisListContainer .jenis-item[data-id="${id}"]`);
                        if (jenisItem) {
                            jenisItem.querySelector(".jenis-item-name").textContent = result.jenis.nama;
                            const editBtn = jenisItem.querySelector(".btn-jenis-edit");
                            editBtn.setAttribute("onclick", `editJenis(${id}, '${result.jenis.nama.replace(/'/g, "\\'")}')`);
                            const deleteBtn = jenisItem.querySelector(".btn-jenis-delete");
                            deleteBtn.setAttribute("onclick", `deleteJenis(${id}, '${result.jenis.nama.replace(/'/g, "\\'")}')`);
                        }

                        bootstrap.Modal.getInstance(document.getElementById("editJenisModal")).hide();
                        showToast("Jenis barang berhasil diupdate!", "warning");
                    } else {
                        alert(result.message || "Gagal mengupdate jenis barang");
                    }
                } catch (error) {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan saat mengupdate jenis barang");
                }
            });
        @endif

        // Delete Jenis (AJAX - No Refresh) - Admin Only
        window.deleteJenis = function(id, nama) {
            @if(session('role') === 'admin')
                document.getElementById("deleteJenisName").textContent = nama;
                document.getElementById("formDeleteJenis").setAttribute("data-id", id);

                const deleteModal = new bootstrap.Modal(document.getElementById("deleteJenisModal"));
                deleteModal.show();
            @endif
                }

        @if(session('role') === 'admin')
            document.getElementById("formDeleteJenis").addEventListener("submit", async function (e) {
                e.preventDefault();

                const id = this.getAttribute("data-id");

                try {
                    const response = await fetch(`/jenis-barang/${id}`, {
                        method: "DELETE",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                            "Accept": "application/json"
                        }
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Remove from dropdowns
                        const select = document.getElementById("jenisBarangSelect");
                        const selectEdit = document.getElementById("jenisBarangSelectEdit");
                        const currentSelectedValue = selectEdit.value;

                        [select, selectEdit].forEach(dropdown => {
                            const options = dropdown.querySelectorAll("option");
                            options.forEach(option => {
                                if (option.value === result.deletedNama) {
                                    option.remove();
                                }
                            });
                        });

                        if (currentSelectedValue === result.deletedNama) {
                            selectEdit.selectedIndex = 0;
                        }

                        // Remove from filter chips
                        const filterChips = document.querySelectorAll('.filter-chip');
                        filterChips.forEach(chip => {
                            if (chip.textContent.trim() === result.deletedNama) {
                                chip.remove();
                            }
                        });

                        // Remove from list
                        const jenisItem = document.querySelector(`#jenisListContainer .jenis-item[data-id="${id}"]`);
                        if (jenisItem) {
                            jenisItem.remove();
                        }

                        // Check if list is empty
                        const listContainer = document.getElementById("jenisListContainer");
                        if (listContainer && listContainer.children.length === 0) {
                            listContainer.remove();
                            const emptyMsg = document.createElement("p");
                            emptyMsg.className = "text-muted text-center";
                            emptyMsg.style.fontSize = "13px";
                            emptyMsg.style.marginTop = "10px";
                            emptyMsg.textContent = "Belum ada jenis barang";
                            document.querySelector('#filterJenisModal .modal-body > div:last-child').appendChild(emptyMsg);
                        }

                        bootstrap.Modal.getInstance(document.getElementById("deleteJenisModal")).hide();
                        showToast("Jenis barang berhasil dihapus!", "danger");
                    } else {
                        alert(result.message || "Gagal menghapus jenis barang");
                    }
                } catch (error) {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan saat menghapus jenis barang");
                }
            });
        @endif

        // Helper function for toast notifications
        function showToast(message, type) {
            const toastHtml = `
                        <div class="toast text-bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="d-flex">
                                <div class="toast-body">${message}</div>
                                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                            </div>
                        </div>
                    `;

            const container = document.querySelector('.toast-container');
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = toastHtml;
            const toastElement = tempDiv.firstElementChild;
            container.appendChild(toastElement);

            const toast = new bootstrap.Toast(toastElement);
            toast.show();

            toastElement.addEventListener('hidden.bs.toast', () => {
                toastElement.remove();
            });
        }
    </script>

    @if(session('role') !== "admin")
        <script>
            document.getElementById("FilterJenisBtn").addEventListener("click", function () {
                const filterModal = new bootstrap.Modal(document.getElementById("filterJenisModal"));
                filterModal.show();
            });
        </script>
    @endif

@endsection
