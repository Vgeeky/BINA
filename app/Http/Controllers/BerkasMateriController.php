<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\MateriBerkas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Unduh lampiran materi (privat) dan hapus lampiran oleh guru BK. */
class BerkasMateriController extends Controller
{
    public function unduh(Request $request, MateriBerkas $berkas)
    {
        $user = $request->user();

        $boleh = $user->hasRole('admin', 'guru')
            || ($user->hasRole('siswa') && $user->student
                && Materi::untukSiswa($user->student)->whereKey($berkas->materi_id)->exists());

        abort_unless($boleh, 403, 'Akses ditolak.');
        abort_unless(Storage::disk('local')->exists($berkas->path), 404, 'Berkas tidak ditemukan.');

        $nama = preg_replace('/[^\p{L}\p{N}\s._()\-]/u', '', $berkas->nama_asli) ?: 'materi.' . $berkas->ekstensi;
        $path = Storage::disk('local')->path($berkas->path);

        // PDF dibuka di tab browser; Word/Excel/PowerPoint diunduh
        return $berkas->ekstensi === 'pdf'
            ? response()->file($path, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline; filename="' . $nama . '"'])
            : response()->download($path, $nama);
    }

    public function hapus(MateriBerkas $berkas)
    {
        abort_unless(auth()->user()->hasRole('admin', 'guru'), 403, 'Akses ditolak.');

        $materiId = $berkas->materi_id;
        Storage::disk('local')->delete($berkas->path);
        $berkas->delete();

        return redirect()->route('bk.materi.show', $materiId)->with('success', 'Berkas dihapus.');
    }
}
