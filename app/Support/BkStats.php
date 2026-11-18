<?php

namespace App\Support;

use App\Models\CounselingJournal;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

/**
 * Angka ringkasan untuk dashboard admin dan guru BK.
 */
class BkStats
{
    public static function dashboard(): array
    {
        return [
            'totalSiswa' => Student::where('status', 'aktif')->count(),
            'bukuBelumLengkap' => Student::where('status', 'aktif')
                ->where(fn ($q) => $q->doesntHave('profile')
                    ->orWhereHas('profile', fn ($p) => $p->whereNull('tanggal_lahir')->orWhereNull('alamat')))
                ->count(),
            'jurnalBulanIni' => CounselingJournal::whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', now()->month)->count(),
            // Satu kasus = satu siswa; statusnya mengikuti pertemuan terakhir.
            'kasusProses' => CounselingJournal::whereIn('id', self::latestIdPerStudent())
                ->where('status', 'proses')->count(),
            'perBidang' => CounselingJournal::selectRaw('bidang, count(*) as total')
                ->groupBy('bidang')->pluck('total', 'bidang'),
            'perluPerhatian' => \App\Models\Perkembangan::perluPerhatian()->count(),
            'terbaru' => self::terbaruPerSiswa(6),
        ];
    }

    /** Subquery: id jurnal (pertemuan) terakhir untuk tiap siswa. */
    public static function latestIdPerStudent()
    {
        return CounselingJournal::query()->selectRaw('max(id)')->groupBy('student_id');
    }

    /**
     * Jurnal terbaru, satu baris per siswa: jumlah pertemuan dan pertemuan terakhirnya.
     */
    public static function terbaruPerSiswa(int $limit)
    {
        $grup = CounselingJournal::query()
            ->select('student_id', DB::raw('max(tanggal) as terakhir'), DB::raw('max(id) as last_id'), DB::raw('count(*) as total'))
            ->groupBy('student_id')
            ->orderByDesc('terakhir')->orderByDesc('last_id')
            ->limit($limit)->get();

        $terakhir = CounselingJournal::with('student')
            ->whereIn('id', $grup->pluck('last_id'))->get()->keyBy('student_id');

        return $grup->map(fn ($g) => (object) [
            'journal' => $terakhir[$g->student_id],
            'student' => $terakhir[$g->student_id]->student,
            'total' => (int) $g->total,
        ]);
    }
}
