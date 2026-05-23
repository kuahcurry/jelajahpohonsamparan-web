<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image_path',
        'note_date',
        'password'
    ];

    protected $casts = [
        'note_date' => 'date',
    ];

    protected $hidden = [
        'password',
    ];

    public function isLocked(): bool
    {
        return !empty($this->password);
    }
}
