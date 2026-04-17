<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'description',
        'image', 'project_url', 'technologies',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper to get full image URL
    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/placeholder.png');
    }
}