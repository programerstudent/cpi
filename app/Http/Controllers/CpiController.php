<?php
namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class CPIController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::with('subkriterias')->get();
        $alternatifs = Alternatif::with('penilaians')->get();

        // Hitung skor CPI
        $hasil = [];
        foreach ($alternatifs as $alt) {
            $total = 0;
            foreach ($alt->penilaians as $pen) {
                $bobot = $pen->subkriteria->kriteria->bobot;
                $nilai_sub = $pen->subkriteria->nilai;
                $total += $pen->nilai * $bobot * $nilai_sub;
            }
            $hasil[] = [
                'alternatif' => $alt->nama,
                'skor' => $total
            ];
        }

        // Urutkan dari terbesar ke terkecil
        usort($hasil, fn($a, $b) => $b['skor'] <=> $a['skor']);

        return view('cpi.index', compact('hasil'));
    }
}
