<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Foto siswa disimpan privat; hanya guru/admin, siswa itu sendiri, dan orang tuanya yang boleh melihat. */
class FotoSiswaController extends Controller
{
    public function show(Request $request, Student $student)
    {
        $user = $request->user();

        $boleh = $user->hasRole('admin', 'guru')
            || $user->student?->id === $student->id
            || ($user->hasRole('ortu') && $user->children()->whereKey($student->id)->exists());

        abort_unless($boleh, 403);

        $path = $student->profile?->foto_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }
}
