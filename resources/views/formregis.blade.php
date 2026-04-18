@extends('layouts.main')
@section('title', 'form add user')
@section('content')
    <div class="container-fluid pt-3">
        <div class="card">
            <div class="card-header"></div>
            <div class="card-body">
                <form action="/saveuser" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="number" name="nik" class="form-control" required>
                    </div>

                    <div class="form group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="form group">
                        <label>Username</label>
                        <input type="email" name="username" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form group" style="padding-top: 20px">
                        <button type="submit" class="btn btn-dark">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
