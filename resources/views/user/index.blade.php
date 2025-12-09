{{-- resources/views/user/index.blade.php --}}
@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
<style>
  .badge-alert {
    background-color: rgb(223, 76, 76);
    color: white;
  }

  .table-responsive {
    border-radius: 8px;
  }

  #myTable {
    width: 100%;
  }

  #myTable thead,
  #myTable thead th,
  #myTable thead tr {
    background-color: #1f2937 !important;
    color: #d1d5db !important;
    top: 0;
    z-index: 10;
  }

  /* Modal styles */
  .modal-body .form-label {
    font-weight: 500;
    margin-bottom: 0.5rem;
    margin-top: 1rem;
  }

  .modal-body .form-label:first-of-type {
    margin-top: 0;
  }

  .modal-body input,
  .modal-body select {
    width: 100%;
  }

  /* Avatar preview */
  .avatar-preview {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin: 10px 0;
  }

  /* Button Edit & Delete */
  .action-buttons .btn {
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 8px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    transition: 0.2s;
    border: none;
  }

  .btn-edit {
    background-color: #fbbf24;
    color: white;
  }

  .btn-edit:hover {
    background-color: #f59e0b;
  }

  .btn-delete {
    background-color: #ef4444;
    color: white;
  }

  .btn-delete:hover {
    background-color: #dc2626;
  }

  .action-buttons {
    display: flex;
    gap: 8px;
  }

  /* Search bar styling */
  .d-flex.gap-2 {
    gap: 0.5rem;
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
    font-size: 14px;
    color: #374151;
}

.page-size-selector select {
    padding: 6px 10px;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    background: white;
    cursor: pointer;
}

/* ====== MODAL CUSTOM ====== */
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

/* Close Button */
.close {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
  cursor: pointer;
}

.close:hover,
.close:focus {
  color: black;
  text-decoration: none;
  cursor: pointer;
}

/* Card Tambah */
.cardTambah {
  padding: 20px;
}

.cardTambah label {
  display: block;
  margin-top: 15px;
  margin-bottom: 8px;
  font-weight: 500;
  font-size: 14px;
  color: #374151;
}

.cardTambah input[type="text"],
.cardTambah input[type="password"],
.cardTambah input[type="number"],
.cardTambah input[type="file"],
.cardTambah select,
.cardTambah textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 14px;
  transition: border-color 0.2s;
}

.cardTambah input:focus,
.cardTambah select:focus,
.cardTambah textarea:focus {
  outline: none;
  border-color: #282d38;
}

.cardTambah .row {
  display: flex;
  gap: 20px;
  margin-bottom: 10px;
}

.cardTambah .col-md-6 {
  flex: 1;
}

