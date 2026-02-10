<?php

namespace App\Http\Controllers;

use App\Models\ArsipVital;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class ArsipVitalController extends Controller
{
    public function index(Request $request)
    {
        $query = ArsipVital::with('unitKerja');

        // Filter: keyword
        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('uraian', 'like', "%{$keyword}%")
                  ->orWhere('jenis_series_arsip', 'like', "%{$keyword}%")
                  ->orWhere('jenis_arsip', 'like', "%{$keyword}%")
                  ->orWhere('nomor_arsip', 'like', "%{$keyword}%")
                  ->orWhere('keterangan', 'like', "%{$keyword}%");
            });
        }

        // Filter: unit_kerja_id
        if ($request->filled('unit_kerja_id')) {
            $query->where('unit_kerja_id', $request->input('unit_kerja_id'));
        }

        // Filter: tahun (single atau range "2020-2024")
        if ($request->filled('tahun')) {
            $tahunInput = $request->input('tahun');
            if (str_contains($tahunInput, '-')) {
                $parts = explode('-', $tahunInput);
                if (count($parts) === 2 && is_numeric(trim($parts[0])) && is_numeric(trim($parts[1]))) {
                    $query->whereBetween('tahun', [(int) trim($parts[0]), (int) trim($parts[1])]);
                }
            } else {
                $query->where('tahun', (int) $tahunInput);
            }
        }

        $arsip = $query->orderBy('id')->get();

        // Data untuk dropdown filter
        $unitKerjaList = UnitKerja::where('aktif', true)->orderBy('nama')->get();

        $tahunList = ArsipVital::whereNotNull('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        return view('arsip_vital.index', compact('arsip', 'unitKerjaList', 'tahunList'));
    }

    public function create()
    {
        $unitKerja = UnitKerja::where('aktif', true)->orderBy('nama')->get();

        return view('arsip_vital.create', compact('unitKerja'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_instansi'       => 'required|string|max:255',
            'unit_kerja_id'       => 'required|exists:unit_kerja,id',
            'nomor_arsip'         => 'nullable|string|max:100',
            'jenis_arsip'         => 'nullable|string|max:255',
            'uraian'              => 'nullable|string',
            'tahun'               => 'nullable|integer|min:1900|max:2099',
            'jenis_series_arsip'  => 'required|string',
            'media_simpan_rekam'  => 'nullable|string|max:255',
            'media_simpan'        => 'nullable|string|max:255',
            'volume'              => 'required|integer|min:1',
            'kurun_waktu'         => 'nullable|string|max:100',
            'jangka_simpan'       => 'nullable|string|max:255',
            'status_hukum'        => 'required|in:Asli,Salinan',
            'lokasi_simpan'       => 'nullable|string|max:255',
            'metode_pelindung'    => 'nullable|string|max:255',
            'keterangan'          => 'nullable|string',
            'dokumen_url'         => 'nullable|string',
            'link_dokumen'        => 'nullable|string',
        ]);

        ArsipVital::create($validated);

        return redirect()
            ->route('arsip-vital.index')
            ->with('success', 'Data arsip vital berhasil disimpan.');
    }
}
