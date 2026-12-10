<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NominationAchievement extends Model
{
    use HasFactory;

    protected $table = "nomination_achievements";

    protected $fillable = ['nomination_submission_id', 'description', 'sort_order'];

    public function submission()
    {
        return $this->belongsTo(NominationSubmission::class, 'nomination_submission_id');
    }
}
