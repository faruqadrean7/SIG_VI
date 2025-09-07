<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Models\OrgPenTan;
use App\Models\LaporanDeteksi;
use App\Models\Tanaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DeteksiController extends Controller
{
    public function getGejala()
    {
        $gejala = Gejala::with('organisme:id,nama_opt')
            ->select('id', 'deskripsi', 'bagian_tanaman')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $gejala
        ]);
    }

    public function deteksiBerdasarkanGejala(Request $request)
    {
        $request->validate([
            'gejala_ids' => 'required|array',
            'gejala_ids.*' => 'exists:gejala,id'
        ]);

        // Find OPT yang memiliki gejala-gejala tersebut
        $opts = OrgPenTan::whereHas('gejala', function($query) use ($request) {
            $query->whereIn('gejala.id', $request->gejala_ids);
        })
        ->with([
            'gejala' => function($query) use ($request) {
                $query->whereIn('gejala.id', $request->gejala_ids);
            },
            'pengendalian.insektisida'
        ])
        ->withCount(['gejala' => function($query) use ($request) {
            $query->whereIn('gejala.id', $request->gejala_ids);
        }])
        ->orderByDesc('gejala_count')
        ->get();

        // Calculate confidence level
        $totalGejala = count($request->gejala_ids);
        $results = $opts->map(function($opt) use ($totalGejala) {
            $matchingGejala = $opt->gejala_count;
            $confidence = ($matchingGejala / $totalGejala) * 100;
            
            $opt->confidence_level = round($confidence, 1);
            unset($opt->gejala_count);
            
            return $opt;
        });

        return response()->json([
            'success' => true,
            'data' => [
                'detected_opts' => $results,
                'total_symptoms_checked' => $totalGejala
            ]
        ]);
    }

    public function submitLaporan(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanaman_id' => 'required|exists:tanaman,id',
            'org_pen_tan_id' => 'nullable|exists:org_pen_tan,id',
            'varietas_id' => 'nullable|string',
            'foto' => 'required|image|max:5120', // 5MB max
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255'
        ]);

        // Store foto
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan-deteksi', 'public');
        }

        $laporan = LaporanDeteksi::create([
            'user_id' => $request->user_id,
            'tanaman_id' => $request->tanaman_id,
            'org_pen_tan_id' => $request->org_pen_tan_id,
            'varietas_id' => $request->varietas_id,
            'foto_path' => $fotoPath,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dikirim',
            'data' => $laporan
        ], 201);
    }

    public function getTanaman()
    {
        $tanaman = Tanaman::select('id', 'nama_tanaman')->get();

        return response()->json([
            'success' => true,
            'data' => $tanaman
        ]);
    }

    // AI Detection endpoint (placeholder)
    public function detectWithAI(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|max:5120'
        ]);

        // TODO: Implement AI detection logic here
        // For now, return mock response
        
        return response()->json([
            'success' => true,
            'data' => [
                'detected_opt' => [
                    'id' => 'sample-id',
                    'nama_opt' => 'Aphid',
                    'confidence' => 85.5,
                    'jenis' => 'Hama'
                ],
                'recommendations' => [
                    'pengendalian' => 'Gunakan insektisida berbahan aktif imidakloprid',
                    'varietas_tahan' => 'Pilih varietas yang tahan terhadap aphid'
                ]
            ]
        ]);
    }
}