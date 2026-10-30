<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guardian extends Model
{
    protected $fillable = [
        'student_id', 'user_id', 'hubungan', 'nama',
        'pekerjaan', 'pendidikan', 'no_hp', 'alamat',
        'tempat_tanggal_lahir', 'kode_pos', 'jabatan', 'alamat_kantor', 'telepon_kantor',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** Akun portal orang tua yang terhubung (boleh kosong). */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
