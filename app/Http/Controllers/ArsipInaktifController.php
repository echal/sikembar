<?php

namespace App\Http\Controllers;

use App\Models\ArsipInaktif;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class ArsipInaktifController extends Controller
{
    public function index()
    {
        $arsip = ArsipInaktif::with('unitKerja')->orderBy('id')->get();

        return view('arsip_inaktif.index', compact('arsip'));
    }

    public function create()
    {
        $unitKerja = UnitKerja::where('aktif', true)->orderBy('nama')->get();

        return view('arsip_inaktif.create', compact('unitKerja'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_kerja_id'              => 'required|exists:unit_kerja,id',
            'nomor_arsip'                => 'required|string|max:100',
            'kode_klasifikasi'           => 'required|string|max:50',
            'uraian_informasi_arsip'     => 'required|string',
            'kurun_waktu'                => 'nullable|string|max:100',
            'tingkat_perkembangan'       => 'required|in:Asli,Copy',
            'jumlah'                     => 'required|integer|min:1',
            'kondisi_berkas'             => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'nomor_definitif_boks'       => 'nullable|string|max:100',
            'lokasi_simpan'              => 'nullable|string|max:255',
            'jangka_simpan_nasib_akhir'  => 'nullable|string|max:255',
            'kategori_arsip'             => 'nullable|string|max:255',
            'dokumen_digital'            => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        // Handle file upload
        if ($request->hasFile('dokumen_digital')) {
            $file = $request->file('dokumen_digital');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/arsip_inaktif'), $filename);
            $validated['dokumen_digital'] = $filename;
        }

        ArsipInaktif::create($validated);

        return redirect()
            ->route('arsip-inaktif.index')
            ->with('success', 'Data digitalisasi arsip inaktif berhasil disimpan.');
    }
}
