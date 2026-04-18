<?php

namespace App\Http\Controllers;

use App\Recipe;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{
    public function recipe(){
        $recipe = Recipe::orderBy('id', 'desc')->get();
        return view('recipe', ['rcp' => $recipe]);
    }

    public function home(){
        $recipe = Recipe::orderBy('id', 'desc')->get();
        return view('home', ['rcp' => $recipe]);
    }

    public function addrecipe(){
        return view('formrecipe');
    }

    public function saverecipe(Request $request){
        if($request->hasFile('foto'))
        {
            $file_name = time().'-'.$request->file('foto')->getClientOriginalName();
            $path = $request->file('foto')->storeAs('foto', $file_name, 'public');
        }
        else
        {
            $path = '';
        }

        Recipe::create([
            'title' => $request->title,
            'description' => $request->description,
            'ingredient' => $request->ingredient,
            'prep_time' => $request->prep_time,
            'cook_time' => $request->cook_time,
            'serving' => $request->serving,
            'foto' => $path
        ]);

        return redirect('/recipe')->with('alert', 'Data berhasil disimpan');
    }

    public function editrecipe($id){
        $id = Recipe::find($id);
        return view('editrecipe', ['id_recipe' => $id]);
    }

    public function updaterecipe($id, Request $request){
        $recipe = Recipe::find($id);
        $recipe->title = $request->title;
        $recipe->description = $request->description;
        $recipe->ingredient = $request->ingredient;
        $recipe->prep_time = $request->prep_time;
        $recipe->cook_time = $request->cook_time;
        $recipe->serving = $request->serving;

        if($request->foto)
        {
            if($recipe->foto)
            {
                Storage::disk('public')->delete($recipe->foto);
            }

            $file_name = time().'-'.$request->file('foto')->getClientOriginalName();
            $path = $request->file('foto')->storeAs('foto', $file_name, 'public');

            $recipe->foto = $path;
        }

        $recipe->save();

        return redirect('recipe')->with('alert', 'Data berhasil diubah');
    }

    public function deleterecipe($id)
    {
        //Mengambil Id yang akan dihapus
        $rcp = Recipe::find($id);

        $rcp->delete();
        return redirect('/recipe')->with('alert', 'Data Berhasil di Hapus');
    }

    public function actsearchguest(Request $request){

        $cari = $request->input('q');
        $recipe = Recipe::where('title', 'like', '%' . $cari . '%')->get();

        return view('searchguest', ['data' => $recipe]);
    }

    public function actsearchadmin(Request $request){

        $cari = $request->input('q');
        $recipe = Recipe::where('title', 'like', '%' . $cari . '%')->get();

        return view('searchadmin', ['data' => $recipe]);
    }

    public function login(){

        return view('login');
    }

    public function logout(){

        Auth::logout();
        return redirect('/');
    }

    public function ceklogin(Request $request){
        if(!Auth::attempt([
            'username' => $request->username,
            'password' => $request->password
        ]))
        {
            return redirect('/login');
        }
        else
        {
            return redirect('/recipe');
        }

    }

    public function ubahpass(Request $request){

        return view('formpass');
    }

    public function updatepass(Request $request){

        if($request->password == $request->konfirmasi_password)
        {
            $user = Auth::user();

            $user->password = bcrypt($request->password);
            $user->save();

            return redirect('/ubahpass')->with('info', 'Password berhasil diubah');
        }
        else
        {
            return redirect('/ubahpass')->with('info', 'Password gagal diubah');
        }
    }

    public function dtlresepadmin($id)
    {
        // Cari resep berdasarkan ID
        $recipe = Recipe::find($id);

        // Jika resep tidak ditemukan, redirect atau tampilkan error 404
        if (!$recipe) {
            // Option 1: Redirect kembali dengan pesan error
            // return redirect('/recipe')->with('error', 'Resep tidak ditemukan.');
            // Option 2: Tampilkan halaman 404 (lebih baik untuk kasus tidak ditemukan)
            return abort(404);
        }

        // Kirim data resep ke view detailresep.blade.php
        return view('detailresepadmin', compact('recipe'));
    }

    public function dtlresepguest($id)
    {
        // Cari resep berdasarkan ID
        $recipe = Recipe::find($id);

        // Jika resep tidak ditemukan, redirect atau tampilkan error 404
        if (!$recipe) {
            // Option 1: Redirect kembali dengan pesan error
            // return redirect('/recipe')->with('error', 'Resep tidak ditemukan.');
            // Option 2: Tampilkan halaman 404 (lebih baik untuk kasus tidak ditemukan)
            return abort(404);
        }

        // Kirim data resep ke view detailresep.blade.php
        return view('detailresepguest', compact('recipe'));
    }

    public function adduser(){
        return view('formregis');
    }

    public function saveuser(Request $request){

        User::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => bcrypt($request->password)
        ]);

        return redirect('/login')->with('alert', 'Data berhasil disimpan');
    }
}
