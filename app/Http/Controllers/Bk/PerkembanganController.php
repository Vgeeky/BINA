<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\Perkembangan;
use Illuminate\Http\Request;

/** Guru BK membaca catatan perkembangan siswa dan menandainya sudah ditinjau (boleh dengan balasan). */
class PerkembanganController extends Controller
{
    public function index(Request $request)
    {
        $semua = $request->query('tampil') === 'semua';

        $query = Perkembangan::with(['student', 'journal:id,tanggal,pertemuan_ke'])
            ->when(! $semua, fn ($q) => $q->perluPerhatian())
            ->latest('id');

        return view('bk.perkembangan.index', [
            'items' => $query->paginate(20)->withQueryString(),
            'semua' => $semua,
            'jumlahPerhatian' => Perkembangan::perluPerhatian()->count(),
        ]);
    }

    public function tinjau(Request $request, Perkembangan $perkembangan)
    {
        $data = $request->validate(['tanggapan' => ['nullable', 'string', 'max:1000']]);

        $perkembangan->update([
            'tanggapan' => $data['tanggapan'] ?? null,
            'ditinjau_at' => now(),
            'ditinjau_oleh' => $request->user()->id,
        ]);

        return back()->with('success', 'Catatan ditandai sudah ditinjau.');
    }
}
