<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'must_change_password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /** Nama route dashboard sesuai role (dipakai saat login dan redirect /dashboard). */
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => 'admin.dashboard',
            'guru' => 'guru.dashboard',
            'ortu' => 'ortu.dashboard',
            default => 'siswa.dashboard',
        };
    }

    /** Baris orang tua/wali yang memakai akun ini untuk masuk ke portal. */
    public function guardianships(): HasMany
    {
        return $this->hasMany(Guardian::class);
    }

    /** Anak-anak (siswa) yang boleh dilihat oleh akun orang tua ini. */
    public function children(): HasManyThrough
    {
        return $this->hasManyThrough(Student::class, Guardian::class, 'user_id', 'id', 'id', 'student_id');
    }

    /** Data siswa yang terhubung ke akun ini (hanya untuk role siswa). */
    public function student(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Student::class);
    }
}
