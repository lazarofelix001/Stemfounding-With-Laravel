<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    public $fillable = [
        'user_id',
        'title',
        'description',
        'image_url',
        'video_url',
        'min_funding',
        'max_funding',
        'current_funding',
        'deadline',
        'status',
    ];

    public $casts = [
        'deadline' => 'date',
        'min_funding' => 'decimal:2',
        'max_funding' => 'decimal:2',
        'current_funding' => 'decimal:2',
    ];

}
