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

        /* Modal Content/Box - Untuk Custom Modal (Tambah & Edit) */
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

        /* Bootstrap Modal (Info Barang) - biarkan default Bootstrap */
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
                    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>

            <button class="btn btn-asabri" id="TambahBarangBtn" style="{{ session('role') === 'admin' ? '' : 'pointer-events:none; opacity:0;' }}">
                Tambah Barang
            </button>

            <!-- The Modal -->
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
                                <input type="number" name="stok" value="{{ old('stok', ) }}" required>

                                <!-- MIN STOK -->
                                <label>MIN STOK <span class="text-danger">*</span></label>
                                <input type="number" name="min_stok" value="{{ old('min_stok', ) }}" required>

                                <!-- GAMBAR -->
                                <label>GAMBAR BARANG</label>
                                <input type="file" name="gambar" accept="image/png,image/jpeg,image/jpg,image/webp">

                                <!-- KATEGORI -->
                                <label>KATEGORI <span class="text-danger">*</span></label>
                                <select name="kategori" class="form-control" required>
                                    <option value="Pinjam">Pinjam</option>
                                    <option value="Minta">Minta</option>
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

        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            {{-- TOAST CREATE --}}
            <div id="toastCreated" class="toast text-bg-success border-0 mb-2">
                <div class="d-flex">
                    <div class="toast-body">{{ session('created') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>

            {{-- TOAST UPDATE --}}
            <div id="toastUpdated" class="toast text-bg-warning border-0 mb-2 text-white">
                <div class="d-flex">
                    <div class="toast-body">{{ session('updated') }}</div>
                    <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>

            {{-- TOAST DELETE --}}
            <div id="toastDeleted" class="toast text-bg-danger border-0">
                <div class="d-flex">
                    <div class="toast-body">{{ session('deleted') }}</div>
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

    {{-- MODAL EDIT --}}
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

    <!-- MODAL KONFIRMASI DELETE -->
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
        });
    </script>

    {{-- Script untuk Error Handling - HANYA 1 SCRIPT --}}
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
        function showBarangInfo(id, nama, stok, minStok, status, kategori, keterangan, gambar) {
            document.getElementById("modalGambar").src = gambar;
            document.getElementById("modalNama").textContent = nama;
            document.getElementById("modalQty").textContent = stok;
            document.getElementById("modalMinStok").textContent = minStok;
            document.getElementById("modalStatus").textContent = status;
            document.getElementById("modalStatus").setAttribute("data-status", status);
            document.getElementById("modalKategori").textContent = kategori;
            document.getElementById("modalKategori").setAttribute("data-kategori", kategori);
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
            document.body.style.overflow = "hidden"; // Prevent body scroll
        }

        // Close modal when X clicked
        span.onclick = function () {
            modal.style.display = "none";
            document.body.style.overflow = "auto"; // Re-enable body scroll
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
            document.body.style.overflow = "auto"; // Re-enable body scroll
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
                document.getElementById("editKategori").value = document.getElementById("modalKategori").innerText;
                document.getElementById("editDeskripsi").value = document.getElementById("modalDeskripsi").innerText;

                document.getElementById("formEditBarang").action = "/barang/" + id;

                // Close the info modal
                bootstrap.Modal.getInstance(document.getElementById("barangModal")).hide();

                // Open edit modal
                document.getElementById("myModalEdit").style.display = "block";
                document.body.style.overflow = "hidden"; // Prevent body scroll
            });
        @endif

        document.querySelector("#myModalEdit .close").onclick = function () {
            document.getElementById("myModalEdit").style.display = "none";
            document.body.style.overflow = "auto"; // Re-enable body scroll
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

                // Close info modal
                bootstrap.Modal.getInstance(document.getElementById("barangModal")).hide();

                // Open delete confirmation modal
                new bootstrap.Modal(document.getElementById("confirmDeleteModal")).show();
            });
        @endif

        document.getElementById("formEditBarang").addEventListener("submit", function(e) {
            // Normalize input: remove leading zeros
            let stokInput = document.getElementById("editStok");
            let minStokInput = document.getElementById("editMinStok");

            stokInput.value = parseInt(stokInput.value) || 0;
            minStokInput.value = parseInt(minStokInput.value) || 0;
        });
    </script>

@endsection
