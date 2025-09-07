<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VarietasKedelai;
use App\Models\VarietasKacangTanah;
use App\Models\VarietasKacangHijau;
use App\Models\OrgPenTan;
use App\Models\TabKecamatan;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function globalSearch(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        $results = [];

        // Search Varietas
        $varietasKedelai = VarietasKedelai::where('nama_varietas', 'like', "%{$query}%")
            ->select('id', 'nama_varietas', 'tahun', 'potensi_hasil')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->type = 'varietas';
                $item->subtype = 'kedelai';
                return $item;
            });

        $varietasKacangTanah = VarietasKacangTanah::where('nama_varietas', 'like', "%{$query}%")
            ->select('id', 'nama_varietas', 'tahun', 'potensi_hasil')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->type = 'varietas';
                $item->subtype = 'kacang-tanah';
                return $item;
            });

        $varietasKacangHijau = VarietasKacangHijau::where('nama_varietas', 'like', "%{$query}%")
            ->select('id', 'nama_varietas', 'tahun', 'potensi_hasil')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->type = 'varietas';
                $item->subtype = 'kacang-hijau';
                return $item;
            });

        // Search OPT
        $opts = OrgPenTan::where('nama_opt', 'like', "%{$query}%")
            ->select('id', 'nama_opt', 'jenis', 'gambar')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->type = 'opt';
                return $item;
            });

        // Search Kecamatan
        $kecamatan = TabKecamatan::with(['kabupaten:id,nama_kabupaten', 'kabupaten.provinsi:id,nama_provinsi'])
            ->where('nama_kecamatan', 'like', "%{$query}%")
            ->select('id', 'nama_kecamatan', 'tab_kabupaten_id')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->type = 'kecamatan';
                return $item;
            });

        $results = collect()
            ->concat($varietasKedelai)
            ->concat($varietasKacangTanah)
            ->concat($varietasKacangHijau)
            ->concat($opts)
            ->concat($kecamatan);

        return response()->json([
            'success' => true,
            'data' => $results
        ]);
    }
}