<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:20',
        ]);

        session([
            'nama' => $data['nama'],
            'nim'  => $data['nim'],
        ]);

        return redirect()->route('mahasiswa.tampil');
    }

    public function tampil()
    {
        if (!session()->has('nama')) {
            return redirect()->route('mahasiswa.form');
        }

        return view('tampil', [
            'nama' => session('nama'),
            'nim'  => session('nim'),
        ]);
    }
}