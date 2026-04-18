@extends('layouts.main') {{-- Asumsi Anda memiliki layout utama bernama 'layouts.main' --}}
@section('title', 'Detail Resep')

@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h2 class="card-title mb-0">{{ $recipe->title }}</h2>
                    </div>
                    <div class="card-body">
                        @if ($recipe->foto)
                            <div class="text-center mb-4">
                                <img src="{{ asset('storage/' . $recipe->foto) }}" class="img-fluid rounded" alt="{{ $recipe->title }}" style="max-height: 400px; object-fit: cover;">
                            </div>
                        @else
                            <div class="text-center mb-4">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/1/14/No_Image_Available.jpg" class="img-fluid rounded" alt="No Image" style="max-height: 400px; object-fit: cover;">
                            </div>
                        @endif

                        <div class="row text-center mb-4">
                            <div class="col-md-4">
                                <h5>Waktu Persiapan</h5>
                                <p>{{ $recipe->prep_time }} menit</p>
                            </div>
                            <div class="col-md-4">
                                <h5>Waktu Memasak</h5>
                                <p>{{ $recipe->cook_time }} menit</p>
                            </div>
                            <div class="col-md-4">
                                <h5>Porsi</h5>
                                <p>{{ $recipe->serving }} orang</p>
                            </div>
                        </div>

                        @if ($recipe->ingredient)
                            <h4 class="mt-4">Bahan-Bahan</h4>
                            <ul>
                                @foreach (explode("\n", $recipe->ingredient) as $ingredient)
                                    @if (trim($ingredient) !== '')
                                        <li>{{ trim($ingredient) }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif

                        <hr>

                        <div class="text-center mt-4">
                            <a href="/recipe" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
