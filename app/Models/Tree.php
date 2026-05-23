<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tree extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lokal','nama_ilmiah','famili','deskripsi','asal','habitat',
        'persebaran','manfaat','budidaya','foto','kelebihan','kekurangan','qr_code','slug'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tree) {
            if (empty($tree->slug)) {
                $tree->slug = static::generateUniqueSlug($tree->nama_lokal);
            }
        });

        static::updating(function ($tree) {
            if ($tree->isDirty('nama_lokal') && empty($tree->slug)) {
                $tree->slug = static::generateUniqueSlug($tree->nama_lokal);
            }
        });
    }

    public static function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
