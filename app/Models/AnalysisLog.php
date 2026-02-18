<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AnalysisLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_name',
        'email',
        'phone',
        'company',
        'role',
        'product_name',
        'inputs',
        'result_summary',
        'top_strategy',
        'top_score',
    ];

    protected $casts = [
        'inputs' => 'array',
        'result_summary' => 'array',
    ];
}
