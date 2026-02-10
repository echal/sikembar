<?php

namespace App\Http\Controllers;

use App\Models\ArsipUsulMusnah;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class ArsipUsulMusnahController extends Controller
{
    public function index()
    {
        $arsip = ArsipUsulMusnah::with('unitKerja')->orderBy('id')->get();

        return view('arsip_usul_musnah.index', compact('arsip'));
    }

    public function create()
    {
        $unitKerja = UnitKerja::where('aktif', true)->orderBy('nama')->get();

        return view('arsip_usul_musnah.create', compact('unitKerja'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_kerja_id'                   => 'required|exists:unit_kerja,id',
            'nomor_arsip'                     => 'required|string|max:100',
            'kode_klasifikasi'                => 'required|string|max:50',
            'uraian_informasi_arsip'          => 'required|string',
            'kurun_waktu'                     => 'nullable|string|max:100',
            'tingkat_perkembangan'            => 'required|in:Asli,Copy',
            'jumlah'                          => 'required|integer|min:1',
            'kondisi_berkas'                  => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'nomor_definitif_boks'            => 'nullable|string|max:100',
            'lokasi_simpan'                   => 'nullable|string|max:255',
            'jangka_simpan'                   => 'nullable|string|max:255',
            'dasar_pertimbangan_pemusnahan'   => 'nullable|string',
            'kategori_arsip'                  => 'nullable|string|max:255',
            'status_usulan'                   => 'required|in:Draft,Diusulkan,Disetujui',
        ]);

        ArsipUsulMusnah::create($validated);

        return redirect()
            ->route('arsip-usul-musnah.index')
            ->with('success', 'Data arsip usul musnah berhasil disimpan.');
    }
}
