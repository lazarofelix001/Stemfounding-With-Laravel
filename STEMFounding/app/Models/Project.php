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
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function investments()
    {
        return $this->hasMany(Investment::class);
    }
    public function getFundingPercentageAttribute()
    {
        if ($this->max_funding == 0) {
            return 0;
        }

        return min(100, ($this->current_funding / $this->max_funding) * 100);
    }
    public function hasReachedMinimum()
    {
        return $this->current_funding >= $this->min_funding;
    }

    public function hasReachedMaximum()
    {
        return $this->current_funding >= $this->max_funding;
    }

    public function isExpired()
    {
        return $this->deadline < now();
    }
    public function updates()
    {
        return $this->hasMany(ProjectUpdate::class);
    }
}
