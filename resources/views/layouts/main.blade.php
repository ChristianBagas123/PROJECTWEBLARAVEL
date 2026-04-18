<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.0/css/dataTables.dataTables.css">

    <title>.:Website - @yield('title'):.</title>

    <style>
        /* CSS Kustom untuk Dropdown Item */
        .dropdown-item.active,
        .dropdown-item:active {
            color: #fff; /* Pastikan teks tetap putih atau warna kontras lainnya */
            background-color: #6c757d; /* Warna abu-abu sekunder Bootstrap */
        }
        .form-control:focus {
            border-color: #6c757d; /* Warna abu-abu sekunder Bootstrap */
            box-shadow: 0 0 0 0.25rem rgba(108, 117, 125, 0.25); /* Sesuaikan bayangan dengan warna abu-abu */
        }
    </style>
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container">
            {{-- Search Form (Left) --}}
            @yield('search')

            {{-- Logo --}}
            <a class="navbar-brand order-lg-1 order-0 mx-auto" href="#"> {{-- order-lg-1 untuk di tengah pada layar besar, order-0 untuk paling kiri pada layar kecil --}}
                <img src="{{ asset('images/vifoodie.png') }}" alt="Vifoodie Logo" height="80" width="200">
            </a>

            {{-- Toggle Button for smaller screens --}}
            <button class="navbar-toggler order-lg-2 order-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Login/Register (Right) --}}
            <ul class="navbar-nav ms-2 order-lg-3 order-4"> {{-- ms-2 untuk margin kiri, order-lg-3 untuk di kanan pada layar besar --}}
                <li class="nav-item">
                    @yield('login')
                </li>
            </ul>
        </div>
    </nav>

<header class="hero mt-5">
    <div class="container" style="padding-top: 75px">
        <h1 align="center">Selamat Datang di ViFoodie!</h1>
        <p class="lead" align="center">Website kumpulan resep makanan viral untuk Anda!</p>
    </div>
</header>

<div class="viral-recipes container mt-4">
    @yield('content')
</div>

<footer class="bg-light py-3 mt-5 text-center">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} ViFoodie. All rights reserved.</p>
        </div>
    </footer>

<script src="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js](https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js)" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.3.0/js/dataTables.js"></script>
    <script>
        new DataTable('#example');
    </script>
  </body>
</html>
