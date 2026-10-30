<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Support\Buku;
use Illuminate\Http\Request;

/**
 * Mengisi bagian-bagian Buku Himpunan Data per bab (Pribadi, Sosial, Belajar,
 * Karir, Peminatan, Administrasi). Struktur form dibaca dari config/buku.php.
 * Semua bagian ini internal guru BK; tidak ada yang dikirim ke portal orang tua.
 */
class BukuController extends Controller
{
    public function edit(Student $student, string $bab)
    {
        $student->load('bookEntries');
        $sections = Buku::sections($bab);

        return view('bk.buku.edit', [
            'student' => $student,
            'bab' => $bab,
            'babTitle' => Buku::babs()[$bab],
            'sections' => $sections,
            'data' => collect($sections)->mapWithKeys(fn ($def, $key) => [$key => $student->bookData($key)])->all(),
        ]);
    }

    public function update(Request $request, Student $student, string $bab)
    {
        $student->load('bookEntries');

        foreach (Buku::sections($bab) as $key => $def) {
            // Bagian yang tidak ikut terkirim dibiarkan; radio kosong tetap mengirim penanda __present.
            if (! $request->has("s.{$key}.__present")) {
                continue;
            }

            $data = Buku::normalize($def, $request->input("s.{$key}"));
            $entry = $student->bookEntries->firstWhere('section', $key);

            if ($data === []) {
                $entry?->delete();
                continue;
            }

            $student->bookEntries()->updateOrCreate(
                ['section' => $key],
                ['data' => $data, 'updated_by' => $request->user()->id]
            );
        }

        return redirect()
            ->route('bk.students.buku.edit', [$student, $bab])
            ->with('success', Buku::babs()[$bab] . ' disimpan.');
    }
}
