<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Support\Asesmen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

/**
 * Sisi siswa: beranda, data pribadi (hanya-baca + foto), ganti sandi.
 * Siswa hanya pernah melihat datanya sendiri (diambil dari akun yang login,
 * bukan dari parameter URL) dan tidak pernah melihat bab internal BK / jurnal.
 */
class SiswaController extends Controller
{
    use KenalSiswa;

    public function dashboard(Request $request)
    {
        $student = $this->siswa($request);

        $hasil = $student->asesmenHasils()->latest('id')->get()->unique('jenis')->keyBy('jenis');
        $materi = Materi::untukSiswa($student)->withCount('soals')->latest('id')->get();
        $selesai = $student->materiHasils()->whereIn('materi_id', $materi->pluck('id'))->count();

        return view('siswa.dashboard', [
            'student' => $student->load('profile'),
            'hasil' => $hasil,
            'materi' => $materi->take(4),
            'jumlahMateri' => $materi->count(),
            'materiSelesai' => $selesai,
            'punyaKonseling' => $student->journals()->exists(),
            'terakhirIsi' => $student->perkembangan()->latest('id')->value('created_at'),
        ]);
    }

    public function data(Request $request)
    {
        $student = $this->siswa($request)->load(['profile', 'guardians']);

        return view('siswa.data', [
            'student' => $student,
            'profile' => $student->profile ?? $student->profile()->make(),
        ]);
    }

    public function simpanFoto(Request $request)
    {
        $student = $this->siswa($request);

        $request->validate([
            'foto' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'foto.required' => 'Pilih foto terlebih dahulu.',
            'foto.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
        ]);

        $profile = $student->profile()->firstOrCreate([]);
        $lama = $profile->foto_path;

        $profile->forceFill([
            'foto_path' => $request->file('foto')->store('foto-siswa', 'local'),
        ])->save();

        if ($lama) {
            Storage::disk('local')->delete($lama);
        }

        return back()->with('success', 'Foto berhasil disimpan.');
    }

    public function hapusFoto(Request $request)
    {
        $profile = $this->siswa($request)->profile;

        if ($profile?->foto_path) {
            Storage::disk('local')->delete($profile->foto_path);
            $profile->forceFill(['foto_path' => null])->save();
        }

        return back()->with('success', 'Foto dihapus.');
    }

    public function sandiEdit(Request $request)
    {
        return view('siswa.sandi', ['wajib' => $request->user()->must_change_password]);
    }

    public function sandiUpdate(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'password.confirmed' => 'Ulangi kata sandi baru dengan sama persis.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.letters' => 'Kata sandi baru harus memuat huruf.',
            'password.numbers' => 'Kata sandi baru harus memuat angka.',
        ]);

        $user = $request->user();

        if (! Hash::check($data['password_lama'], $user->password)) {
            return back()->withErrors(['password_lama' => 'Kata sandi lama salah.']);
        }
        if (Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['password' => 'Kata sandi baru harus berbeda dari yang lama.']);
        }

        $user->forceFill(['password' => $data['password'], 'must_change_password' => false])->save();

        return redirect()->route($user->dashboardRoute())->with('success', 'Kata sandi berhasil diganti.');
    }
}
