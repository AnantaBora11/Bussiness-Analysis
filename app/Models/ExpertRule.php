<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpertRule extends Model
{
    protected $fillable = ['symptom_id', 'strategy_id', 'cf'];

    public function symptom()
    {
        return $this->belongsTo(Symptom::class);
    }

    public function strategy()
    {
        return $this->belongsTo(AnalysisResult::class, 'strategy_id');
    }
}
