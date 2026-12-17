<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NominationSubmission extends Model
{
    use HasFactory;

    protected $table = "nomination_submissions";

    protected $fillable = [
        'award_program_id', 'category_id', 'sector_id', 'award_id',
        'status', 'nominee_name', 'nominee_email', 'nominee_type', 'nominee_designation',
        'nominee_organisation', 'nominee_country',
        'nominator_name', 'nominator_email', 'nominator_phone', 'is_third_party',
        'profile_text', 'statement_text', 'conduct_disclosure', 'submitted_at',
        'nominee_id', 'reviewed_by', 'reviewed_at', 'review_note',
    ];

    public const TYPES = ['individual', 'team', 'organisation'];

    public const STATUS_LABELS = [
        'pending' => 'New',
        'under_review' => 'Under review',
        'pending_consent' => 'Awaiting consent',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    // Kept in review_note until an admin rejects or reopens the nomination.
    public const SPAM_NOTE = 'Possible spam: the hidden spam-check box was filled in.';

    public const STATUSES = ['pending_consent', 'pending', 'under_review', 'approved', 'rejected'];

    protected $casts = [
        'is_third_party' => 'boolean',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function isPossibleSpam(): bool
    {
        return $this->review_note === self::SPAM_NOTE;
    }

    public function awardProgram()
    {
        return $this->belongsTo(AwardProgram::class, 'award_program_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class, 'sector_id');
    }

    public function award()
    {
        return $this->belongsTo(Award::class, 'award_id');
    }

    public function achievements()
    {
        return $this->hasMany(NominationAchievement::class, 'nomination_submission_id')->orderBy('sort_order');
    }

    public function documents()
    {
        return $this->hasMany(NominationDocument::class, 'nomination_submission_id')->orderBy('sort_order');
    }

    public function consent()
    {
        return $this->hasOne(NominationConsent::class, 'nomination_submission_id');
    }
}
