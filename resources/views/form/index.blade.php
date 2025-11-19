{{-- resources/views/dashboard.blade.php --}}
@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            margin-top: 20px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .row {
            display: flex;
            gap: 20px;
        }

        .row .col {
            flex: 1;
        }

        button {
            padding: 10px 20px;
            background: #333;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            opacity: 0.9;
        }

        .btn-add {
            margin-top: 20px;
            background-color: #22262f;
        }

        .btn-submit {
            width: 100%;
            margin-top: 40px;
            padding: 15px;
            font-size: 16px;
            background-color: #22262f;
        }

        .btn-asabri{
            height: 48px;
        }
    </style>
</head>

<body>

<div class="card">
<h2 style="font-weight: bold; font-size: 25px; margin-bottom: 50px;">FORM PEMINJAMAN</h2>

    <!-- NAMA -->
    <label>NAMA (dropdown / isi sendiri ?)</label>

        <div class="col">
            <select>
                <option>Budi</option>
                <option>Lany</option>
                <option>Setia</option>
                <option>Asep</option>
            </select>
        </div>

    <!-- BARANG & Quantity -->
    <label>BARANG (dropdown)</label>

    <div class="row">
        <div class="col">
            <select>
                <option>Meja</option>
                <option>Kursi</option>
                <option>Tisu</option>
            </select>
        </div>

        <div class="col" style="margin-top: -30px">
            <label style="margin-top: 0;">Quantity</label>
             <input type="number">
        </div>
    </div>

    <button class="btn-asabri">+ Tambah Barang Pinjam</button>

    <!-- TANGGAL -->
    <label>TANGGAL PEMINJAMAN (date)</label>
    <input type="date">

    <!-- NOTE -->
    <label>NOTE (optional)</label>
    <textarea rows="3" placeholder="Value"></textarea>

    <!-- SUBMIT -->
    <button class="btn-asabri">Konfirmasi Pinjam</button>
</div>

</body>
@endsection
