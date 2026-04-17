<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model
{
    use HasFactory;

    protected $table = 'freelance_jobs'; // make sure this line exists

    protected $fillable = [
        'client_id', 'title', 'description',
        'budget', 'deadline', 'status', 'category',
    ];

    protected $casts = [
        'deadline' => 'date',
        'budget'   => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function acceptedApplication()
    {
        return $this->hasOne(Application::class)->where('status', 'accepted');
    }
}