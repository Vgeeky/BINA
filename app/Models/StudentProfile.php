<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    protected $fillable = [
        // Identitas
        'nama_panggilan', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'suku_bangsa',
        'kode_pos', 'telepon_rumah', 'pindah_alamat', 'alasan_tidak_tinggal_ortu',
        'jumlah_anggota_serumah', 'status_rumah',
        'kewarganegaraan', 'anak_ke', 'jumlah_saudara', 'bahasa_sehari_hari', 'alamat',
        'no_hp', 'tinggal_dengan', 'jarak_ke_sekolah', 'transportasi', 'sekolah_asal',
        // Kesehatan
        'tinggi_badan', 'berat_badan', 'golongan_darah', 'riwayat_penyakit', 'kelainan_jasmani',
        // Perkembangan
        'hobi', 'cita_cita', 'bakat_minat', 'prestasi', 'catatan_khusus',
        // Foto
        'foto_path',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
