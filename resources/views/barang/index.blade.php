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

        /* The Modal (background) */
        .modalTambah {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 1;
            /* Sit on top */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: auto;
            /* Enable scroll if needed */
            background-color: rgb(0, 0, 0);
            /* Fallback color */
            background-color: rgba(0, 0, 0, 0.4);
            /* Black w/ opacity */
        }

        /* The Modal (background) */
        .modalEdit {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 1;
            /* Sit on top */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: auto;
            /* Enable scroll if needed */
            background-color: rgb(0, 0, 0);
            /* Fallback color */
            background-color: rgba(0, 0, 0, 0.4);
            /* Black w/ opacity */
        }

        /* Modal Content/Box */
        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            /* 15% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            /* Could be more or less, depending on screen size */
            border-radius: 8px;
            margin-top: 80px;
        }

        .modal-content:active {
            transform: translateY(-2px);
            transition: transform 0.2s;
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

        /*=== CARD ===*/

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

            @if(request('search'))
                <div class="alert alert-info mb-3">
                    Hasil pencarian: <strong>{{ request('search') }}</strong>
                    ({{ $barangList->count() }} barang ditemukan)
                </div>
            @endif

            @if (session('role') === 'admin')
                <button class="btn btn-asabri" id="TambahBarangBtn">
                    Tambah Barang
                </button>
            @endif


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
                                <input type="number" name="stok" value="{{ old('stok', 0) }}" required>

                                <!-- MIN STOK -->
                                <label>MIN STOK <span class="text-danger">*</span></label>
                                <input type="number" name="min_stok" value="{{ old('min_stok', 0) }}" required>

                                <!-- GAMBAR -->
                                <label>GAMBAR BARANG</label>
                                <input type="file" name="gambar" accept="image/png,image/jpeg,image/jpg,image/webp">

                                <!-- DESKRIPSI -->
                                <label>DESKRIPSI BARANG</label>
                                <textarea name="deskripsi" rows="3"
                                    placeholder="Deskripsi">{{ old('deskripsi') }}</textarea>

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

                            @if (session('role') === 'admin')
                                <button class="btn btn-dark btn-sm w-100" onclick="showBarangInfo(
                                                                                        {{ $barang->id }},
                                                                                        '{{ addslashes($barang->nama_barang) }}',
                                                                                        {{ $barang->stok }},
                                                                                        {{ $barang->min_stok }},
                                                                                        '{{ $barang->status }}',
                                                                                        '{{ addslashes($barang->deskripsi ?? '') }}',
                                                                                        '{{ $barang->gambar ? asset('storage/' . $barang->gambar) : asset('images/no-image.png') }}'
                                                                                    )">
                                    Info Barang
                                </button>
                            @else
                                <button class="btn btn-dark btn-sm w-100" onclick="showModalPinjam(
                                                            {{ $barang->id }},
                                                            '{{ addslashes($barang->nama_barang) }}',
                                                            {{ $barang->stok }}
                                                        )">
                                    Pinjam
                                </button>
                            @endif

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12 text-center py-5" style="margin-top: 150px;">
                    <h5 class="text-muted mt-3">Tidak Ada Barang</h5>
                    <p class="text-muted">Silakan tambah barang terlebih dahulu</p>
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
                    <p><strong>Status:</strong> <span id="modalStatus" data-status=""></span></p>
                    <p><strong>Deskripsi:</strong> <span id="modalDeskripsi"></span></p>

                    <!-- ✅ HIDDEN SPAN UNTUK MIN STOK -->
                    <span id="modalMinStok" style="display:none;"></span>
                </div>
                <div class="modal-footer">
                    <button id="deleteBtn" type="button" class="btn btn-danger">Delete</button>
                    <button id="btnEdit" type="button" class="btn btn-primary">Edit</button>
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

                    {{-- ACTION KOSONG DULU, NANTI DIISI JAVASCRIPT --}}
                    <form id="formEditBarang" method="POST" enctype="multipart/form-data" action="">
                        @csrf
                        @method('PUT')

                        <!-- Nama -->
                        <label>NAMA BARANG</label>
                        <input id="editNama" name="nama_barang" required>

                        <!-- Stok -->
                        <label>STOK</label>
                        <input id="editStok" name="stok" type="number" required>

                        <!-- MIN STOK -->
                        <label>MIN STOK</label>
                        <input id="editMinStok" name="min_stok" type="number" required>

                        <!-- Gambar -->
                        <label>GAMBAR BARANG</label>
                        <input type="file" name="gambar" accept="image/png,image/jpeg,image/jpg,image/webp">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>

                        <!-- Deskripsi -->
                        <label>DESKRIPSI BARANG</label>
                        <textarea id="editDeskripsi" name="deskripsi" rows="3"></textarea>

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

    <!-- Modal Pinjam Barang -->
    <div class="modal fade" id="modalPinjam" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Peminjaman Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formPinjam">
                        @csrf

                        <!-- ID Karyawan (readonly) -->
                        <label>ID Karyawan</label>
                        <input type="text" class="form-control" id="pinjamIdKaryawan" value="{{ session('id_karyawan') }}"
                            readonly>

                        <!-- Nama Barang (readonly) -->
                        <label class="mt-3">Nama Barang</label>
                        <input type="text" class="form-control" id="pinjamNamaBarang" readonly>
                        <input type="hidden" id="pinjamIdBarang">

                        <!-- Stok Tersedia (info) -->
                        <label class="mt-3">Stok Tersedia</label>
                        <input type="text" class="form-control" id="pinjamStok" readonly>

                        <!-- Jumlah Pinjam -->
                        <label class="mt-3">Jumlah Pinjam <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="pinjamJumlah" min="1" required>
                        <small class="text-muted" id="errorJumlah"></small>

                        <!-- Tanggal Pinjam -->
                        <label class="mt-3">Tanggal Pinjam <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="pinjamTanggal" value="{{ date('Y-m-d') }}" required>

                        <!-- Keterangan -->
                        <label class="mt-3">Keterangan</label>
                        <textarea class="form-control" id="pinjamKeterangan" rows="3"></textarea>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-asabri" onclick="submitPinjam()">Ajukan Pinjam</button>
                </div>
            </div>
        </div>
    </div>


    @if ($errors->any())
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                // buka modal otomatis
                document.getElementById('myModal').style.display = 'block';
            });
        </script>
    @endif

    <script>
        function showBarangInfo(id, nama, stok, minStok, status, deskripsi, gambar) {
            document.getElementById("modalGambar").src = gambar;
            document.getElementById("modalNama").textContent = nama;
            document.getElementById("modalQty").textContent = stok;
            document.getElementById("modalMinStok").textContent = minStok;
            document.getElementById("modalStatus").textContent = status;
            document.getElementById("modalStatus").setAttribute("data-status", status);
            document.getElementById("modalDeskripsi").textContent = deskripsi;

            document.getElementById("btnEdit").setAttribute("data-id", id);
            document.getElementById("deleteBtn").setAttribute("data-id", id);

            const modal = new bootstrap.Modal(document.getElementById("barangModal"));
            modal.show();
        }


        //Get the modal
        var modal = document.getElementById("myModal");

        // Get the button that opens the modal
        var btn = document.getElementById("TambahBarangBtn");

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close")[0];

        // When the user clicks on the button, open the modal
        btn.onclick = function () {
            modal.style.display = "block";
        }

        // When the user clicks on <span> (x), close the modal
        span.onclick = function () {
            modal.style.display = "none";
        }

        // MODAL EDIT
        var modalEdit = document.getElementById("myModalEdit");
        var spanEdit = document.querySelector("#myModalEdit .close");

        // x close modal edit
        spanEdit.onclick = function () {
            modalEdit.style.display = "none";
        }


        /*=== EDIT ===*/
        document.getElementById("btnEdit").addEventListener("click", function () {
            const id = this.dataset.id;
            if (!id) {
                alert("ID barang tidak ditemukan!");
                return;
            }

            document.getElementById("editNama").value = document.getElementById("modalNama").innerText;
            document.getElementById("editStok").value = document.getElementById("modalQty").innerText;
            document.getElementById("editMinStok").value = document.getElementById("modalMinStok").innerText;
            document.getElementById("editDeskripsi").value = document.getElementById("modalDeskripsi").innerText;

            document.getElementById("formEditBarang").action = "/barang/" + id;

            // Close the info modal
            bootstrap.Modal.getInstance(document.getElementById("barangModal")).hide();

            // Open edit modal
            document.getElementById("myModalEdit").style.display = "block";
        });


        document.querySelector("#myModalEdit .close").onclick = function () {
            document.getElementById("myModalEdit").style.display = "none";
        };


        // DELETE
        document.getElementById("deleteBtn").addEventListener("click", function () {

            const id = this.dataset.id;

            if (!id) {
                alert("ID barang tidak ditemukan!");
                return;
            }

            document.getElementById("formDeleteBarang").action = "/barang/" + id;

            // Tutup modal info dulu
            bootstrap.Modal.getInstance(document.getElementById("barangModal")).hide();

            // Buka modal konfirmasi delete
            new bootstrap.Modal(document.getElementById("confirmDeleteModal")).show();
        });

        // Show Modal Pinjam
        function showModalPinjam(idBarang, namaBarang, stok) {
            // Set data ke form
            document.getElementById('pinjamIdBarang').value = idBarang;
            document.getElementById('pinjamNamaBarang').value = namaBarang;
            document.getElementById('pinjamStok').value = stok;
            document.getElementById('pinjamJumlah').max = stok;
            document.getElementById('pinjamJumlah').value = '';
            document.getElementById('pinjamKeterangan').value = '';
            document.getElementById('errorJumlah').textContent = '';

            // Buka modal
            new bootstrap.Modal(document.getElementById('modalPinjam')).show();
        }

        // Validasi real-time untuk jumlah
        document.getElementById('pinjamJumlah').addEventListener('input', function () {
            const max = parseInt(this.max);
            const val = parseInt(this.value);
            const error = document.getElementById('errorJumlah');

            if (val > max) {
                error.textContent = `Jumlah tidak boleh lebih dari ${max}`;
                error.classList.add('text-danger');
                this.value = max;
            } else {
                error.textContent = '';
            }
        });

        // Submit Form Pinjam
        function submitPinjam() {
            const idBarang = document.getElementById('pinjamIdBarang').value;
            const jumlah = document.getElementById('pinjamJumlah').value;
            const tanggal = document.getElementById('pinjamTanggal').value;
            const keterangan = document.getElementById('pinjamKeterangan').value;
            const stok = parseInt(document.getElementById('pinjamStok').value);

            // Validasi
            if (!jumlah || parseInt(jumlah) < 1) {
                alert('Jumlah pinjam harus diisi minimal 1');
                return;
            }

            if (parseInt(jumlah) > stok) {
                alert('Jumlah pinjam melebihi stok tersedia');
                return;
            }

            if (!tanggal) {
                alert('Tanggal pinjam harus diisi');
                return;
            }

            // Kirim data ke server
            fetch('/form', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    id_peminjam: {{ session('id_krywn') }}, // Ambil dari session
                    tgl_pinjam: tanggal,
                    keterangan: keterangan,
                    barang: [{
                        id_barang: parseInt(idBarang),
                        qty: parseInt(jumlah),
                        kategori: 'Pinjam'
                    }]
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Peminjaman berhasil diajukan!');
                        bootstrap.Modal.getInstance(document.getElementById('modalPinjam')).hide();
                        location.reload(); // Reload untuk update stok
                    } else {
                        alert(data.message || 'Gagal mengajukan peminjaman');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat mengajukan peminjaman');
                });
        }
    </script>

@endsection
