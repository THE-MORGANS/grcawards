<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NominationDocument extends Model
{
    use HasFactory;

    protected $table = "nomination_documents";

    protected $fillable = ['nomination_submission_id', 'path', 'original_filename', 'sort_order'];

    public function submission()
    {
        return $this->belongsTo(NominationSubmission::class, 'nomination_submission_id');
    }
}
