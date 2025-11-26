@php
    $seg = request()->segment(1);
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
</style>

<aside class="text-white min-h-screen p-3 space-y-6"
       style="background-color: #22262f; width: 210px; font-size: 13px;">

    <h2 class="text-xl font-semibold mb-4 border-b-2 border-white">Menu</h2>

    <nav class="space-y-4 font-semibold text-base">

        <a href="/"
           class="block px-3 py-2 rounded {{ $seg === null ? 'active-link' : '' }}">
            Laporan
        </a>

        <a href="{{ route('form.index') }}"
           class="block px-3 py-2 rounded {{ $seg === 'form' ? 'active-link' : '' }}">
            Form Pinjam
        </a>

        <a href="{{ route('barang.index') }}"
           class="block px-3 py-2 rounded {{ $seg === 'barang' ? 'active-link' : '' }}">
            Barang
        </a>

        <a href="{{ route('status_pinjam.index') }}"
           class="block px-3 py-2 rounded {{ $seg === 'status' ? 'active-link' : '' }}">
            Daftar Transaksi
        </a>
{{-- 
        <a href="{{ route('barang_hilang.index') }}"
           class="block px-3 py-2 rounded {{ $seg === 'barang-hilang' ? 'active-link' : '' }}">
            Request Barang Hilang
        </a> --}}
    </nav>
</aside>
