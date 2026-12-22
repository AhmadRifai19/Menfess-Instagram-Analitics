<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Analysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'dataset_name',
        'dataset_path',
        'result',
        'total_posts',
        'total_comments',
        'total_likes',
        'spam_count',
        'engagement_rate',
        'execution_time_ms',
    ];

    protected function casts(): array
    {
        return [
            'result' => 'array',
        ];
    }
}
