<?php

namespace App\Http\Controllers;

use App\Models\DaftarBerkas;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class ArsipAktifController extends Controller
{
    public function index($tahun)
    {
        $allowedYears = [2024, 2025, 2026];
        if (!in_array((int) $tahun, $allowedYears)) {
            abort(404);
        }

        $berkas = DaftarBerkas::with('unitKerja')
            ->where('tahun', $tahun)
            ->withCount('isiBerkas')
            ->orderBy('nomor_berkas')
            ->get();

        return view('arsip_aktif.index', compact('tahun', 'berkas'));
    }

    public function create($tahun)
    {
        $unitKerja = UnitKerja::where('aktif', true)->orderBy('nama')->get();

        return view('arsip_aktif.create', compact('tahun', 'unitKerja'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun'             => 'required|integer|in:2024,2025,2026',
            'unit_kerja_id'     => 'required|exists:unit_kerja,id',
            'kode_klasifikasi'  => 'required|string|max:50',
            'nomor_berkas'      => 'required|string|max:50',
            'uraian_berkas'     => 'required|string',
            'kurun_waktu'       => 'nullable|string|max:100',
            'jumlah_berkas'     => 'required|integer|min:1',
            'keterangan'        => 'nullable|string',
        ]);

        $berkas = DaftarBerkas::create($validated);

        return redirect()
            ->route('arsip-aktif.detail', $berkas->id)
            ->with('success', 'Daftar Berkas berhasil disimpan. Silakan tambahkan isi berkas.');
    }

    public function show($id)
    {
        $berkas = DaftarBerkas::with(['unitKerja', 'isiBerkas' => function ($q) {
            $q->orderBy('nomor_item');
        }])->findOrFail($id);

        return view('arsip_aktif.detail', compact('berkas'));
    }

    public function storeIsi(Request $request, $id)
    {
        $berkas = DaftarBerkas::findOrFail($id);

        $validated = $request->validate([
            'kode_klasifikasi'      => 'required|string|max:50',
            'uraian_informasi_arsip' => 'required|string',
            'tanggal'               => 'nullable|date',
            'jumlah'                => 'required|integer|min:1',
            'klasifikasi_keamanan'  => 'required|in:Terbuka,Terbatas,Rahasia',
        ]);

        $lastItem = $berkas->isiBerkas()->max('nomor_item') ?? 0;
        $validated['nomor_item'] = $lastItem + 1;

        $berkas->isiBerkas()->create($validated);

        return redirect()
            ->route('arsip-aktif.detail', $berkas->id)
            ->with('success', 'Item isi berkas berhasil ditambahkan.');
    }
}
