<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentBookEntry extends Model
{
    protected $fillable = ['student_id', 'section', 'data', 'updated_by'];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
