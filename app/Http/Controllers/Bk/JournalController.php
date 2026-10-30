<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\CounselingJournal;
use App\Models\Student;
use App\Support\BkStats;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Jurnal Konseling. Semua guru BK dan admin dapat membaca; mengubah/menghapus
 * hanya oleh penulisnya (atau admin).
 */
class JournalController extends Controller
{
    /**
     * Tanpa student_id: satu baris per siswa (jumlah pertemuan + pertemuan terakhir).
     * Dengan student_id: riwayat seluruh pertemuan siswa tersebut.
     */
    public function index(Request $request)
    {
        $student = $request->filled('student_id') ? Student::find($request->query('student_id')) : null;

        if ($student) {
            $journals = $this->filtered($request)
                ->where('student_id', $student->id)
                ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
                ->with(['student', 'guru'])
                ->orderBy('tanggal')->orderBy('id')
                ->paginate(15)->withQueryString();

            return view('bk.journals.index', [
                'student' => $student,
                'journals' => $journals,
                'groups' => null,
                'nextPertemuan' => $this->nextPertemuan($student->id),
            ]);
        }

        $base = $this->filtered($request)
            // Status mengacu pada pertemuan terakhir siswa, sama seperti kartu di dashboard.
            ->when($request->query('status'), fn ($q, $v) => $q->whereIn(
                'student_id',
                CounselingJournal::select('student_id')
                    ->whereIn('id', BkStats::latestIdPerStudent())->where('status', $v)
            ));

        $groups = $base
            ->select('student_id', DB::raw('max(tanggal) as terakhir'), DB::raw('max(id) as last_id'), DB::raw('count(*) as total'))
            ->groupBy('student_id')
            ->orderByDesc('terakhir')->orderByDesc('last_id')
            ->paginate(15)->withQueryString();

        $lastJournals = CounselingJournal::with('guru')
            ->whereIn('id', $groups->pluck('last_id'))->get()->keyBy('student_id');
        $students = Student::whereIn('id', $groups->pluck('student_id'))->get()->keyBy('id');

        return view('bk.journals.index', [
            'student' => null,
            'journals' => null,
            'groups' => $groups,
            'lastJournals' => $lastJournals,
            'students' => $students,
        ]);
    }

    public function create(Request $request)
    {
        $studentId = $request->query('student_id');
        $last = $studentId
            ? CounselingJournal::where('student_id', $studentId)->latest('id')->first()
            : null;

        return view('bk.journals.create', [
            // Pertemuan lanjutan: bidang, layanan, dan teknik terisi dari pertemuan sebelumnya.
            'journal' => new CounselingJournal([
                'student_id' => $studentId,
                'tanggal' => now()->toDateString(),
                'pertemuan_ke' => $studentId ? $this->nextPertemuan($studentId) : 1,
                'bidang' => $last?->bidang,
                'jenis_layanan' => $last?->jenis_layanan,
                'pendekatan_teknik' => $last?->pendekatan_teknik,
                'status' => 'proses',
            ]),
            'students' => $this->students(),
            'lastJournal' => $last,
            'nextMap' => CounselingJournal::selectRaw('student_id, max(pertemuan_ke) + 1 as next')
                ->groupBy('student_id')->pluck('next', 'student_id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['guru_id'] = $request->user()->id;

        $journal = CounselingJournal::create($data);

        return redirect()->route('bk.journals.show', $journal)->with('success', 'Jurnal konseling disimpan.');
    }

    public function show(CounselingJournal $journal)
    {
        $journal->load(['student', 'guru']);

        return view('bk.journals.show', [
            'journal' => $journal,
            'riwayat' => CounselingJournal::where('student_id', $journal->student_id)
                ->orderBy('tanggal')->orderBy('id')->get(),
            'nextPertemuan' => $this->nextPertemuan($journal->student_id),
            'canEdit' => $this->canModify(request(), $journal),
        ]);
    }

    public function edit(Request $request, CounselingJournal $journal)
    {
        abort_unless($this->canModify($request, $journal), 403, 'Jurnal hanya dapat diubah oleh penulisnya.');

        return view('bk.journals.edit', [
            'journal' => $journal,
            'students' => $this->students(),
        ]);
    }

    public function update(Request $request, CounselingJournal $journal)
    {
        abort_unless($this->canModify($request, $journal), 403, 'Jurnal hanya dapat diubah oleh penulisnya.');

        $journal->update($this->validated($request));

        return redirect()->route('bk.journals.show', $journal)->with('success', 'Jurnal konseling diperbarui.');
    }

    public function destroy(Request $request, CounselingJournal $journal)
    {
        abort_unless($this->canModify($request, $journal), 403, 'Jurnal hanya dapat dihapus oleh penulisnya.');

        $studentId = $journal->student_id;
        $journal->delete();

        return redirect()->route('bk.journals.index', ['student_id' => $studentId])
            ->with('success', 'Jurnal dihapus.');
    }

    /** Filter umum (bidang, layanan, rentang tanggal); status ditangani terpisah. */
    private function filtered(Request $request)
    {
        return CounselingJournal::query()
            ->when($request->query('bidang'), fn ($q, $v) => $q->where('bidang', $v))
            ->when($request->query('jenis_layanan'), fn ($q, $v) => $q->where('jenis_layanan', $v))
            ->when($request->query('dari'), fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->query('sampai'), fn ($q, $v) => $q->whereDate('tanggal', '<=', $v));
    }

    private function nextPertemuan(int|string $studentId): int
    {
        return ((int) CounselingJournal::where('student_id', $studentId)->max('pertemuan_ke')) + 1;
    }

    private function canModify(Request $request, CounselingJournal $journal): bool
    {
        $user = $request->user();

        return $user->hasRole('admin') || $journal->guru_id === $user->id;
    }

    private function students()
    {
        return Student::where('status', 'aktif')->orderBy('kelas')->orderBy('nama')->get(['id', 'nama', 'kelas', 'user_id']);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'bidang' => ['required', Rule::in(array_keys(config('bk.bidang')))],
            'jenis_layanan' => ['required', Rule::in(array_keys(config('bk.layanan')))],
            'pertemuan_ke' => ['required', 'integer', 'min:1', 'max:99'],
            'durasi_menit' => ['nullable', 'integer', 'min:1', 'max:600'],
            'keluhan' => ['required', 'string', 'max:5000'],
            'pendekatan_teknik' => ['nullable', 'string', 'max:255'],
            'hasil' => ['nullable', 'string', 'max:5000'],
            'tindak_lanjut' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(array_keys(config('bk.status_jurnal')))],
            'bagikan_ke_ortu' => ['sometimes', 'boolean'],
            'ringkasan_ortu' => ['nullable', 'string', 'max:2000', 'required_if:bagikan_ke_ortu,1'],
        ], [
            'ringkasan_ortu.required_if' => 'Isi ringkasan untuk orang tua bila jurnal dibagikan.',
        ]);

        $data['bagikan_ke_ortu'] = $request->boolean('bagikan_ke_ortu');

        return $data;
    }
}
