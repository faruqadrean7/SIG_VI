<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VarietasKedelai;
use App\Models\VarietasKacangTanah;
use App\Models\VarietasKacangHijau;
use Illuminate\Http\Request;

class VarietasController extends Controller
{
    public function getVarietasKedelai(Request $request)
    {
        $query = VarietasKedelai::with(['organisme:id,nama_opt', 'komoditas'])
            ->select('*');

        // Filters
        if ($request->tahun_from) {
            $query->where('tahun', '>=', $request->tahun_from);
        }
        if ($request->tahun_to) {
            $query->where('tahun', '<=', $request->tahun_to);
        }
        if ($request->potensi_hasil_min) {
            $query->where('potensi_hasil', '>=', $request->potensi_hasil_min);
        }
        if ($request->potensi_hasil_max) {
            $query->where('potensi_hasil', '<=', $request->potensi_hasil_max);
        }
        if ($request->search) {
            $query->where('nama_varietas', 'like', '%' . $request->search . '%');
        }

        $varietas = $query->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $varietas
        ]);
    }

    public function getVarietasKacangTanah(Request $request)
    {
        $query = VarietasKacangTanah::with(['organisme:id,nama_opt', 'komoditas'])
            ->select('*');

        // Apply same filters as above
        if ($request->tahun_from) {
            $query->where('tahun', '>=', $request->tahun_from);
        }
        if ($request->tahun_to) {
            $query->where('tahun', '<=', $request->tahun_to);
        }
        if ($request->search) {
            $query->where('nama_varietas', 'like', '%' . $request->search . '%');
        }

        $varietas = $query->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $varietas
        ]);
    }

    public function getVarietasKacangHijau(Request $request)
    {
        $query = VarietasKacangHijau::with(['organisme:id,nama_opt', 'komoditas'])
            ->select('*');

        // Apply filters
        if ($request->search) {
            $query->where('nama_varietas', 'like', '%' . $request->search . '%');
        }

        $varietas = $query->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $varietas
        ]);
    }

    public function getVarietasDetail($type, $id)
    {
        $model = match($type) {
            'kedelai' => VarietasKedelai::class,
            'kacang-tanah' => VarietasKacangTanah::class,
            'kacang-hijau' => VarietasKacangHijau::class,
            default => abort(404)
        };

        $varietas = $model::with([
            'organisme',
            'komoditas',
            'komoditas.kecamatan.kabupaten.provinsi'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $varietas
        ]);
    }

    public function getAllVarietas()
    {
        $kedelai = VarietasKedelai::with('organisme:id,nama_opt')
            ->select('id', 'nama_varietas', 'tahun', 'potensi_hasil', 'rata_hasil', 'gambar', 'org_pen_tan_id')
            ->get()
            ->map(function($item) {
                $item->type = 'kedelai';
                return $item;
            });

        $kacangTanah = VarietasKacangTanah::with('organisme:id,nama_opt')
            ->select('id', 'nama_varietas', 'tahun', 'potensi_hasil', 'rata_hasil', 'gambar', 'org_pen_tan_id')
            ->get()
            ->map(function($item) {
                $item->type = 'kacang-tanah';
                return $item;
            });

        $kacangHijau = VarietasKacangHijau::with('organisme:id,nama_opt')
            ->select('id', 'nama_varietas', 'tahun', 'potensi_hasil', 'rata_hasil', 'gambar', 'org_pen_tan_id')
            ->get()
            ->map(function($item) {
                $item->type = 'kacang-hijau';
                return $item;
            });

        $allVarietas = $kedelai->concat($kacangTanah)->concat($kacangHijau);

        return response()->json([
            'success' => true,
            'data' => $allVarietas
        ]);
    }
}
