<?php

// app/Http/Controllers/Api/RegionController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TabProvinsi;
use App\Models\TabKabupaten;
use App\Models\TabKecamatan;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function getProvinsi()
    {
        $provinsi = TabProvinsi::with(['kabupaten' => function($query) {
            $query->select('id', 'tab_provinsi_id', 'nama_kabupaten');
        }])
        ->select('id', 'nama_provinsi', 'latitude', 'longitude')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $provinsi
        ]);
    }

    public function getKabupatenByProvinsi($provinsiId)
    {
        $kabupaten = TabKabupaten::where('tab_provinsi_id', $provinsiId)
            ->with(['kecamatan' => function($query) {
                $query->select('id', 'tab_kabupaten_id', 'nama_kecamatan');
            }])
            ->select('id', 'nama_kabupaten', 'latitude', 'longitude', 'tab_provinsi_id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $kabupaten
        ]);
    }

    public function getKecamatanByKabupaten($kabupatenId)
    {
        $kecamatan = TabKecamatan::where('tab_kabupaten_id', $kabupatenId)
            ->with([
                'komoditasKedelai:id,provitas',
                'komoditasKacangTanah:id,provitas', 
                'komoditasKacangHijau:id,provitas',
                'kabupaten:id,nama_kabupaten,tab_provinsi_id',
                'kabupaten.provinsi:id,nama_provinsi'
            ])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $kecamatan
        ]);
    }

    public function getKecamatanDetail($id)
    {
        $kecamatan = TabKecamatan::with([
            'kabupaten.provinsi',
            'komoditasKedelai.varietas',
            'komoditasKacangTanah.varietas',
            'komoditasKacangHijau.varietas',
        ])->findOrFail($id);

        // Transform bulan arrays to names
        $bulanHujan = $kecamatan->bulan_hujan_nama;
        $bulanKering = $kecamatan->bulan_kering_nama;
        $waktuTanamKedelai = $kecamatan->waktu_tanam_kedelai_nama;
        $waktuTanamKacangTanah = $kecamatan->waktu_tanam_kacang_tanah_nama;
        $waktuTanamKacangHijau = $kecamatan->waktu_tanam_kacang_hijau_nama;

        return response()->json([
            'success' => true,
            'data' => [
                'kecamatan' => $kecamatan,
                'cuaca' => [
                    'bulan_hujan' => $bulanHujan,
                    'bulan_kering' => $bulanKering,
                ],
                'waktu_tanam' => [
                    'kedelai' => $waktuTanamKedelai,
                    'kacang_tanah' => $waktuTanamKacangTanah,
                    'kacang_hijau' => $waktuTanamKacangHijau,
                ]
            ]
        ]);
    }

    public function getAllKecamatanForMap()
    {
        $kecamatan = TabKecamatan::with([
            'kabupaten:id,nama_kabupaten,tab_provinsi_id',
            'kabupaten.provinsi:id,nama_provinsi',
            'komoditasKedelai:id,provitas',
            'komoditasKacangTanah:id,provitas',
            'komoditasKacangHijau:id,provitas'
        ])
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->select('id', 'nama_kecamatan', 'latitude', 'longitude', 'tab_kabupaten_id', 
                'kom_kedelai_id', 'kom_kacang_tanah_id', 'kom_kacang_hijau_id', 'ip_lahan')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $kecamatan
        ]);
    }
}