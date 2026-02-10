<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class UnitKerjaController extends Controller
{
    public function index()
    {
        $units = UnitKerja::withCount('users')->orderBy('nama')->get();

        return view('admin.unit_kerja.index', compact('units'));
    }

    public function create()
    {
        return view('admin.unit_kerja.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'kode'   => 'required|string|max:20|unique:unit_kerja,kode',
            'alamat' => 'nullable|string|max:255',
        ]);

        UnitKerja::create($validated);

        return redirect()
            ->route('admin.unit-kerja.index')
            ->with('success', 'Unit kerja berhasil ditambahkan.');
    }

    public function edit(UnitKerja $unit_kerja)
    {
        return view('admin.unit_kerja.edit', compact('unit_kerja'));
    }

    public function update(Request $request, UnitKerja $unit_kerja)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'kode'   => 'required|string|max:20|unique:unit_kerja,kode,' . $unit_kerja->id,
            'alamat' => 'nullable|string|max:255',
            'aktif'  => 'required|boolean',
        ]);

        $unit_kerja->update($validated);

        return redirect()
            ->route('admin.unit-kerja.index')
            ->with('success', 'Unit kerja berhasil diperbarui.');
    }

    public function destroy(UnitKerja $unit_kerja)
    {
        if ($unit_kerja->users_count > 0 || $unit_kerja->users()->count() > 0) {
            return redirect()
                ->route('admin.unit-kerja.index')
                ->with('error', 'Unit kerja tidak dapat dihapus karena masih memiliki user terkait.');
        }

        $unit_kerja->delete();

        return redirect()
            ->route('admin.unit-kerja.index')
            ->with('success', 'Unit kerja berhasil dihapus.');
    }
}
