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

        /* Jenis Barang Dropdown Styles */
        .jenis-dropdown-container {
            position: relative;
        }

        .jenis-dropdown-wrapper {
            display: flex;
            gap: 8px;
            align-items: stretch;
        }

        .jenis-dropdown-wrapper select {
            flex: 1;
        }

        .btn-add-jenis {
            width: 40px;
            height: 42px;
            background-color: #2c3240;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s;
        }

        .btn-add-jenis:hover {
            background-color: #1a1f2e;
        }

        .jenis-list {
            margin-top: 15px;
            max-height: 200px;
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
    </style>

    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-12">
            <h2 class="fw-bold m-0">Barang</h2>

            <!-- SEARCH BAR -->
            <form action="{{ route('barang.index') }}" method="GET" class="d-flex gap-2"
                style="flex: 1; max-width: 400px; margin: 0 20px;">
                <input type="text" name="search" class="form-control" placeholder="Cari nama barang..."
                    value="{{ request('search') }}">
                <button type="submit" class="btn btn-asabri">Cari</button>
                @if(request('search'))
                    <a href="{{ route('barang.index') }}" class="btn btn-asabri">Reset</a>
                @endif
            </form>

            <div class="d-flex gap-2">
                <button class="btn btn-asabri" id="FilterJenisBtn"
                    style="{{ session('role') === 'admin' ? '' : 'pointer-events:none; opacity:0;' }}">
                    Filter Jenis
                </button>

                <button class="btn btn-asabri" id="TambahBarangBtn"
                    style="{{ session('role') === 'admin' ? '' : 'pointer-events:none; opacity:0;' }}">
                    Tambah Barang
                </button>
            </div>

            <!-- The Modal Tambah Barang -->
            <div id="myModal" class="modalTambah">
                <div class="modal-content">
                    <div class="modal-header">
                        <span class="close">&times;</span>
                    </div>

                    <div class="modal-body">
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

                                <!-- KATEGORI -->
                                <label>KATEGORI <span class="text-danger">*</span></label>
                                <select name="kategori" class="form-control" required>
                                    <option value="Pinjam">Pinjam</option>
                                    <option value="Minta">Minta</option>
                                </select>

                                <!-- JENIS BARANG WITH CRUD -->
                                <label>JENIS BARANG <span class="text-danger">*</span></label>
                                <div class="jenis-dropdown-container">
                                    <div class="jenis-dropdown-wrapper">
                                        <select name="jns_barang" id="jenisBarangSelect" class="form-control" required>
                                            <option disabled selected>-- pilih jenis barang --</option>
                                            @foreach ($jenisBarang as $jenis)
                                                <option value="{{ $jenis->nama }}">{{ $jenis->nama }}</option>
                                            @endforeach
                                        </select>
                                        <button type="button" class="btn-add-jenis" id="btnOpenJenisManager">
                                            +
                                        </button>
                                    </div>

                                    <!-- Jenis Management Section (Hidden by default) -->
                                    <div id="jenisManagementSection" style="display: none;">
                                        <div style="margin-top: 15px; padding: 15px; background-color: #f0f0f0; border-radius: 6px;">
                                            <h6 style="margin-bottom: 15px; font-weight: bold;">Kelola Jenis Barang</h6>

                                            <!-- Add New Jenis Form -->
                                            <div style="margin-bottom: 15px;">
                                                <input type="text" id="newJenisInput" class="form-control" placeholder="Nama jenis barang baru..." style="margin-bottom: 8px;">
                                                <button type="button" class="btn btn-primary btn-sm" id="btnAddJenis">Tambah Jenis</button>
                                            </div>

                                            <!-- List of Existing Jenis (Only show if jenis exists) -->
                                            @if($jenisBarang->count() > 0)
                                            <div class="jenis-list" id="jenisListContainer">
                                                @foreach ($jenisBarang as $jenis)
                                                    <div class="jenis-item" data-id="{{ $jenis->id }}">
                                                        <span class="jenis-item-name">{{ $jenis->nama }}</span>
                                                        <div class="jenis-item-actions">
                                                            <button type="button" class="btn-jenis-action btn-jenis-edit" onclick="editJenis({{ $jenis->id }}, '{{ addslashes($jenis->nama) }}')">
                                                                Edit
                                                            </button>
                                                            <button type="button" class="btn-jenis-action btn-jenis-delete" onclick="deleteJenis({{ $jenis->id }}, '{{ addslashes($jenis->nama) }}')">
                                                                Hapus
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            @else
                                            <p class="text-muted text-center" style="font-size: 13px; margin-top: 10px;">Belum ada jenis barang</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- DESKRIPSI -->
                                <label>DESKRIPSI BARANG</label>
                                <textarea name="keterangan" rows="3" placeholder="Deskripsi">{{ old('keterangan') }}</textarea>

                                <!-- SUBMIT -->
                                <button type="submit" class="btn btn-asabri" style="margin-top: 20px; width: 100%; height: 45px;">
                                    Konfirmasi Penambahan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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

                            <button class="btn btn-dark btn-sm w-100" onclick="showBarangInfo(
                                                {{ $barang->id }},
                                                '{{ addslashes($barang->nama_barang) }}',
                                                {{ $barang->stok }},
                                                {{ $barang->min_stok }},
                                                '{{ $barang->status }}',
                                                '{{ $barang->kategori }}',
                                                '{{ addslashes($barang->jns_barang ?? '') }}',
                                                '{{ addslashes($barang->keterangan ?? '') }}',
                                                '{{ $barang->gambar ? asset('storage/' . $barang->gambar) : asset('images/no-image.png') }}'
                                                )">
                                Info Barang
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5" style="margin-top: 150px;">
                    <h5 class="text-muted mt-3">Tidak Ada Barang</h5>
                    <p class="text-muted" style="{{ session('role') === 'admin' ? '' : 'pointer-events:none; opacity:0;' }}">Silakan tambah barang terlebih dahulu</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- MODAL EDIT JENIS (Moved to top) -->
    <div class="modal fade" id="editJenisModal" tabindex="-1" style="z-index: 10000;">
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

    <!-- MODAL DELETE JENIS (Moved to top) -->
    <div class="modal fade" id="deleteJenisModal" tabindex="-1" style="z-index: 10000;">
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
                    <p style="display:none;"><strong>Status:</strong> <span id="modalStatus" data-status="" style="display:none;"></span></p>
                    <span id="modalMinStok" style="display:none;"></span>
                </div>
                <div class="modal-footer">
                    <button id="deleteBtn" type="button" class="btn btn-danger" style="{{ session('role') === 'admin' ? '' : 'display:none' }}">Delete</button>
                    <button id="btnEdit" type="button" class="btn btn-primary" style="{{ session('role') === 'admin' ? '' : 'display:none' }}">Edit</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
                        <input id="editStok" name="stok" type="text" required pattern="[0-9]+" title="Hanya angka yang diperbolehkan">

                        <!-- MIN STOK -->
                        <label>MIN STOK</label>
                        <input id="editMinStok" name="min_stok" type="text" required pattern="[0-9]+" title="Hanya angka yang diperbolehkan">

                        <!-- Gambar -->
                        <label>GAMBAR BARANG</label>
                        <input type="file" name="gambar" accept="image/png,image/jpeg,image/jpg,image/webp">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>

                        <!-- KATEGORI -->
                        <label>KATEGORI <span class="text-danger">*</span></label>
                        <select id="editKategori" name="kategori" class="form-control" required>
                            <option value="Pinjam">Pinjam</option>
                            <option value="Minta">Minta</option>
                        </select>

                        <!-- JENIS BARANG WITH CRUD (Same as Add Modal) -->
                        <label>JENIS BARANG <span class="text-danger">*</span></label>
                        <div class="jenis-dropdown-container">
                            <div class="jenis-dropdown-wrapper">
                                <select name="jns_barang" id="jenisBarangSelectEdit" class="form-control" required>
                                    <option disabled selected>-- pilih jenis barang --</option>
                                    @foreach ($jenisBarang as $jenis)
                                        <option value="{{ $jenis->nama }}">{{ $jenis->nama }}</option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn-add-jenis" id="btnOpenJenisManagerEdit">
                                    +
                                </button>
                            </div>

                            <!-- Jenis Management Section (Hidden by default) -->
                            <div id="jenisManagementSectionEdit" style="display: none;">
                                <div style="margin-top: 15px; padding: 15px; background-color: #f0f0f0; border-radius: 6px;">
                                    <h6 style="margin-bottom: 15px; font-weight: bold;">Kelola Jenis Barang</h6>

                                    <!-- Add New Jenis Form -->
                                    <div style="margin-bottom: 15px;">
                                        <input type="text" id="newJenisInputEdit" class="form-control" placeholder="Nama jenis barang baru..." style="margin-bottom: 8px;">
                                        <button type="button" class="btn btn-asabri btn-sm" id="btnAddJenisEdit">Tambah Jenis</button>
                                    </div>

                                    <!-- List of Existing Jenis (Only show if jenis exists) -->
                                    @if($jenisBarang->count() > 0)
                                    <div class="jenis-list" id="jenisListContainerEdit">
                                        @foreach ($jenisBarang as $jenis)
                                            <div class="jenis-item" data-id="{{ $jenis->id }}">
                                                <span class="jenis-item-name">{{ $jenis->nama }}</span>
                                                <div class="jenis-item-actions">
                                                    <button type="button" class="btn-jenis-action btn-jenis-edit" onclick="editJenisFromEdit({{ $jenis->id }}, '{{ addslashes($jenis->nama) }}')">
                                                        Edit
                                                    </button>
                                                    <button type="button" class="btn-jenis-action btn-jenis-delete" onclick="deleteJenisFromEdit({{ $jenis->id }}, '{{ addslashes($jenis->nama) }}')">
                                                        Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <p class="text-muted text-center" style="font-size: 13px; margin-top: 10px;">Belum ada jenis barang</p>
                                    @endif
                                </div>
                            </div>
                        </div>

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
            // Restore form data if modal should stay open
            if (sessionStorage.getItem('keepModalOpen') === 'true') {
                const savedData = sessionStorage.getItem('barangFormData');
                if (savedData) {
                    const formData = JSON.parse(savedData);

                    // Restore form values
                    if (formData.nama_barang) document.querySelector('[name="nama_barang"]').value = formData.nama_barang;
                    if (formData.stok) document.querySelector('[name="stok"]').value = formData.stok;
                    if (formData.min_stok) document.querySelector('[name="min_stok"]').value = formData.min_stok;
                    if (formData.kategori) document.querySelector('[name="kategori"]').value = formData.kategori;
                    if (formData.jns_barang) document.getElementById('jenisBarangSelect').value = formData.jns_barang;
                    if (formData.keterangan) document.querySelector('[name="keterangan"]').value = formData.keterangan;

                    // Clear session storage
                    sessionStorage.removeItem('barangFormData');
                    sessionStorage.removeItem('keepModalOpen');

                    // Keep modal open
                    document.getElementById('myModal').style.display = 'block';
                    document.body.style.overflow = 'hidden';
                }
            }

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
        function showBarangInfo(id, nama, stok, minStok, status, kategori, jenisBarang, keterangan, gambar) {
            document.getElementById("modalGambar").src = gambar;
            document.getElementById("modalNama").textContent = nama;
            document.getElementById("modalQty").textContent = stok;
            document.getElementById("modalMinStok").textContent = minStok;
            document.getElementById("modalStatus").textContent = status;
            document.getElementById("modalStatus").setAttribute("data-status", status);
            document.getElementById("modalKategori").textContent = kategori;
            document.getElementById("modalKategori").setAttribute("data-kategori", kategori);
            document.getElementById("modalJenisBarang").textContent = jenisBarang;
            document.getElementById("modalDeskripsi").textContent = keterangan;

            document.getElementById("btnEdit").setAttribute("data-id", id);
            document.getElementById("deleteBtn").setAttribute("data-id", id);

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
        window.onclick = function(event) {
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

                // Get jns_barang from the modal (we need to add this to the showBarangInfo function)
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

        document.getElementById("formEditBarang").addEventListener("submit", function(e) {
            let stokInput = document.getElementById("editStok");
            let minStokInput = document.getElementById("editMinStok");

            stokInput.value = parseInt(stokInput.value) || 0;
            minStokInput.value = parseInt(minStokInput.value) || 0;
        });

        /* === JENIS BARANG CRUD FUNCTIONALITY === */

        // Toggle Jenis Management Section (Add Modal)
        document.getElementById("btnOpenJenisManager").addEventListener("click", function() {
            const section = document.getElementById("jenisManagementSection");
            section.style.display = section.style.display === "none" ? "block" : "none";
        });

        // Toggle Jenis Management Section (Edit Modal)
        document.getElementById("btnOpenJenisManagerEdit").addEventListener("click", function() {
            const section = document.getElementById("jenisManagementSectionEdit");
            section.style.display = section.style.display === "none" ? "block" : "none";
        });

        // Add New Jenis (with form data preservation)
        document.getElementById("btnAddJenis").addEventListener("click", function() {
            const input = document.getElementById("newJenisInput");
            const nama = input.value.trim();

            if (!nama) {
                alert("Nama jenis barang tidak boleh kosong!");
                return;
            }

            // Save current form data to sessionStorage
            const formData = {
                nama_barang: document.querySelector('[name="nama_barang"]').value,
                stok: document.querySelector('[name="stok"]').value,
                min_stok: document.querySelector('[name="min_stok"]').value,
                kategori: document.querySelector('[name="kategori"]').value,
                jns_barang: document.getElementById('jenisBarangSelect').value,
                keterangan: document.querySelector('[name="keterangan"]').value
            };
            sessionStorage.setItem('barangFormData', JSON.stringify(formData));
            sessionStorage.setItem('keepModalOpen', 'true');

            // Create form and submit
            const form = document.createElement("form");
            form.method = "POST";
            form.action = "/jenis-barang"; // Use your route here

            const csrfToken = document.createElement("input");
            csrfToken.type = "hidden";
            csrfToken.name = "_token";
            csrfToken.value = document.querySelector('meta[name="csrf-token"]').content;

            const namaInput = document.createElement("input");
            namaInput.type = "hidden";
            namaInput.name = "nama";
            namaInput.value = nama;

            form.appendChild(csrfToken);
            form.appendChild(namaInput);
            document.body.appendChild(form);
            form.submit();
        });

        // Edit Jenis (AJAX - No Refresh) - FIXED VERSION
        window.editJenis = function(id, nama) {
            document.getElementById("editJenisNama").value = nama;
            document.getElementById("formEditJenis").setAttribute("data-id", id);

            const editModal = new bootstrap.Modal(document.getElementById("editJenisModal"));
            editModal.show();
        }

        document.getElementById("btnSaveEditJenis").addEventListener("click", async function() {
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
                        "Accept": "application/json" // FIXED: Added Accept header
                    },
                    body: JSON.stringify({ nama: nama })
                });

                const result = await response.json();

                if (result.success) {
                    // Update dropdown (both Add and Edit modals)
                    const select = document.getElementById("jenisBarangSelect");
                    const selectEdit = document.getElementById("jenisBarangSelectEdit");

                    // FIXED: Store currently selected value before updating
                    const currentSelectedValue = selectEdit.value;

                    const options = select.querySelectorAll("option");
                    options.forEach(option => {
                        if (option.value === result.oldNama) {
                            option.value = result.jenis.nama;
                            option.textContent = result.jenis.nama;
                        }
                    });

                    const optionsEdit = selectEdit.querySelectorAll("option");
                    optionsEdit.forEach(option => {
                        if (option.value === result.oldNama) {
                            option.value = result.jenis.nama;
                            option.textContent = result.jenis.nama;
                        }
                    });

                    // FIXED: Restore selected value if it was the edited item
                    if (currentSelectedValue === result.oldNama) {
                        selectEdit.value = result.jenis.nama;
                    }

                    // Update in both lists
                    const jenisItem = document.querySelector(`#jenisListContainer .jenis-item[data-id="${id}"]`);
                    if (jenisItem) {
                        jenisItem.querySelector(".jenis-item-name").textContent = result.jenis.nama;
                        const editBtn = jenisItem.querySelector(".btn-jenis-edit");
                        editBtn.setAttribute("onclick", `editJenis(${id}, '${result.jenis.nama.replace(/'/g, "\\'")}')`);
                        const deleteBtn = jenisItem.querySelector(".btn-jenis-delete");
                        deleteBtn.setAttribute("onclick", `deleteJenis(${id}, '${result.jenis.nama.replace(/'/g, "\\'")}')`);
                    }

                    const jenisItemEdit = document.querySelector(`#jenisListContainerEdit .jenis-item[data-id="${id}"]`);
                    if (jenisItemEdit) {
                        jenisItemEdit.querySelector(".jenis-item-name").textContent = result.jenis.nama;
                        const editBtnEdit = jenisItemEdit.querySelector(".btn-jenis-edit");
                        editBtnEdit.setAttribute("onclick", `editJenisFromEdit(${id}, '${result.jenis.nama.replace(/'/g, "\\'")}')`);
                        const deleteBtnEdit = jenisItemEdit.querySelector(".btn-jenis-delete");
                        deleteBtnEdit.setAttribute("onclick", `deleteJenisFromEdit(${id}, '${result.jenis.nama.replace(/'/g, "\\'")}')`);
                    }

                    // Close modal
                    bootstrap.Modal.getInstance(document.getElementById("editJenisModal")).hide();

                    // Show toast
                    showToast("Jenis barang berhasil diupdate!", "warning");
                } else {
                    alert(result.message || "Gagal mengupdate jenis barang");
                }
            } catch (error) {
                console.error("Error:", error);
                alert("Terjadi kesalahan saat mengupdate jenis barang");
            }
        });

        // Delete Jenis (AJAX - No Refresh) - FIXED VERSION
        window.deleteJenis = function(id, nama) {
            document.getElementById("deleteJenisName").textContent = nama;
            document.getElementById("formDeleteJenis").setAttribute("data-id", id);

            const deleteModal = new bootstrap.Modal(document.getElementById("deleteJenisModal"));
            deleteModal.show();
        }

        document.getElementById("formDeleteJenis").addEventListener("submit", async function(e) {
            e.preventDefault();

            const id = this.getAttribute("data-id");

            try {
                const response = await fetch(`/jenis-barang/${id}`, {
                    method: "DELETE",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        "Accept": "application/json" // FIXED: Added Accept header
                    }
                });

                const result = await response.json();

                if (result.success) {
                    // FIXED: Store currently selected values before deletion
                    const select = document.getElementById("jenisBarangSelect");
                    const selectEdit = document.getElementById("jenisBarangSelectEdit");
                    const currentSelectedValue = selectEdit.value;

                    // Remove from dropdown (both Add and Edit modals)
                    const options = select.querySelectorAll("option");
                    options.forEach(option => {
                        if (option.value === result.deletedNama) {
                            option.remove();
                        }
                    });

                    const optionsEdit = selectEdit.querySelectorAll("option");
                    optionsEdit.forEach(option => {
                        if (option.value === result.deletedNama) {
                            option.remove();
                        }
                    });

                    // FIXED: Reset to default if deleted item was selected
                    if (currentSelectedValue === result.deletedNama) {
                        selectEdit.selectedIndex = 0; // Reset to first option (placeholder)
                    }

                    // Remove from both lists
                    const jenisItem = document.querySelector(`#jenisListContainer .jenis-item[data-id="${id}"]`);
                    if (jenisItem) {
                        jenisItem.remove();
                    }

                    const jenisItemEdit = document.querySelector(`#jenisListContainerEdit .jenis-item[data-id="${id}"]`);
                    if (jenisItemEdit) {
                        jenisItemEdit.remove();
                    }

                    // Check if lists are empty now
                    const listContainer = document.getElementById("jenisListContainer");
                    if (listContainer && listContainer.children.length === 0) {
                        listContainer.remove();
                        const section = document.getElementById("jenisManagementSection");
                        const emptyMsg = document.createElement("p");
                        emptyMsg.className = "text-muted text-center";
                        emptyMsg.style.fontSize = "13px";
                        emptyMsg.style.marginTop = "10px";
                        emptyMsg.textContent = "Belum ada jenis barang";
                        section.querySelector('div > div').appendChild(emptyMsg);
                    }

                    const listContainerEdit = document.getElementById("jenisListContainerEdit");
                    if (listContainerEdit && listContainerEdit.children.length === 0) {
                        listContainerEdit.remove();
                        const sectionEdit = document.getElementById("jenisManagementSectionEdit");
                        const emptyMsgEdit = document.createElement("p");
                        emptyMsgEdit.className = "text-muted text-center";
                        emptyMsgEdit.style.fontSize = "13px";
                        emptyMsgEdit.style.marginTop = "10px";
                        emptyMsgEdit.textContent = "Belum ada jenis barang";
                        sectionEdit.querySelector('div > div').appendChild(emptyMsgEdit);
                    }

                    // Close modal
                    bootstrap.Modal.getInstance(document.getElementById("deleteJenisModal")).hide();

                    // Show toast
                    showToast("Jenis barang berhasil dihapus!", "danger");
                } else {
                    alert(result.message || "Gagal menghapus jenis barang");
                }
            } catch (error) {
                console.error("Error:", error);
                alert("Terjadi kesalahan saat menghapus jenis barang");
            }
        });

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

        // Add New Jenis from Edit Modal
        document.getElementById("btnAddJenisEdit").addEventListener("click", async function() {
            const input = document.getElementById("newJenisInputEdit");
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
                        "Accept": "application/json" // FIXED: Added Accept header
                    },
                    body: JSON.stringify({ nama: nama })
                });

                const result = await response.json();

                if (result.success) {
                    // Add to both dropdowns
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

                    // Add to both lists
                    let listContainer = document.getElementById("jenisListContainer");
                    if (!listContainer) {
                        const section = document.getElementById("jenisManagementSection");
                        const emptyMessage = section.querySelector('.text-muted');
                        if (emptyMessage) emptyMessage.remove();

                        listContainer = document.createElement("div");
                        listContainer.className = "jenis-list";
                        listContainer.id = "jenisListContainer";
                        section.querySelector('div > div').appendChild(listContainer);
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

                    let listContainerEdit = document.getElementById("jenisListContainerEdit");
                    if (!listContainerEdit) {
                        const sectionEdit = document.getElementById("jenisManagementSectionEdit");
                        const emptyMessageEdit = sectionEdit.querySelector('.text-muted');
                        if (emptyMessageEdit) emptyMessageEdit.remove();

                        listContainerEdit = document.createElement("div");
                        listContainerEdit.className = "jenis-list";
                        listContainerEdit.id = "jenisListContainerEdit";
                        sectionEdit.querySelector('div > div').appendChild(listContainerEdit);
                    }

                    const jenisItemEdit = document.createElement("div");
                    jenisItemEdit.className = "jenis-item";
                    jenisItemEdit.setAttribute("data-id", result.jenis.id);
                    jenisItemEdit.innerHTML = `
                        <span class="jenis-item-name">${result.jenis.nama}</span>
                        <div class="jenis-item-actions">
                            <button type="button" class="btn-jenis-action btn-jenis-edit" onclick="editJenisFromEdit(${result.jenis.id}, '${result.jenis.nama.replace(/'/g, "\\'")}')">
                                Edit
                            </button>
                            <button type="button" class="btn-jenis-action btn-jenis-delete" onclick="deleteJenisFromEdit(${result.jenis.id}, '${result.jenis.nama.replace(/'/g, "\\'")}')">
                                Hapus
                            </button>
                        </div>
                    `;
                    listContainerEdit.appendChild(jenisItemEdit);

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

        // Edit and Delete functions for Edit Modal
        window.editJenisFromEdit = function(id, nama) {
            editJenis(id, nama);
        }

        window.deleteJenisFromEdit = function(id, nama) {
            deleteJenis(id, nama);
        }
    </script>

@endsection
