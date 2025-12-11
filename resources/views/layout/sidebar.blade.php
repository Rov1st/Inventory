@php
    $seg = request()->segment(1);
    $route = request()->route()->getName();
@endphp

<style>
    a {
        text-decoration: none !important;
    }

    nav a:not(.active-link) {
        color: white !important;
    }

    nav a:not(.active-link):hover {
        color: #d1d5db !important;
    }

    nav a.active-link {
        background-color: #282d38;
        color: white !important;
    }

    .dropdown-wrapper {
        /* Pastikan tidak ada position absolute/fixed */
        position: relative;
    }

    .dropdown-toggle {
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }

    .dropdown-toggle::after {
        content: "▼";
        font-size: 10px;
        transition: transform 0.3s ease;
    }

    .dropdown-toggle.open::after {
        transform: rotate(180deg);
    }

    /* INI YANG PENTING - Jangan pakai max-height atau grid yang ribet */
    .dropdown-content {
        height: 0;
        overflow: hidden;
        transition: height 0.3s ease;
    }

    .dropdown-content.show {
        height: auto;
    }

    .dropdown-item {
        padding-left: 1.5rem !important;
        font-size: 13px;
        display: block;
    }
</style>

<aside class="text-white min-h-screen p-3" style="background-color: #22262f; width: 210px; font-size: 13px;">

    <h2 class="text-xl font-semibold mb-4 pb-2 border-b-2 border-white">Menu</h2>

    <nav class="font-semibold text-base">

        <!-- Dropdown Laporan -->
        @if (session('role') === 'admin')
            <div class="dropdown-wrapper mb-4">
                <a href="javascript:void(0)" class="block px-3 py-2 rounded dropdown-toggle" onclick="toggleDropdown(this)">
                    <span>Laporan</span>
                </a>
                <div class="dropdown-content" id="dropdown-laporan">
                    <a href="{{ route('tampil-laporan') }}"
                        class="block px-3 py-2 rounded dropdown-item {{ $seg === 'tampil-laporan' ? 'active-link' : '' }}">
                        Peminjaman-Permintaan
                    </a>
                    <a href="{{ route('tampil-hilang') }}"
                        class="block px-3 py-2 rounded dropdown-item {{ $seg === 'tampil-hilang' ? 'active-link' : '' }}">
                        Hilang
                    </a>
                </div>
            </div>
        @endif

        <a href="{{ route('form.index') }}"
            class="block px-3 py-2 rounded mb-4 {{ $seg === 'form' ? 'active-link' : '' }}">
            Form Pinjam
        </a>

        <a href="{{ route('barang.index') }}"
            class="block px-3 py-2 rounded mb-4 {{ $seg === 'barang' ? 'active-link' : '' }}">
            Barang
        </a>

        @if (session('role') === 'admin')
            <a href="{{ route('status_pinjam.index') }}"
                class="block px-3 py-2 rounded mb-4 {{ $seg === 'status' ? 'active-link' : '' }}">
                Daftar Transaksi
            </a>

            <a href="{{ route('user.index') }}" class="block px-3 py-2 rounded {{ $seg === 'user' ? 'active-link' : '' }}">
                User
            </a>
        @else
            <a href="{{ route('status_pinjam.index_user') }}"
                class="block px-3 py-2 rounded mb-4 {{ $seg === 'status' ? 'active-link' : '' }}">
                Daftar Transaksi
            </a>
        @endif

    </nav>
</aside>

<script>
    function toggleDropdown(element) {
        const dropdownContent = element.nextElementSibling;
        const isOpen = dropdownContent.classList.contains('show');

        if (isOpen) {
            // Tutup dropdown
            const height = dropdownContent.scrollHeight;
            dropdownContent.style.height = height + 'px';

            setTimeout(() => {
                dropdownContent.style.height = '0px';
            }, 10);

            setTimeout(() => {
                dropdownContent.classList.remove('show');
            }, 300);

            element.classList.remove('open');
        } else {
            // Buka dropdown
            dropdownContent.classList.add('show');
            const height = dropdownContent.scrollHeight;
            dropdownContent.style.height = '0px';

            setTimeout(() => {
                dropdownContent.style.height = height + 'px';
            }, 10);

            setTimeout(() => {
                dropdownContent.style.height = 'auto';
            }, 300);

            element.classList.add('open');
        }
    }
</script>
