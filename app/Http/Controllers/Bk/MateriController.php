<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;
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
        $materi = Materi::create($this->data($request) + ['guru_id' => $request->user()->id]);

        return redirect()->route('bk.materi.show', $materi)
            ->with('success', 'Materi disimpan. Tambahkan soal latihan di bawah ini bila perlu.');
    }

    public function show(Materi $materi)
    {
        $materi->load(['soals', 'hasils.student']);

        return view('bk.materi.show', ['materi' => $materi]);
    }

    public function edit(Materi $materi)
    {
        return view('bk.materi.form', ['materi' => $materi]);
    }

    public function update(Request $request, Materi $materi)
    {
        $materi->update($this->data($request));

        return redirect()->route('bk.materi.show', $materi)->with('success', 'Materi diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        $materi->delete(); // soal & hasil ikut terhapus

        return redirect()->route('bk.materi.index')->with('success', 'Materi beserta soal dan hasilnya dihapus.');
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'bidang' => ['required', Rule::in(array_keys(config('bk.bidang')))],
            'tingkat' => ['nullable', Rule::in(['VII', 'VIII', 'IX'])],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi' => ['required', 'string', 'max:20000'],
            'status' => ['required', Rule::in(['draf', 'terbit'])],
        ]);
    }
}
