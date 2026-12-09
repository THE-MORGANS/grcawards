<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwardRubricCriterion extends Model
{
    use HasFactory;

    protected $table = "award_rubric_criteria";

    protected $fillable = ['award_id', 'label', 'weight_pct', 'sort_order'];

    public function award()
    {
        return $this->belongsTo(Award::class, 'award_id');
    }
}
