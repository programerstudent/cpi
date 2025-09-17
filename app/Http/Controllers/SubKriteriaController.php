<?php

namespace App\Http\Controllers;

use App\Models\SubKriteria;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class SubKriteriaController extends Controller
{
    public function create()
    {
        $subkriteria = subkriteria::all();
        return view('subkriteria.create', compact('subkriteria'));
    }
     public function index($kriteriaId)
    {
        $subkriterias = Subkriteria::where("kriteria_id", $kriteriaId)->orderBy('id', 'desc')->paginate();
        $kriteria = Kriteria::findOrFail($kriteriaId);
        return view('subkriteria.index' , compact('subkriterias', 'kriteria'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'bobot' => 'required|numeric',
        ]);

        SubKriteria::create([
            'kriteria_id' => $request->kriteria_id,
            'nama' => $request->nama,
            'bobot' => $request->bobot,
        ]);

        return redirect()->route('subkriteria.index', $request->kriteria_id)
                         ->with('success', 'Sub Kriteria berhasil ditambahkan');
    }

     public function edit($KriteriaId)
    {
        $subkriteria = Subkriteria::findOrFail($KriteriaId);
        $kriterias = Kriteria::all();
        return view('subkriteria.edit', compact('subkriteria', 'kriterias'));

    }

    public function destroy($id)
    {
        $sub = SubKriteria::findOrFail($id);
        $kriteria = $sub->kriteria;
        $sub->delete();

        return redirect()->route('subkriteria.index', $kriteria)
                         ->with('success', 'Sub Kriteria berhasil dihapus');
    }
}
