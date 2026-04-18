<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Ubah Password ViFoodie</title>

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <style>
        body {
            background-color: #f8f9fa; /* Warna latar belakang abu-abu muda */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; /* Pastikan halaman mengambil tinggi viewport penuh */
        }
        .change-password-container {
            max-width: 450px; /* Sedikit lebih lebar dari login jika perlu */
            width: 100%;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            background-color: #ffffff;
        }
        .change-password-container h2 {
            margin-bottom: 30px;
            text-align: center;
            color: #343a40;
        }
        .form-label {
            font-weight: bold;
        }
        .btn-dark {
            background-color:rgb(62, 65, 68); /* Warna biru Bootstrap */
            border-color: #f8f9fa;
        }
        .btn-dark:hover {
            background-color:rgb(29, 29, 29);
            border-color: #f8f9fa;
        }
        .text-center a {
            color:rgb(120, 120, 120);
            text-decoration: none;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
        .logo-login { /* Menggunakan kelas yang sama agar konsisten */
            display: block;
            margin: 0 auto 20px auto;
            max-height: 80px;
        }
        .form-control:focus {
            border-color: #6c757d; /* Warna abu-abu sekunder Bootstrap */
            box-shadow: 0 0 0 0.25rem rgba(108, 117, 125, 0.25); /* Sesuaikan bayangan dengan warna abu-abu */
        }
    </style>
</head>
<body>
    <div class="change-password-container">
        <img src="{{ asset('images/vifoodie.png') }}" alt="ViFoodie Logo" class="logo-login">
        <h2>Ubah Password Anda</h2>

        <form method="POST" action="/updatepass">
            @csrf

            <div class="mb-3">
                <label for="new_password" class="form-label">Password Baru</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <div class="mb-3">
                <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <input type="password" class="form-control" name="konfirmasi_password" required>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-dark btn-lg">Ubah Password</button>
            </div>

            <div class="text-center mt-3">
                <a href="/recipe">Kembali ke Beranda</a>
            </div>
        </form>
    </div>

    {{-- Bootstrap 5 JavaScript Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
