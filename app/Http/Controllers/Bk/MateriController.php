<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;
use App\Models\MateriBerkas;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Guru BK menulis materi bimbingan; yang berstatus "terbit" tampil di halaman siswa. */
class MateriController extends Controller
{
    public function index()
    {
        return view('bk.materi.index', [
            'materi' => Materi::withCount(['soals', 'hasils'])->with('guru')->latest('id')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('bk.materi.form', ['materi' => new Materi(['status' => 'draf', 'bidang' => 'pribadi'])]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $files = $request->file('berkas', []);
        unset($data['berkas'], $data['berkas.*']);
        $this->wajibAdaIsi($data, $files, 0);

        $materi = Materi::create($data + ['guru_id' => $request->user()->id]);
        $this->simpanBerkas($materi, $files);

        return redirect()->route('bk.materi.show', $materi)
            ->with('success', 'Materi disimpan. Tambahkan soal latihan di bawah ini bila perlu.');
    }

    public function show(Materi $materi)
    {
        $materi->load(['soals', 'hasils.student', 'berkas']);

        return view('bk.materi.show', ['materi' => $materi]);
    }

    public function edit(Materi $materi)
    {
        return view('bk.materi.form', ['materi' => $materi]);
    }

    public function update(Request $request, Materi $materi)
    {
        $data = $this->data($request);
        $files = $request->file('berkas', []);
        unset($data['berkas'], $data['berkas.*']);
        $this->wajibAdaIsi($data, $files, $materi->berkas()->count());

        $materi->update($data);
        $this->simpanBerkas($materi, $files);

        return redirect()->route('bk.materi.show', $materi)->with('success', 'Materi diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        foreach ($materi->berkas as $b) {
            Storage::disk('local')->delete($b->path);
        }
        $materi->delete(); // soal, hasil, dan catatan berkas ikut terhapus

        return redirect()->route('bk.materi.index')->with('success', 'Materi beserta soal dan hasilnya dihapus.');
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'bidang' => ['required', Rule::in(array_keys(config('bk.bidang')))],
            'tingkat' => ['nullable', Rule::in(['VII', 'VIII', 'IX'])],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi' => ['nullable', 'string', 'max:20000'],
            'status' => ['required', Rule::in(['draf', 'terbit'])],
            'berkas' => ['nullable', 'array', 'max:10'],
            'berkas.*' => ['file', 'mimes:' . implode(',', MateriBerkas::EKSTENSI), 'max:10240'],
        ], [
            'berkas.max' => 'Maksimal 10 berkas sekali unggah.',
            'berkas.*.mimes' => 'Berkas harus PDF, Word, Excel, atau PowerPoint (pdf, doc, docx, xls, xlsx, ppt, pptx).',
            'berkas.*.max' => 'Ukuran tiap berkas maksimal 10 MB.',
            'berkas.*.uploaded' => 'Berkas gagal diunggah. Pastikan ukurannya tidak lebih dari 10 MB.',
        ]);
    }

    /** Materi boleh hanya berisi berkas, tetapi tidak boleh kosong sama sekali. */
    private function wajibAdaIsi(array &$data, array $files, int $berkasAda): void
    {
        $data['isi'] = trim((string) ($data['isi'] ?? ''));

        if ($data['isi'] === '' && ! $files && $berkasAda === 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'berkas' => 'Lampirkan minimal satu berkas atau isi catatan materi.',
            ]);
        }
    }

    /** @param array<\Illuminate\Http\UploadedFile> $files */
    private function simpanBerkas(Materi $materi, array $files): void
    {
        foreach ($files as $f) {
            $materi->berkas()->create([
                'nama_asli' => mb_substr(basename($f->getClientOriginalName()), 0, 200),
                'path' => $f->store('materi', 'local'),
                'ekstensi' => strtolower($f->getClientOriginalExtension()),
                'ukuran' => $f->getSize(),
            ]);
        }
    }
}
