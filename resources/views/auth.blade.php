<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign in to Invasabri</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Kanit', sans-serif;
        }
    </style>
</head>

<body class="bg-light vh-100 d-flex flex-column justify-content-center align-items-center">
    <div>
        <img src="Logo1.png" alt="logo" class="img-fluid" style="width:200px">
    </div>
    <div>
        <h2>Masuk ke Invasabri</h2>
    </div>
    <form action="/login" method="POST" class="d-flex flex-column w-25 py-4">
        @csrf

        <label for="id_karyawan" class="px-2 mb-1 fs-4">ID</label>
        <input type="text" name="id_karyawan" class="form-control form-control-lg mb-2"
            placeholder="Masukkan ID Karyawan" required>

        <label for="password" class="px-2 mb-1 fs-4">Password</label>
        <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password"
            required>

        <button type="submit" class="mt-5 rounded-3 bg-dark text-white py-1 fs-4">Masuk</button>
    </form>
    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            {{ $errors->first() }}
        </div>
    @endif
</body>

</html>
