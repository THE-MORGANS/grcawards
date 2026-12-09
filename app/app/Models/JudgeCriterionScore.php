<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JudgeCriterionScore extends Model
{
    use HasFactory;

    protected $table = "judge_criterion_scores";

    protected $fillable = ['judge_id', 'award_id', 'nominee_id', 'criterion_id', 'score', 'comment'];

    public function criterion()
    {
        return $this->belongsTo(AwardRubricCriterion::class, 'criterion_id');
    }

    public function nominee()
    {
        return $this->belongsTo(Nominee::class, 'nominee_id');
    }

    public function award()
    {
        return $this->belongsTo(Award::class, 'award_id');
    }
}
