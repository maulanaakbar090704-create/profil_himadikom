<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    protected $fillable = [
        'name',
        'is_anonymous',
        'study_program',
        'category',
        'message',
        'status',
        'likes_count',
        'response',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'likes_count' => 'integer',
    ];

    public function getDisplayNameAttribute(): string
    {
        if ($this->is_anonymous || empty($this->name)) {
            return 'Mahasiswa Anonim';
        }

        return $this->name;
    }
}
