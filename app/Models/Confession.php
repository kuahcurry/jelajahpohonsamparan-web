<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Confession extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'call_name',
        'instagram_username',
        'hobby',
        'preference',
        'terms_accepted',
        'proposal_response',
        'proposal_message',
        'proposal_responded_at'
    ];

    protected $casts = [
        'terms_accepted' => 'boolean',
        'proposal_responded_at' => 'datetime',
    ];
}
