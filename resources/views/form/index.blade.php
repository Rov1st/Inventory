{{-- resources/views/form/create.blade.php --}}
@extends('layout.app')

@section('title', 'Form Peminjaman')

@section('content')
    <style>
        /* Override Select2 Default Styles */
        .select2-container--default .select2-selection--single {
            background-color: #f9fafb;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            height: auto;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .select2-container--default .select2-selection--single:hover {
            border-color: #9ca3af;
        }

        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #22262f;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(34, 38, 47, 0.1);
            outline: none;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #374151;
            line-height: normal;
            padding: 0;
            font-size: 14px;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #9ca3af;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100%;
            right: 10px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #6b7280 transparent transparent transparent;
            border-width: 6px 5px 0 5px;
            margin-left: -5px;
            margin-top: -3px;
        }

        .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent #6b7280 transparent;
            border-width: 0 5px 6px 5px;
        }

        /* Dropdown styling */
        .select2-dropdown {
            border: 2px solid #22262f;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            margin-top: 4px;
        }

        .select2-container--default .select2-results__option {
            padding: 10px 15px;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #22262f;
            color: white;
        }

        .select2-container--default .select2-results__option[aria-selected=true] {
            background-color: #f3f4f6;
            color: #22262f;
            font-weight: 600;
        }

        /* Search box styling */
        .select2-search--dropdown {
            padding: 10px;
            background-color: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
        }

        .select2-search--dropdown .select2-search__field {
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        .select2-search--dropdown .select2-search__field:focus {
            border-color: #22262f;
            box-shadow: 0 0 0 3px rgba(34, 38, 47, 0.1);
        }

        /* No results message */
        .select2-container--default .select2-results__option--disabled {
            color: #9ca3af;
            font-style: italic;
        }

        /* Remove default Select2 clear button styling if needed */
        .select2-container--default .select2-selection--single .select2-selection__clear {
            color: #6b7280;
            font-size: 18px;
            font-weight: bold;
            margin-right: 10px;
            transition: color 0.2s ease;
        }

        .select2-container--default .select2-selection--single .select2-selection__clear:hover {
            color: #ef4444;
        }

        /* Fix width issue */
        .select2-container {
            width: 100% !important;
        }

        /* Loading state */
        .select2-container--default .select2-results__option--loading {
            color: #6b7280;
        }

        /* Disabled state */
        .select2-container--default .select2-selection--single.select2-selection--disabled {
            background-color: #f3f4f6;
            border-color: #e5e7eb;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            max-width: 900px;
            margin: 20px auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .form-title {
            font-weight: bold;
            font-size: 28px;
            margin-bottom: 40px;
            color: #1f2937;
            border-bottom: 3px solid #22262f;
            padding-bottom: 15px;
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

        .form-input:hover,
        .form-select:hover,
        .form-textarea:hover {
            border-color: #9ca3af;
        }

        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 10px;
        }

        .form-col {
            flex: 1;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .btn {
            padding: 12px 24px;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: linear-gradient(135deg, #22262f 0%, #2c3240 100%);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1a1f2e 0%, #22262f 100%);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            padding: 8px 16px;
            font-size: 13px;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        }

        .btn-add {
            width: 100%;
            justify-content: center;
            margin-top: 10px;
        }

        .btn-submit {
            width: 100%;
            justify-content: center;
            padding: 15px;
            font-size: 16px;
        }

        .barang-item {
            padding: 25px;
            margin-bottom: 20px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            background-color: #fafbfc;
            position: relative;
            transition: all 0.3s ease;
        }

        .barang-item:hover {
            border-color: #d1d5db;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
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

        .checkbox-wrapper {
            display: flex;
            align-items: flex-start;
            margin-top: 15px;
            gap: 12px;
            padding: 15px;
            background-color: white;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .checkbox-wrapper input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin: 0;
            margin-top: 2px;
            cursor: pointer;
            accent-color: #22262f;
        }

        .checkbox-wrapper label {
            margin: 0;
            font-weight: 500;
            cursor: pointer;
            line-height: 1.5;
            color: #374151;
            font-size: 14px;
            text-transform: none;
        }

        .alert-info {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-left: 4px solid #f59e0b;
            color: #92400e;
            padding: 15px 18px;
            border-radius: 8px;
            margin-top: 12px;
            font-size: 13px;
            display: none;
            line-height: 1.6;
            box-shadow: 0 2px 4px rgba(245, 158, 11, 0.1);
        }

        .alert-info.show {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .alert-info::before {
            content: "⚠️";
            font-size: 16px;
            flex-shrink: 0;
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

        #success-modal button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        #success-modal button:active {
            transform: translateY(0);
        }

        /* ========== MODAL ERROR STOK ========== */
        #error-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .error-modal-content {
            background: white;
            padding: 40px;
            border-radius: 16px;
            max-width: 550px;
            width: 90%;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s ease;
        }

        .error-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .error-modal-title {
            font-size: 24px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 15px;
        }

        .error-modal-message {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .error-details {
            background: #fef2f2;
            border: 2px solid #fee2e2;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: left;
        }

        .error-item {
            padding: 12px 0;
            border-bottom: 1px solid #fee2e2;
        }

        .error-item:last-child {
            border-bottom: none;
        }

        .error-item-name {
            font-weight: 600;
            color: #991b1b;
            font-size: 15px;
            margin-bottom: 5px;
        }

        .error-item-detail {
            color: #7f1d1d;
            font-size: 13px;
        }

        .error-item-detail .highlight {
            font-weight: 700;
            color: #dc2626;
        }

        .btn-close-error {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #22262f 0%, #2c3240 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-close-error:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
    </style>

    <div class="form-container">
        <h2 class="form-title">Form Peminjaman Barang</h2>

        <!-- NAMA KARYAWAN -->
        <div class="form-section">
            <label class="form-label">Nama Karyawan</label>
            @if (session('role') === 'admin')
                <select id="select-karyawan" class="form-select select2" required>
                    <option value="">Pilih Nama</option>
                    @foreach ($karyawan as $row)
                        <option value="{{ $row->id_krywn }}">{{ $row->nama_karyawan }}</option>
                    @endforeach
                </select>
            @else
                <input type="hidden" name="id_krywn" id="select-karyawan" value="{{ session('id_krywn') }}">
                <input type="text" class="form-input" value="{{ session('nama_karyawan') }}" disabled readonly>
            @endif
        </div>

        <!-- BARANG CONTAINER -->
        <div id="barang-container">
            <div class="barang-item" data-index="0">
                <div class="barang-header">
                    <div class="barang-number">1</div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label class="form-label d-flex gap-2 align-items-center">
                            Nama Barang
                            <span class="keterangan-barang text-muted" style="display:none; font-size: 13px;">
                                (Stok: <span class="stok-text"></span>)
                            </span>
                        </label>

                        <select class="form-select barang-select select2" required onchange="updateKeterangan(this)">
                            <option value="">Pilih Barang</option>
                            @foreach ($barang as $row)
                                <option
                                    value="{{ $row->id }}"
                                    data-stok="{{ $row->stok }}"
                                >
                                    {{ $row->nama_barang }}
                                </option>
                            @endforeach
                        </select>

                    </div>

                    <div class="form-col" style="max-width: 200px;">
                        <label class="form-label">Jumlah</label>
                        <input type="number" class="form-input qty-input" placeholder="1" min="1" value="1" required
                            onchange="validateQuantity(this)">
                    </div>
                </div>

                <div class="checkbox-wrapper">
                    <input type="checkbox" class="kategori-checkbox" id="checkbox-0" onchange="toggleInfoMessage(0)">
                    <label for="checkbox-0">Tandai barang ini untuk diminta (bukan dipinjam)</label>
                </div>

                <div class="alert-info" id="info-0">
                    Jika checkbox dicentang, barang ini tidak akan diminta untuk dikembalikan ke gudang inventaris
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-primary btn-add" onclick="addBarangItem()">
            <span>+</span>
            Tambah Barang Pinjam
        </button>

        <!-- TANGGAL PEMINJAMAN -->
        <div class="form-section" style="margin-top: 30px;">
            <label class="form-label">Tanggal Peminjaman</label>
            <input type="date" id="tanggal-pinjam" class="form-input" required min="{{ date('Y-m-d') }}">
        </div>

        <!-- CATATAN -->
        <div class="form-section">
            <label class="form-label">Catatan (Opsional)</label>
            <textarea id="keterangan" rows="4" class="form-textarea"
                placeholder="Tambahkan catatan jika diperlukan..."></textarea>
        </div>

        <!-- SUBMIT BUTTON -->
        <button type="button" class="btn btn-primary btn-submit" id="btn-submit">
            Konfirmasi Peminjaman
        </button>
    </div>

    <!-- Modal Popup Konfirmasi -->
    <div id="success-modal"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div
            style="background: white; padding: 40px; border-radius: 16px; max-width: 500px; text-align: center; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2); animation: slideDown 0.3s ease;">
            <!-- Icon Success -->
            <div
                style="width: 80px; height: 80px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                    stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>

            <!-- Title -->
            <h3 style="font-size: 24px; font-weight: bold; color: #1f2937; margin-bottom: 12px;">
                Peminjaman Berhasil!
            </h3>

            <!-- Message -->
            <p style="font-size: 16px; color: #6b7280; margin-bottom: 30px; line-height: 1.6;">
                Data peminjaman telah berhasil disimpan.<br>
                Apakah Anda ingin melakukan peminjaman lagi?
            </p>

            <!-- Buttons -->
            <div style="display: flex; gap: 15px; justify-content: center;">
                <button onclick="pinjamLagi()"
                    style="flex: 1; padding: 14px 28px; background: linear-gradient(135deg, #22262f 0%, #2c3240 100%); color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                    Ya
                </button>
                <button onclick="keHalamanStatus()"
                    style="flex: 1; padding: 14px 28px; background: white; color: #374151; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                    Tidak
                </button>
            </div>
        </div>
    </div>

    <!-- ========== MODAL ERROR STOK ========== -->
    <div id="error-modal">
        <div class="error-modal-content">
            <!-- Icon Error -->
            <div class="error-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                    stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>

            <!-- Title -->
            <h3 class="error-modal-title">Stok Tidak Mencukupi!</h3>

            <!-- Message -->
            <p class="error-modal-message" id="error-message">
                Maaf, stok barang yang Anda pilih tidak mencukupi untuk permintaan ini.
            </p>

            <!-- Detail Barang yang Stoknya Tidak Cukup -->
            <div class="error-details" id="error-details">
                <!-- Akan diisi secara dinamis via JavaScript -->
            </div>

            <!-- Button Close -->
            <button class="btn-close-error" onclick="closeErrorModal()">
                Mengerti, Tutup
            </button>
        </div>
    </div>

    <script>
        let barangCounter = 1;
        const barangOptions = `
                                                        <option value="">Pilih Barang</option>
                                                        @foreach ($barang as $row)
                                                            <option value="{{ $row->id }}">{{ $row->nama_barang }}</option>
                                                        @endforeach
                                                    `;

        function addBarangItem() {
            const container = document.getElementById('barang-container');
            const newItem = document.createElement('div');
            newItem.className = 'barang-item';
            newItem.setAttribute('data-index', barangCounter);

            const itemNumber = barangCounter + 1;

            newItem.innerHTML = `
                                                            <div class="barang-header">
                                                                <div class="barang-number">${itemNumber}</div>
                                                                <button type="button" class="btn btn-danger" onclick="removeBarangItem(this)">
                                                                    Hapus
                                                                </button>
                                                            </div>

                                                            <div class="form-row">
                                                                <div class="form-col">
                                                                    <label class="form-label">Nama Barang</label>
                                                                    <select class="form-select barang-select select2" required>
                                                                        ${barangOptions}
                                                                    </select>
                                                                </div>

                                                                <div class="form-col" style="max-width: 200px;">
                                                                    <label class="form-label">Jumlah</label>
                                                                    <input type="number" class="form-input qty-input" placeholder="1" min="1" value="1" required
                                                                           onchange="validateQuantity(this)">
                                                                </div>
                                                            </div>

                                                            <div class="checkbox-wrapper">
                                                                <input type="checkbox" class="kategori-checkbox" id="checkbox-${barangCounter}" onchange="toggleInfoMessage(${barangCounter})">
                                                                <label for="checkbox-${barangCounter}">Tandai barang ini untuk diminta (bukan dipinjam)</label>
                                                            </div>

                                                            <div class="alert-info" id="info-${barangCounter}">
                                                                Jika checkbox dicentang, barang ini tidak akan diminta untuk dikembalikan ke gudang inventaris
                                                            </div>
                                                        `;

            container.appendChild(newItem);
            barangCounter++;

            $('.select2').select2({
                placeholder: "Pilih",
                allowClear: false,
                width: '100%'
            });

            updateItemNumbers();
        }

        function removeBarangItem(button) {
            const item = button.closest('.barang-item');
            item.remove();
            updateItemNumbers();
        }

        function updateItemNumbers() {
            const items = document.querySelectorAll('.barang-item');
            items.forEach((item, index) => {
                const numberBadge = item.querySelector('.barang-number');
                if (numberBadge) {
                    numberBadge.textContent = index + 1;
                }
            });
        }

        function toggleInfoMessage(index) {
            const checkbox = document.getElementById(`checkbox-${index}`);
            const infoMessage = document.getElementById(`info-${index}`);

            if (checkbox.checked) {
                infoMessage.classList.add('show');
            } else {
                infoMessage.classList.remove('show');
            }
        }

        function validateQuantity(input) {
            if (input.value < 1) {
                input.value = 1;
                alert('Jumlah tidak boleh kurang dari 1');
            }
        }

        // Ambil data barang dari database (via Laravel Blade)
        const dataBarang = @json($barang);

        // Event listener untuk semua perubahan pada dropdown barang
        $(document).on('change', '.barang-select', function () {
            const selectedId = parseInt(this.value);
            const barangItem = this.closest('.barang-item');
            const wrapper = barangItem.querySelector('.checkbox-wrapper');

            const barang = dataBarang.find(b => b.id === selectedId);

            if (!barang) return;

            if (barang.kategori === "Minta") {
                wrapper.style.display = "none";
            } else {
                wrapper.style.display = "flex";
            }
        });

        document.addEventListener("DOMContentLoaded", function () {
            $('.select2').select2({
                placeholder: "Pilih",
                allowClear: false,
                width: '100%'
            });
        });

        // Function untuk submit form peminjaman
        async function submitPeminjaman(event) {
            event.preventDefault();

            // Ambil data dari form
            const idPeminjam = document.getElementById('select-karyawan').value;
            const tglPinjam = document.getElementById('tanggal-pinjam').value;
            const keterangan = document.getElementById('keterangan').value;

            // Validasi input utama
            if (!idPeminjam) {
                alert('Silakan pilih nama peminjam');
                return;
            }

            if (!tglPinjam) {
                alert('Silakan pilih tanggal peminjaman');
                return;
            }

            // Ambil semua data barang
            const barangItems = document.querySelectorAll('.barang-item');
            const barangData = [];

            for (let item of barangItems) {
                const selectBarang = item.querySelector('.barang-select');
                const inputQty = item.querySelector('.qty-input');
                const checkbox = item.querySelector('.kategori-checkbox');

                const idBarang = selectBarang.value;
                const qty = parseInt(inputQty.value);
                const barangDB = dataBarang.find(b => b.id === parseInt(idBarang));

                let kategori;

                if (barangDB.kategori === "Minta") {
                    kategori = "Minta";
                } else {
                    kategori = checkbox.checked ? "Minta" : "Pinjam";
                }


                // Validasi barang dan qty
                if (!idBarang) {
                    alert('Silakan pilih semua barang');
                    return;
                }

                if (qty < 1) {
                    alert('Jumlah barang harus minimal 1');
                    return;
                }

                barangData.push({
                    id_barang: parseInt(idBarang),
                    qty: qty,
                    kategori: kategori
                });
            }

            // Validasi minimal ada 1 barang
            if (barangData.length === 0) {
                alert('Silakan tambahkan minimal 1 barang');
                return;
            }

            // Siapkan data untuk dikirim
            const requestData = {
                id_peminjam: parseInt(idPeminjam),
                tgl_pinjam: tglPinjam,
                keterangan: keterangan || null,
                barang: barangData
            };

            console.log('Data yang akan dikirim:', requestData);

            // Kirim data ke API
            try {
                const response = await fetch('/form', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(requestData)
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    // Berhasil - Tampilkan modal popup
                    showSuccessModal();
                } else {
                    // ✅ TAMPILKAN MODAL ERROR STOK
                    if (result.data && Array.isArray(result.data)) {
                        showErrorModal(result.message, result.data);
                    } else if (result.message) {
                        alert(result.message);
                    } else if (result.errors) {
                        let errorMessages = '';
                        for (let field in result.errors) {
                            errorMessages += result.errors[field].join('\n') + '\n';
                        }
                        alert(errorMessages);
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan data');
            }
        }

        // Function untuk menampilkan modal
        function showSuccessModal() {
            const modal = document.getElementById('success-modal');
            modal.style.display = 'flex';
        }

        // Function untuk hide modal
        function hideSuccessModal() {
            const modal = document.getElementById('success-modal');
            modal.style.display = 'none';
        }

        // Function jika user pilih pinjam lagi
        function pinjamLagi() {
            hideSuccessModal();
            resetForm();
        }

        // Function jika user pilih ke halaman status
        function keHalamanStatus() {
            @if (session('role') === 'admin')
                window.location.href = '/status';
            @else
                window.location.href = '/barang';
            @endif
                }

        // Function untuk reset form
        function resetForm() {
            // Reset select karyawan
            @if (session('role') === 'admin')
                document.getElementById('select-karyawan').value = '';
            @endif

            // Reset tanggal
            document.getElementById('tanggal-pinjam').value = '';

            // Reset keterangan
            document.getElementById('keterangan').value = '';

            // Reset ke 1 barang item saja
            const container = document.getElementById('barang-container');
            const allItems = container.querySelectorAll('.barang-item');

            // Hapus semua kecuali yang pertama
            allItems.forEach((item, index) => {
                if (index > 0) {
                    item.remove();
                }
            });

            // Reset item pertama
            const firstItem = container.querySelector('.barang-item');
            firstItem.querySelector('.barang-select').value = '';
            firstItem.querySelector('.qty-input').value = 1;
            firstItem.querySelector('.kategori-checkbox').checked = false;
            toggleInfoMessage(0);

            // Reset counter
            barangCounter = 1;

            // Scroll ke atas
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Attach event listener ke button submit
        document.addEventListener('DOMContentLoaded', function () {
            const submitButton = document.getElementById('btn-submit');
            if (submitButton) {
                submitButton.addEventListener('click', submitPeminjaman);
            }
        });

        // Function untuk reset form
        // Function untuk reset form
        function resetForm() {
            // Reset select karyawan HANYA jika admin (yang punya dropdown Select2)
            @if (session('role') === 'admin')
                $('#select-karyawan').val(null).trigger('change');
            @endif
            // Jika bukan admin, hidden input tidak perlu direset karena valuenya dari session

            // Reset tanggal
            document.getElementById('tanggal-pinjam').value = '';

            // Reset keterangan
            document.getElementById('keterangan').value = '';

            // Reset ke 1 barang item saja
            const container = document.getElementById('barang-container');
            const allItems = container.querySelectorAll('.barang-item');

            // Hapus semua kecuali yang pertama
            allItems.forEach((item, index) => {
                if (index > 0) {
                    item.remove();
                }
            });

            // Reset item pertama dengan Select2
            const firstItem = container.querySelector('.barang-item');
            const firstBarangSelect = $(firstItem).find('.barang-select');

            // Reset Select2 pada barang pertama
            firstBarangSelect.val(null).trigger('change');

            // Reset input lainnya
            firstItem.querySelector('.qty-input').value = 1;
            firstItem.querySelector('.kategori-checkbox').checked = false;

            // Hide info message
            toggleInfoMessage(0);

            // Hide checkbox wrapper (karena belum pilih barang)
            const wrapper = firstItem.querySelector('.checkbox-wrapper');
            wrapper.style.display = 'none';

            // Reset counter
            barangCounter = 1;

            // Scroll ke atas
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // ========== FUNCTION UNTUK MODAL ERROR ==========
        function showErrorModal(message, details) {
            const modal = document.getElementById('error-modal');
            const errorMessage = document.getElementById('error-message');
            const errorDetails = document.getElementById('error-details');

            // Set message
            errorMessage.textContent = message;

            // Build details HTML
            let detailsHTML = '';
            details.forEach(item => {
                detailsHTML += `
                                <div class="error-item">
                                    <div class="error-item-name">📦 ${item.nama_barang}</div>
                                    <div class="error-item-detail">
                                        Stok tersedia: <span class="highlight">${item.stok_tersedia}</span> |
                                        Diminta: <span class="highlight">${item.qty_diminta}</span>
                                    </div>
                                </div>
                            `;
            });

            errorDetails.innerHTML = detailsHTML;

            // Show modal
            modal.style.display = 'flex';
        }

        function closeErrorModal() {
            const modal = document.getElementById('error-modal');
            modal.style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', function () {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal-pinjam').min = today;
        });

    </script>

    <script>
function updateKeterangan(select) {
    const barangItem = select.closest('.barang-item');
    const keterangan = barangItem.querySelector('.keterangan-barang');
    const stokText = barangItem.querySelector('.stok-text');
    const qtyInput = barangItem.querySelector('.qty-input');

    const selectedOption = select.options[select.selectedIndex];

    if (!select.value) {
        // Jika tidak pilih barang → sembunyikan keterangan
        keterangan.style.display = 'none';
        stokText.textContent = '';
        qtyInput.removeAttribute('max');
        return;
    }

    const stok = selectedOption.dataset.stok;

    // Tampilkan keterangan + stok
    stokText.textContent = stok;
    keterangan.style.display = 'inline';

    // Set batas maksimal jumlah sesuai stok
    qtyInput.max = stok;

    // Jika jumlah lebih dari stok → set ke stok
    if (parseInt(qtyInput.value) > parseInt(stok)) {
        qtyInput.value = stok;
    }
}

function validateQuantity(input) {
    const max = parseInt(input.max);

    if (max && parseInt(input.value) > max) {
        input.value = max;
    }

    if (input.value < 1) {
        input.value = 1;
    }
}
</script>


@endsection
