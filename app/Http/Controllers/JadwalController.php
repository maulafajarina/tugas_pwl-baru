<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Dosen;
use App\Models\Matakuliah;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::all();

        return view('jadwal.index', compact('jadwal'));
    }

   public function create()
{
    $dosen = Dosen::all();
    $matakuliah = Matakuliah::all();

    return view('jadwal.create', compact('dosen','matakuliah'));
}

  public function store(Request $request)
    {
        $request->validate([
            'kode_matakuliah' => 'required',
            'nidn' => 'required',
            'kelas' => 'required',
            'hari' => 'required',
            'jam' => 'required'
        ]);

        $matkul = Matakuliah::where(
            'kode_matakuliah',
            $request->kode_matakuliah
        )->first();

        if(!$matkul){
            return back()->withErrors([
                'kode_matakuliah' => 'Kode mata kuliah tidak ditemukan!'
            ]);
        }

        $dosen = Dosen::where(
            'nidn',
            $request->nidn
        )->first();

        if(!$dosen){
            return back()->withErrors([
                'nidn' => 'NIDN dosen tidak ditemukan!'
            ]);
        }

        Jadwal::create([
            'kode_matakuliah' => $request->kode_matakuliah,
            'nidn' => $request->nidn,
            'kelas' => $request->kelas,
            'hari' => $request->hari,
            'jam' => $request->jam
        ]);

        return redirect()->route('jadwal.index');
    }
    
    public function show($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        return view('jadwal.show', compact('jadwal'));
    }

    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        return view('jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $jadwal->update([
            'kode_matakuliah' => $request->kode_matakuliah,
            'nidn' => $request->nidn,
            'kelas' => $request->kelas,
            'hari' => $request->hari,
            'jam' => $request->jam
        ]);

        return redirect()->route('jadwal.index');
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $jadwal->delete();

        return redirect()->route('jadwal.index');
    }
}