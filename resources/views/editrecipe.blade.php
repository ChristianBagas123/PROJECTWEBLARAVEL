@extends('layouts.main')
@section('title', 'form edit recipe')
@section('content')
    <div class="container-fluid pt-3">
            <div class="card">
                <div class="card-header"></div>
                <div class="card-body">
                <form action="/update/{{ $id_recipe->id }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $id_recipe->title }}">
                        </div>

                        <div class="form group">
                            <label>Description</label>
                            <input type="text" name="description" class="form-control" value="{{ $id_recipe->description }}">
                        </div>

                        <div class="form-group mb-3">
                            <label>Ingredients</label>
                            <textarea class="form-control" name="ingredient" rows="8"
                                placeholder="Masukkan setiap bahan di baris baru, contoh:&#10;100 gr batang brokoli&#10;50 gr kulit wortel&#10;...">{{ $id_recipe->ingredient }}</textarea>
                        </div>

                        <div class="form group">
                            <label>Prep-Time</label>
                            <input type="number" min="5" max="60" name="prep_time" class="form-control" value="{{ $id_recipe->prep_time }}">
                        </div>

                        <div class="form group">
                            <label>Cook-Time</label>
                            <input type="number" min="5" max="60" name="cook_time" class="form-control" value="{{ $id_recipe->cook_time }}">
                        </div>

                        <div class="form group">
                            <label>Serving</label>
                            <input type="number" min="1" max="100" name="serving" class="form-control" value="{{ $id_recipe->serving }}">
                        </div>

                        <div class="form group">
                            <label>Foto</label>
                            <input type="file" accept="image/*" name="foto" class="form-control-file">
                        </div>

                        <div class="form group">
                            @if ($id_recipe->foto)
                                <img src="{{ asset('storage/' . $id_recipe->foto) }}" alt="{{ $id_recipe->title }} Foto"
                                    style="width: 180px; height: 200px; border-radius: 10px">
                            @else
                                <img src="https://upload.wikimedia.org/wikipedia/commons/1/14/No_Image_Available.jpg" alt="No Image" width="180"
                                    height="200" border-radius="10">
                            @endif
                        </div>

                        <div class="form group" style="padding-top: 20px">
                            <button type="submit" class="btn btn-dark">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection
