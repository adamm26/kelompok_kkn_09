<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnggotaController extends Controller
{
    public function index()
    {
        return view('anggota.index', ['daftar' => Anggota::all()]);
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|max:100',
            'jurusan' => 'required|max:100',
            'jabatan' => 'required|max:50',
            'foto' => 'nullable|image|max:2048',
            'bio' => 'nullable|max:500',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto', 'public');
        }

        Anggota::create($data);

        return redirect('/anggota');
    }

            public function edit(Anggota $anggota)
        {
            return view('anggota.edit', compact('anggota'));
        }

        public function update(Request $request, Anggota $anggota)
        {
            $data = $request->validate([
                'nama' => 'required|max:100',
                'jurusan' => 'required|max:100',
                'jabatan' => 'required|max:50',
                'foto' => 'nullable|image|max:2048',
                'bio' => 'nullable|max:500',
            ]);

            if ($request->hasFile('foto')) {
                if ($anggota->foto) {
                    Storage::disk('public')->delete($anggota->foto);
                }
                $data['foto'] = $request->file('foto')->store('foto', 'public');
            }

            $anggota->update($data);

            return redirect('/anggota');
        }

        public function destroy(Anggota $anggota)
        {
            if ($anggota->foto) {
                Storage::disk('public')->delete($anggota->foto);
            }
            $anggota->delete();

            return redirect('/anggota');
        }
}