<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ArsipInaktif;
use App\Models\ArsipUsulMusnah;
use App\Models\ArsipVital;
use App\Models\DaftarBerkas;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();
        $unitKerjaId = $user->unit_kerja_id;

        // ── Statistik Arsip ──
        $stats = $this->getStats($isSuperAdmin, $unitKerjaId);

        // ── Aktivitas Terbaru ──
        $aktivitas = $this->getAktivitas($isSuperAdmin, $user->unitKerja?->nama);

        return view('dashboard', compact('stats', 'aktivitas', 'user'));
    }

    private function getStats(bool $isSuperAdmin, ?int $unitKerjaId): array
    {
        $bulanIni = Carbon::now()->startOfMonth();

        // Arsip Aktif (daftar_berkas)
        $qAktif = DaftarBerkas::query();
        $qAktifBulan = DaftarBerkas::where('created_at', '>=', $bulanIni);
        if (!$isSuperAdmin && $unitKerjaId) {
            $qAktif->where('unit_kerja_id', $unitKerjaId);
            $qAktifBulan->where('unit_kerja_id', $unitKerjaId);
        }
        $totalAktif = $qAktif->count();
        $trenAktif = $qAktifBulan->count();

        // Arsip Inaktif
        $qInaktif = ArsipInaktif::query();
        $qInaktifBulan = ArsipInaktif::where('created_at', '>=', $bulanIni);
        if (!$isSuperAdmin && $unitKerjaId) {
            $qInaktif->where('unit_kerja_id', $unitKerjaId);
            $qInaktifBulan->where('unit_kerja_id', $unitKerjaId);
        }
        $totalInaktif = $qInaktif->count();
        $trenInaktif = $qInaktifBulan->count();

        // Arsip Vital
        $qVital = ArsipVital::query();
        $qVitalBulan = ArsipVital::where('created_at', '>=', $bulanIni);
        if (!$isSuperAdmin && $unitKerjaId) {
            $qVital->where('unit_kerja_id', $unitKerjaId);
            $qVitalBulan->where('unit_kerja_id', $unitKerjaId);
        }
        $totalVital = $qVital->count();
        $trenVital = $qVitalBulan->count();

        // Arsip Usul Musnah
        $qUsulMusnah = ArsipUsulMusnah::query();
        $qUsulMusnahBulan = ArsipUsulMusnah::where('created_at', '>=', $bulanIni);
        if (!$isSuperAdmin && $unitKerjaId) {
            $qUsulMusnah->where('unit_kerja_id', $unitKerjaId);
            $qUsulMusnahBulan->where('unit_kerja_id', $unitKerjaId);
        }
        $totalUsulMusnah = $qUsulMusnah->count();
        $trenUsulMusnah = $qUsulMusnahBulan->count();

        return [
            [
                'title' => 'Arsip Aktif',
                'count' => $totalAktif,
                'tren'  => $trenAktif,
                'icon'  => 'bi-archive-fill',
                'color' => '#1b7f3b',
                'bg'    => '#e8f5e9',
                'link'  => route('arsip-aktif', ['tahun' => date('Y')]),
            ],
            [
                'title' => 'Arsip Inaktif',
                'count' => $totalInaktif,
                'tren'  => $trenInaktif,
                'icon'  => 'bi-inbox-fill',
                'color' => '#e65100',
                'bg'    => '#fff3e0',
                'link'  => route('arsip-inaktif.index'),
            ],
            [
                'title' => 'Arsip Vital',
                'count' => $totalVital,
                'tren'  => $trenVital,
                'icon'  => 'bi-shield-lock-fill',
                'color' => '#c62828',
                'bg'    => '#ffebee',
                'link'  => route('arsip-vital.index'),
            ],
            [
                'title' => 'Usul Musnah',
                'count' => $totalUsulMusnah,
                'tren'  => $trenUsulMusnah,
                'icon'  => 'bi-fire',
                'color' => '#6a1b9a',
                'bg'    => '#f3e5f5',
                'link'  => route('arsip-usul-musnah.index'),
            ],
        ];
    }

    private function getAktivitas(bool $isSuperAdmin, ?string $unitKerjaNama)
    {
        $query = ActivityLog::latest()->limit(10);

        if (!$isSuperAdmin && $unitKerjaNama) {
            $query->where('unit_kerja', $unitKerjaNama);
        }

        return $query->get();
    }
}
