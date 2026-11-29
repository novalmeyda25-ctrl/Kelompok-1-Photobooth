<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Frame extends Model
{
    use HasFactory;

    protected $fillable = [
        'frame_category_id',
        'name',
        'image_path',
        'is_active',
        'slots',
        'width',
        'height',
        'layer',
    ];

    protected $casts = [
        'slots'     => 'array',
        'is_active' => 'boolean',
        'width'     => 'integer',
        'height'    => 'integer',
    ];

    // Relasi: Frame milik satu FrameCategory
    public function category()
    {
        return $this->belongsTo(FrameCategory::class, 'frame_category_id');
    }

    // Relasi: Frame digunakan oleh banyak Photo
    public function photos()
    {
        return $this->hasMany(Photo::class);
    }
}