/* Avatar preview */
.avatar-preview {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  display: block;
  margin: 10px auto;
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
</style>

<div class="container-fluid px-4 py-4">
  <!-- Header Section -->
  <div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
      <h1 class="text-3xl font-bold" style="color: #1f2937;">Data User</h1>

      <!-- SEARCH BAR -->
      <form action="{{ route('user.index') }}" method="GET" class="d-flex gap-2" style="flex: 1; max-width: 400px; margin: 0 20px;">
        <input type="text"
          name="search"
          class="form-control"
          placeholder="Cari nama karyawan..."
          value="{{ request('search') }}">
        <button type="submit" class="btn btn-asabri">Cari</button>
        @if(request('search'))
          <a href="{{ route('user.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </form>

      <!-- TOP RIGHT BUTTON -->
        <div>
          <button type="button" class="btn btn-asabri" id="btnTambahUser">
            <i class="fas fa-plus me-2"></i>Tambah User
          </button>
        </div>
    </div>
  </div>

  <!-- Search Result Info -->
@if(request('search'))
  <div class="alert alert-info mb-3">
    Hasil pencarian: <strong>{{ request('search') }}</strong>
    ({{ $karyawan->count() }} user ditemukan)
  </div>
@endif

  <!-- Success/Error Messages -->
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Modal Tambah -->
<div id="modalTambah" class="modalTambah">
  <div class="modal-content">
    <div class="modal-header">
      <span class="close" data-modal="modalTambah">&times;</span>
    </div>

    <div class="modal-body">
      <div class="cardTambah">
        <h2 style="font-weight: bold; font-size: 25px; margin-bottom: 50px;">
          FORM TAMBAH USER
        </h2>

        {{-- Error message --}}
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

        <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data" id="formTambahUser">
          @csrf

          <div class="row">
            <div class="col-md-6">
              {{-- ID KARYAWAN --}}
              <label>ID KARYAWAN <span class="text-danger">*</span></label>
              <input type="text" name="id_karyawan" placeholder="Masukkan ID Karyawan" value="{{ old('id_karyawan') }}" required>
            </div>

            <div class="col-md-6">
              {{-- NAMA KARYAWAN --}}
              <label>NAMA KARYAWAN <span class="text-danger">*</span></label>
              <input type="text" name="nama_karyawan" placeholder="Masukkan Nama Karyawan" value="{{ old('nama_karyawan') }}" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              {{-- KODE KANCAB --}}
              <label>KODE KANCAB <span class="text-danger">*</span></label>
              <input type="text" name="kode_kancab" placeholder="Masukkan Kode Kancab" value="{{ old('kode_kancab') }}" required>
            </div>

            <div class="col-md-6">
              {{-- JABATAN --}}
              <label>JABATAN <span class="text-danger">*</span></label>
              <input type="text" name="jabatan" placeholder="Masukkan Jabatan" value="{{ old('jabatan') }}" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              {{-- STATUS KARYAWAN --}}
              <label>STATUS KARYAWAN <span class="text-danger">*</span></label>
              <select name="status_karyawan" class="form-control" required>
                <option value="">-- Pilih Status --</option>
                <option value="1" {{ old('status_karyawan') == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('status_karyawan') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
              </select>
            </div>

            <div class="col-md-6">
              {{-- POSISI --}}
              <label>POSISI <span class="text-danger">*</span></label>
              <input type="text" name="posisi" placeholder="Masukkan Posisi" value="{{ old('posisi') }}" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              {{-- PASSWORD --}}
              <label>PASSWORD <span class="text-danger">*</span></label>
              <input type="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
            </div>

            <div class="col-md-6">
              {{-- ROLE --}}
              <label>ROLE <span class="text-danger">*</span></label>
              <select name="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                <option value="User" {{ old('role') == 'User' ? 'selected' : '' }}>User</option>
              </select>
            </div>
          </div>

          {{-- FOTO KARYAWAN --}}
          <label>FOTO KARYAWAN</label>
          <input type="file" name="foto_karyawan" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewImage(this, 'previewTambah')">
          <div class="text-center mt-2">
            <img id="previewTambah" class="avatar-preview d-none" alt="Preview">
          </div>

          {{-- SUBMIT --}}
          <button type="submit" class="btn btn-asabri" style="margin-top: 20px; width: 100%; height: 45px;">
            Konfirmasi Penambahan
          </button>
        </form>

      </div>
    </div>
  </div>
</div>

  <!-- Table Section -->
  <div id="user">
    <div class="card shadow-sm" style="border: none; background-color: white;">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table id="myTable" class="table table-hover mb-0">
            <thead>
              <tr>
                <th class="px-4 py-3" style="width: 60px;">No</th>
                <th class="px-4 py-3" style="width: 120px;">ID Karyawan</th>
                <th class="px-4 py-3">Nama Karyawan</th>
                <th class="px-4 py-3">Jabatan</th>
                <th class="px-4 py-3">Posisi</th>
                <th class="px-4 py-3 text-center" style="width: 100px;">Role</th>
                <th class="px-4 py-3 text-center" style="width: 120px;">Status</th>
                <th class="px-4 py-3 text-center" style="width: 120px;">Aksi</th>
              </tr>
            </thead>
            <tbody id="tableKaryawan">
                @forelse ($karyawan as $i => $data)
                    <tr>
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3">{{ $data->id_karyawan }}</td>
                    <td class="px-4 py-3">
                        <div class="d-flex align-items-center">
                        @if ($data->foto_karyawan)
                            <img src="{{ asset('storage/' . $data->foto_karyawan) }}" alt="{{ $data->nama_karyawan }}" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 12px; flex-shrink: 0;">
                            {{ strtoupper(substr($data->nama_karyawan, 0, 2)) }}
                            </div>
                        @endif
                        <span>{{ $data->nama_karyawan }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $data->jabatan }}</td>
                    <td class="px-4 py-3">{{ $data->posisi }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="badge {{ $data->role == 'Admin' ? 'bg-primary' : 'bg-info' }}">
                        {{ $data->role }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="badge {{ $data->status_karyawan == 1 ? 'bg-success' : 'bg-secondary' }}">
                        {{ $data->status_karyawan == 1 ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="action-buttons d-flex justify-content-center gap-2">
                        <button class="btn btn-edit btn-sm btnEdit" data-id="{{ $data->id_krywn }}">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button type="button" class="btn btn-delete btn-sm btnOpenDeleteModal" data-id="{{ $data->id_krywn }}" data-action="{{ route('user.delete', $data->id_krywn) }}">
                            <i class="bi bi-trash3"></i>
                        </button>
                        </div>
                    </td>
                    </tr>
                @empty
                    <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                        <p class="text-muted">
                        @if(request('search'))
                            Tidak ada hasil untuk "{{ request('search') }}"
                        @else
                            Tidak ada data karyawan
                        @endif
                        </p>
                    </td>
                    </tr>
                @endforelse
                </tbody>
          </table>
        </div>

            <!-- Pagination -->
            <div class="pagination-container">
                <div class="page-size-selector">
                    <label>Tampilkan:</label>
                    <select id="user-page-size">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    <span>data per halaman</span>
                </div>
                <div class="pagination-info" id="user-info"></div>
                <div class="pagination-controls" id="user-pagination"></div>
            </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="modalEdit">
  <div class="modal-content">
    <div class="modal-header">
      <span class="close" data-modal="modalEdit">&times;</span>
    </div>

    <div class="modal-body">
      <div class="cardTambah">
        <h2 style="font-weight: bold; font-size: 25px; margin-bottom: 50px;">
          FORM EDIT USER
        </h2>

        @if (isset($editData) && $editData)
          <form action="{{ route('user.update', $editData->id_krywn) }}" method="POST" enctype="multipart/form-data" id="formEditUser">
            @csrf
            @method('PUT')

            <div class="row">
              <div class="col-md-6">
                <label>ID KARYAWAN <span class="text-danger">*</span></label>
                <input type="text" name="id_karyawan" placeholder="Masukkan ID Karyawan" value="{{ $editData->id_karyawan }}" required>
              </div>

              <div class="col-md-6">
                <label>NAMA KARYAWAN <span class="text-danger">*</span></label>
                <input type="text" name="nama_karyawan" placeholder="Masukkan Nama Karyawan" value="{{ $editData->nama_karyawan }}" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <label>KODE KANCAB <span class="text-danger">*</span></label>
                <input type="text" name="kode_kancab" placeholder="Masukkan Kode Kancab" value="{{ $editData->kode_kancab }}" required>
              </div>

              <div class="col-md-6">
                <label>JABATAN <span class="text-danger">*</span></label>
                <input type="text" name="jabatan" placeholder="Masukkan Jabatan" value="{{ $editData->jabatan }}" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <label>STATUS KARYAWAN <span class="text-danger">*</span></label>
                <select name="status_karyawan" class="form-control" required>
                  <option value="1" {{ $editData->status_karyawan == 1 ? 'selected' : '' }}>Aktif</option>
                  <option value="0" {{ $editData->status_karyawan == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
              </div>

              <div class="col-md-6">
                <label>POSISI <span class="text-danger">*</span></label>
                <input type="text" name="posisi" placeholder="Masukkan Posisi" value="{{ $editData->posisi }}" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <label>PASSWORD <span class="text-muted">(Kosongkan jika tidak ingin mengubah)</span></label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" minlength="6">
              </div>

              <div class="col-md-6">
                <label>ROLE <span class="text-danger">*</span></label>
                <select name="role" class="form-control" required>
                  <option value="Admin" {{ $editData->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                  <option value="User" {{ $editData->role == 'User' ? 'selected' : '' }}>User</option>
                </select>
              </div>
            </div>

            <label>FOTO KARYAWAN</label>
            @if ($editData->foto_karyawan)
              <div class="text-center mb-2">
                <img src="{{ asset('storage/' . $editData->foto_karyawan) }}" alt="Current photo" class="avatar-preview">
                <p class="text-muted" style="font-size: 12px;">Foto saat ini</p>
              </div>
            @endif
            <input type="file" name="foto_karyawan" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewImage(this, 'previewEdit')">
            <div class="text-center mt-2">
              <img id="previewEdit" class="avatar-preview d-none" alt="Preview">
            </div>

            <button type="submit" class="btn btn-asabri" style="margin-top: 20px; width: 100%; height: 45px;">
              Konfirmasi Perubahan
            </button>
          </form>
        @endif

      </div>
    </div>
  </div>
</div>

<!-- MODAL KONFIRMASI DELETE -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center p-4">
        <h5 class="mb-3 fw-bold">Apakah anda yakin ingin menghapus user?</h5>

        <form id="formDeleteBarang" method="POST">
          @csrf
          @method('DELETE')

          <button type="submit" class="btn btn-danger w-100 mb-2">Ya, Hapus</button>
          <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">Batal</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Toast Notifications -->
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

@if (isset($editData) && $editData)
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Modal Edit - Auto open ketika ada editData
  const modalEdit = document.getElementById('modalEdit');
  const closeBtnEdit = document.querySelector('.close[data-modal="modalEdit"]');

  // Auto open modal edit
  if (modalEdit) {
    modalEdit.style.display = 'block';
  }

  // Close button
  if (closeBtnEdit) {
    closeBtnEdit.addEventListener('click', function() {
      modalEdit.style.display = 'none';
      // Redirect ke halaman user setelah close
      window.location.href = "{{ route('user.index') }}";
    });
  }

  // Close ketika klik di luar modal
  window.addEventListener('click', function(event) {
    if (event.target == modalEdit) {
      modalEdit.style.display = 'none';
      window.location.href = "{{ route('user.index') }}";
    }
  });
});
</script>
@endif

<script>

document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.btnEdit').forEach(button => {
    button.addEventListener('click', function() {
      const userId = this.dataset.id;
      window.location.href = `{{ url('/user/edit') }}/${userId}`;
    });
  });
});

document.addEventListener('DOMContentLoaded', function() {
  // Modal Tambah
  const modalTambah = document.getElementById('modalTambah');
  const btnTambah = document.getElementById('btnTambahUser'); // Ganti selector ini
  const closeBtn = document.querySelector('.close[data-modal="modalTambah"]');

  // Event listener untuk button tambah
  if (btnTambah) {
    btnTambah.addEventListener('click', function() {
      modalTambah.style.display = 'block';
    });
  }

  // Close button
  if (closeBtn) {
    closeBtn.addEventListener('click', function() {
      modalTambah.style.display = 'none';
    });
  }

  // Close ketika klik di luar modal
  window.addEventListener('click', function(event) {
    if (event.target == modalTambah) {
      modalTambah.style.display = 'none';
    }
  });

  // Image preview function
  window.previewImage = function(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.classList.remove('d-none');
      };
      reader.readAsDataURL(input.files[0]);
    }
  };
});

document.addEventListener("DOMContentLoaded", function () {
  const modalDelete = new bootstrap.Modal(document.getElementById("confirmDeleteModal"));
  const formDelete = document.getElementById("formDeleteBarang");

  document.querySelectorAll(".btnOpenDeleteModal").forEach(btn => {
    btn.addEventListener("click", function () {
      const actionUrl = this.getAttribute("data-action");
      formDelete.setAttribute("action", actionUrl);
      modalDelete.show();
    });
  });

  // Toast notifications
  @if(session('created'))
    new bootstrap.Toast(document.getElementById('toastCreated')).show();
  @endif
  @if(session('updated'))
    new bootstrap.Toast(document.getElementById('toastUpdated')).show();
  @endif
  @if(session('deleted'))
    new bootstrap.Toast(document.getElementById('toastDeleted')).show();
  @endif

  // Limit pagination buttons
//   limitPaginationButtons();
});

// Limit pagination to show: prev, 1, 2, 3, ..., last, next
// function limitPaginationButtons() {
//   const pagination = document.querySelector('#paginationContainer .pagination');
//   if (!pagination) return;

//   const items = Array.from(pagination.querySelectorAll('.page-item'));

//   // If 5 or fewer pages, show all
//   if (items.length <= 5) return;

//   // Find prev and next buttons
//   const prevBtn = items[0];
//   const nextBtn = items[items.length - 1];

//   // Get all page number items (excluding prev/next)
//   const pageItems = items.slice(1, -1);

//   // Hide all page items first
//   pageItems.forEach(item => {
//     item.classList.add('page-number');
//     item.style.display = 'none';
//   });

//   // Show first 3 pages
//   pageItems.slice(0, 3).forEach(item => {
//     item.style.display = 'inline-block';
//   });

//   // Show last page
//   if (pageItems.length > 3) {
//     pageItems[pageItems.length - 1].style.display = 'inline-block';

//     // Add dots if there's a gap
//     if (pageItems.length > 4) {
//       const existingDots = pagination.querySelector('.dots');
//       if (!existingDots) {
//         const dots = document.createElement('li');
//         dots.className = 'page-item disabled dots';
//         dots.innerHTML = '<span class="page-link">...</span>';
//         pageItems[pageItems.length - 1].before(dots);
//       }
//     }
//   }
// }

class Pagination {
    constructor(tableKaryawan, infoId, controlsId, pageSizeId) {
        this.tbody = document.getElementById(tableKaryawan);
        this.infoEl = document.getElementById(infoId);
        this.controlsEl = document.getElementById(controlsId);
        this.pageSizeSelect = document.getElementById(pageSizeId);

        this.currentPage = 1;
        this.pageSize = parseInt(this.pageSizeSelect.value);
        this.allRows = Array.from(this.tbody.querySelectorAll("tr"));
        this.filteredRows = [...this.allRows];

        this.pageSizeSelect.addEventListener("change", () => {
            this.pageSize = parseInt(this.pageSizeSelect.value);
            this.currentPage = 1;
            this.render();
        });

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

        for (let i = 1; i <= total; i++) {
            const btn = this.makeBtn(i, false, () => this.go(i), i === this.currentPage);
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

/* ================= INIT PAGINATION ================= */
let userPagination;

document.addEventListener("DOMContentLoaded", () => {
    // Inisialisasi pagination untuk user
    userPagination = new Pagination("tableKaryawan", "user-info", "user-pagination", "user-page-size");

    // Toast notifications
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

@if (isset($editData) && $editData)
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var modalEdit = new bootstrap.Modal(document.getElementById('modalEdit'));
      modalEdit.show();
    });
  </script>
@endif

<script>
  // Image preview function
  function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.classList.remove('d-none');
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  // Edit button handler
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.btnEdit').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.dataset.id;
            window.location.href = `{{ url('/user/edit') }}/${userId}`;
        });
        });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
      });
    }, 5000);
  });
</script>

@endsection
