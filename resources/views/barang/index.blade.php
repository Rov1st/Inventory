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

</style>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Barang</h2>
        <button class="btn btn-asabri">
            Tambah Barang
        </button>
    </div>
    
    <div class="row g-3">
        @php
            // Dummy data for demonstration
            $barangList = [
                ['id' => 1, 'nama' => 'Kotak Tisu', 'qty' => 20, 'status' => 'Tersedia', 'status_color' => 'success'],
                ['id' => 2, 'nama' => 'Kotak Tisu', 'qty' => 0, 'status' => 'Habis', 'status_color' => 'danger'],
                ['id' => 3, 'nama' => 'Kotak Tisu', 'qty' => 5, 'status' => 'Hampir Habis', 'status_color' => 'warning'],
                ['id' => 4, 'nama' => 'Kotak Tisu', 'qty' => 20, 'status' => 'Tersedia', 'status_color' => 'success'],
                ['id' => 5, 'nama' => 'Kotak Tisu', 'qty' => 20, 'status' => 'Tersedia', 'status_color' => 'success'],
                ['id' => 6, 'nama' => 'Kotak Tisu', 'qty' => 20, 'status' => 'Tersedia', 'status_color' => 'success'],
                ['id' => 7, 'nama' => 'Kotak Tisu', 'qty' => 20, 'status' => 'Tersedia', 'status_color' => 'success'],
                ['id' => 8, 'nama' => 'Kotak Tisu', 'qty' => 20, 'status' => 'Tersedia', 'status_color' => 'success'],
            ];
        @endphp

        @foreach($barangList as $barang)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card shadow-sm">
                <div class="card-img-placeholder"></div>
                
                <div class="card-body p-3">
                    <span class="badge-status badge-{{ $barang['status_color'] }}">{{ $barang['status'] }}</span>
                    <h6 class="card-title mt-2 mb-1 fw-bold">{{ $barang['nama'] }}</h6>
                    <p class="card-text text-muted small mb-3">Qty: {{ $barang['qty'] }}</p>
                    
                    <button class="btn btn-dark btn-sm w-100" 
                            onclick="showBarangInfo({{ $barang['id'] }}, '{{ $barang['nama'] }}', {{ $barang['qty'] }}, '{{ $barang['status'] }}')">
                        Info Barang
                    </button>
                </div>
            </div>
        </div>
        @endforeach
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
                <img src="https://static.wikia.nocookie.net/silly-cat/images/d/d5/Maxwell.png/revision/latest?cb=20231001194454" alt="ucing" style="width: 500px; height: 180px">
                <p><strong>Nama:</strong> <span id="modalNama"></span></p>
                <p><strong>Quantity:</strong> <span id="modalQty"></span></p>
                <p><strong>Status:</strong> <span id="modalStatus"></span></p>
            </div>
            <div class="modal-footer">
                <a href="{{ route('barang.edit') }}"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Edit</button></a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function showBarangInfo(id, nama, qty, status) {
    document.getElementById('modalNama').textContent = nama;
    document.getElementById('modalQty').textContent = qty;
    document.getElementById('modalStatus').textContent = status;
    
    const modal = new bootstrap.Modal(document.getElementById('barangModal'));
    modal.show();
}
</script>

@endsection