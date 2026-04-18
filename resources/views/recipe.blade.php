@extends('layouts.main')
@section('title', 'recipe')
@section('search')
    <form class="d-flex order-lg-0 order-1 me-auto" action="/searchadmin"> {{-- order-lg-0 untuk di kiri pada layar besar, order-1 untuk setelah
        logo di layar kecil --}}
        <input class="form-control me-2" type="search" name="q" placeholder="Cari resep viral di sini" aria-label="Search">
        <button class="btn btn-outline-dark" type="submit"><i class="bi bi-search"></i></button>
    </form>
@endsection
@section('login')
    <a class="btn btn-dark" href="/recipe/form-recipe">Tambah Resep</a>
    <div class="dropdown float-right">
        <button class="btn btn-dark dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <i class="bi bi-person-circle"></i> User
        </button>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
            <a class="dropdown-item" href="#">
                <div class="media">
                    <div class="media-body">
                        <i class="bi bi-person-square"></i><h5 class="mt-0">{{ Auth::user()->nama ?? "No User"}}</h5>
                    </div>
                </div>
            </a>
            <a class="dropdown-item" href="/ubahpass"><i class="bi bi-building-fill-lock"></i></i> Change Password</a>
            <a class="dropdown-item" href="/logout"><i class="bi bi-power"></i> Logout</a>
        </div>
    </div>
@endsection
@section('content')
    <h1>Resep Makanan Viral Terbaru</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach ($rcp as $idx => $r)
            <div class="col">
                <div class="card h-100">
                @if ($r->foto)
                    <img src="{{ asset('storage/' . $r->foto) }}" alt="{{ $r->title }} Foto"
                        style="width: 100%; height: 200px; object-fit: cover; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                @else
                    <img src="https://upload.wikimedia.org/wikipedia/commons/1/14/No_Image_Available.jpg" alt="No Image" width="180"
                        height="200" object-fit="cover" border-top-left-radius="10" border-top-right-radius="10">
                @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $r->title }}</h5>
                        <p class="card-text mb-auto">{{ $r->description }}</p>
                        <div class="mt-3"> {{-- Group tombol agar tetap bersama dan beri margin atas --}}
                            <a href="/dtlresepadmin/{{ $r->id }}" class="btn btn-dark">Lihat Resep</a>
                            <a href="/recipe/form-ubah/{{ $r->id }}" class="btn btn-sm btn-outline-secondary ms-2"><i class="bi bi-pencil-square"></i></a>
                            <a href="/delete/{{ $r->id }}" class="btn btn-sm btn-outline-secondary ms-1"><i class="bi bi-trash"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
