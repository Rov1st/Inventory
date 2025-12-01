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
        <button type="button" class="btn btn-asabri" data-bs-toggle="modal" data-bs-target="#modalTambah">
          <i class="fas fa-plus me-2" style="margin-left: -8px;"></i>Tambah User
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
  <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahLabel" style="font-weight: bold;">
            <i class="fas fa-user-plus me-2"></i>FORM TAMBAH USER
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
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
                <label class="form-label">ID Karyawan <span class="text-danger">*</span></label>
                <input type="text" name="id_karyawan" class="form-control" value="{{ old('id_karyawan') }}" required>
              </div>

              <div class="col-md-6">
                {{-- NAMA KARYAWAN --}}
                <label class="form-label">Nama Karyawan <span class="text-danger">*</span></label>
                <input type="text" name="nama_karyawan" class="form-control" value="{{ old('nama_karyawan') }}" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                {{-- KODE KANCAB --}}
                <label class="form-label">Kode Kancab <span class="text-danger">*</span></label>
                <input type="text" name="kode_kancab" class="form-control" value="{{ old('kode_kancab') }}" required>
              </div>

              <div class="col-md-6">
                {{-- JABATAN --}}
                <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                {{-- STATUS KARYAWAN --}}
                <label class="form-label">Status Karyawan <span class="text-danger">*</span></label>
                <select name="status_karyawan" class="form-select" required>
                  <option value="">-- Pilih Status --</option>
                  <option value="1" {{ old('status_karyawan') == '1' ? 'selected' : '' }}>Aktif</option>
                  <option value="0" {{ old('status_karyawan') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
              </div>

              <div class="col-md-6">
                {{-- POSISI --}}
                <label class="form-label">Posisi <span class="text-danger">*</span></label>
                <input type="text" name="posisi" class="form-control" value="{{ old('posisi') }}" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                {{-- PASSWORD --}}
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control" required minlength="6">
                <small class="text-muted">Minimal 6 karakter</small>
              </div>

              <div class="col-md-6">
                {{-- ROLE --}}
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <select name="role" class="form-select" required>
                  <option value="">-- Pilih Role --</option>
                  <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                  <option value="User" {{ old('role') == 'User' ? 'selected' : '' }}>User</option>
                </select>
              </div>
            </div>

            {{-- FOTO KARYAWAN --}}
            <label class="form-label">Foto Karyawan (optional)</label>
            <input type="file" name="foto_karyawan" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewImage(this, 'previewTambah')">
            <img id="previewTambah" class="avatar-preview d-none" alt="Preview">
            <small class="text-muted d-block">Format: JPG, JPEG, PNG, WEBP. Max: 2MB</small>

          </form>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-2" style="margin-left: -8px;"></i>Batal
          </button>
          <button type="submit" form="formTambahUser" class="btn btn-asabri">
            <i class="fas fa-check me-2" style="margin-left: -8px;"></i>Konfirmasi Penambahan
          </button>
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
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      @if (isset($editData) && $editData)
        <form action="{{ route('user.update', $editData->id_krywn) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="modal-header">
            <h5 class="modal-title" id="modalEditLabel">
              <i class="fas fa-user-edit me-2"></i>Edit User
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            <div class="row">
              <div class="col-md-6">
                <label class="form-label">ID Karyawan <span class="text-danger">*</span></label>
                <input type="text" name="id_karyawan" class="form-control" value="{{ $editData->id_karyawan }}" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">Nama Karyawan <span class="text-danger">*</span></label>
                <input type="text" name="nama_karyawan" class="form-control" value="{{ $editData->nama_karyawan }}" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <label class="form-label">Kode Kancab <span class="text-danger">*</span></label>
                <input type="text" name="kode_kancab" class="form-control" value="{{ $editData->kode_kancab }}" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                <input type="text" name="jabatan" class="form-control" value="{{ $editData->jabatan }}" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <label class="form-label">Status Karyawan <span class="text-danger">*</span></label>
                <select name="status_karyawan" class="form-select" required>
                  <option value="1" {{ $editData->status_karyawan == 1 ? 'selected' : '' }}>Aktif</option>
                  <option value="0" {{ $editData->status_karyawan == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Posisi <span class="text-danger">*</span></label>
                <input type="text" name="posisi" class="form-control" value="{{ $editData->posisi }}" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <label class="form-label">Password (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" name="password" class="form-control" minlength="6">
                <small class="text-muted">Minimal 6 karakter</small>
              </div>

              <div class="col-md-6">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <select name="role" class="form-select" required>
                  <option value="Admin" {{ $editData->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                  <option value="User" {{ $editData->role == 'User' ? 'selected' : '' }}>User</option>
                </select>
              </div>
            </div>

            <label class="form-label">Foto Karyawan</label>
            @if ($editData->foto_karyawan)
              <div class="mb-2">
                <img src="{{ asset('storage/' . $editData->foto_karyawan) }}" alt="Current photo" class="avatar-preview">
              </div>
            @endif
            <input type="file" name="foto_karyawan" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewImage(this, 'previewEdit')">
            <img id="previewEdit" class="avatar-preview d-none" alt="Preview">
            <small class="text-muted d-block">Format: JPG, JPEG, PNG, WEBP. Max: 2MB</small>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              <i class="fas fa-times me-2"></i>Batal
            </button>
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save me-2"></i>Update
            </button>
          </div>
        </form>
      @endif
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

<script>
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
