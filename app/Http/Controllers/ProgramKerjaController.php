<?php

namespace App\Http\Controllers;

use App\Models\ProgramKerja;
use Illuminate\Http\Request;

class ProgramKerjaController extends Controller
{
    public function index()
    {
        return view('program.index', ['daftar' => ProgramKerja::all()]);
    }

    public function create()
    {
        return view('program.create');
    }

    public function store(Request $request)
    {
        ProgramKerja::create($request->validate([
            'nama' => 'required|max:100',
            'deskripsi' => 'required',
            'tanggal' => 'nullable|date',
        ]));

        return redirect('/program');
    }
    
        public function edit(ProgramKerja $programKerja)
    {
        return view('program.edit', compact('programKerja'));
    }

    public function update(Request $request, ProgramKerja $programKerja)
    {
        $programKerja->update($request->validate([
            'nama' => 'required|max:100',
            'deskripsi' => 'required',
            'tanggal' => 'nullable|date',
        ]));

        return redirect('/program');
    }

    public function destroy(ProgramKerja $programKerja)
    {
        $programKerja->delete();

        return redirect('/program');
    }
}