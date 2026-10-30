<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Daftar siswa + Buku Himpunan Data Pribadi Siswa (tampilan & cetak).
 */
class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::query()
            ->search($request->query('q'))
            ->when($request->query('kelas'), fn ($q, $kelas) => $q->where('kelas', $kelas))
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->orderBy('kelas')
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('bk.students.index', [
            'students' => $students,
            'kelasList' => Student::query()->whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas'),
        ]);
    }

    public function create()
    {
        return view('bk.students.create', [
            'student' => new Student(['status' => 'aktif']),
            'siswaUsers' => $this->siswaUsers(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $student = DB::transaction(function () use ($data) {
            $student = Student::create($data);
            $student->profile()->create([]); // buku kosong siap diisi

            return $student;
        });

        return redirect()->route('bk.students.show', $student)
            ->with('success', 'Siswa ditambahkan. Lengkapi Buku Himpunan Data di bawah ini.');
    }

    public function show(Student $student)
    {
        $student->load(['profile', 'guardians.user', 'user', 'bookEntries']);

        return view('bk.students.show', [
            'student' => $student,
            'profile' => $student->profile ?? $student->profile()->make(),
            'journals' => $student->journals()->with('guru')->latest('tanggal')->latest('id')->limit(10)->get(),
        ]);
    }

    public function edit(Student $student)
    {
        return view('bk.students.edit', [
            'student' => $student,
            'siswaUsers' => $this->siswaUsers(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()->route('bk.students.show', $student)->with('success', 'Data siswa diperbarui.');
    }

    /** Hanya admin: menghapus siswa ikut menghapus profil, keluarga, dan seluruh jurnal konselingnya. */
    public function destroy(Request $request, Student $student)
    {
        abort_unless($request->user()->hasRole('admin'), 403, 'Hanya admin yang boleh menghapus siswa.');

        $student->delete();

        return redirect()->route('bk.students.index')->with('success', 'Siswa beserta seluruh datanya dihapus.');
    }

    /** Tampilan siap cetak, meniru urutan Buku Himpunan Data Pribadi Siswa. */
    public function print(Student $student)
    {
        $student->load(['profile', 'guardians', 'bookEntries', 'journals' => fn ($q) => $q->orderBy('tanggal')]);

        return view('bk.students.print', [
            'student' => $student,
            'profile' => $student->profile ?? $student->profile()->make(),
        ]);
    }

    private function rules(?Student $student = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'nis' => ['nullable', 'string', 'max:50'],
            'nisn' => ['nullable', 'digits:10', Rule::unique('students', 'nisn')->ignore($student?->id)],
            'kelas' => ['nullable', 'string', 'max:20'],
            'tahun_masuk' => ['nullable', 'regex:/^\d{4}\/\d{4}$/'],
            'status' => ['required', Rule::in(array_keys(config('bk.status_siswa')))],
            'user_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'siswa')],
        ];
    }

    private function siswaUsers()
    {
        return User::where('role', 'siswa')->orderBy('name')->get(['id', 'name', 'email']);
    }
}
