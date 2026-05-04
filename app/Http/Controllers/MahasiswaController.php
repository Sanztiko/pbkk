<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller

{
    public function index()
    {
        $data['master'] = array('title' => 'Daftar Mahasiswa');
        $data['mahasiswa'] = Mahasiswa::with('prodi')->latest()->get();

        return view('mahasiswa.index', $data);
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tgl_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'program_studi' => $request->prodi,
        ]);

        return redirect('/mahasiswa');
    }

    public function edit($index)
    {
        $mahasiswa = session()->get('mahasiswa', []);

        // kalau index tidak ada
        if (!isset($mahasiswa[$index])) {
            return redirect('/mahasiswa');
        }

        $data = $mahasiswa[$index];

        return view('mahasiswa.edit', compact('data', 'index'));
    }
    public function update(Request $request, $index)
    {
        $mahasiswa = session()->get('mahasiswa', []);

        if (isset($mahasiswa[$index])) {
            $mahasiswa[$index] = [
                'nama' => $request->nama,
                'nim' => $request->nim,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'tempat_lahir' => $request->tempat_lahir,
                'prodi' => $request->prodi,
            ];

            session(['mahasiswa' => $mahasiswa]);
        }

        return redirect('/mahasiswa');
    }
    public function delete($index)
    {
        $mahasiswa = session()->get('mahasiswa', []);

        if (isset($mahasiswa[$index])) {
            unset($mahasiswa[$index]);
            session(['mahasiswa' => array_values($mahasiswa)]);
        }

        return redirect('/mahasiswa');
    }
}
