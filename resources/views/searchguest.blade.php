@extends('layouts.main')
@section('title', 'Home')
@section('search')
    <form class="d-flex order-lg-0 order-1 me-auto" action="/searchguest"> {{-- order-lg-0 untuk di kiri pada layar besar, order-1 untuk setelah
        logo di layar kecil --}}
        <input class="form-control me-2" type="search" name="q" placeholder="Cari resep viral di sini" aria-label="Search">
        <button class="btn btn-outline-dark" type="submit"><i class="bi bi-search"></i></button>
    </form>
@endsection
@section('login')
    <a class="btn btn-dark" href="/login">Login Admin</a>
@endsection
@section('content')
    <h1>Resep Makanan Viral Terbaru</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach ($data as $d)
            <div class="col">
                <div class="card h-100">
                @if ($d->foto)
                    <img src="{{ asset('storage/' . $d->foto) }}" alt="{{ $d->title }} Foto"
                        style="width: 100%; height: 200px; object-fit: cover; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                @else
                    <img src="https://upload.wikimedia.org/wikipedia/commons/1/14/No_Image_Available.jpg" alt="No Image" width="180"
                        height="200" object-fit="cover" border-top-left-radius="10" border-top-right-radius="10">
                @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $d->title }}</h5>
                        <p class="card-text mb-auto">{{ $d->description }}</p>
                        <div class="mt-3"> {{-- Group tombol agar tetap bersama dan beri margin atas --}}
                            <a href="/dtlresepguest/{{ $d->id }}" class="btn btn-dark">Lihat Resep</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
