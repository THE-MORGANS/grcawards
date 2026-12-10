<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NominationConsent extends Model
{
    use HasFactory;

    protected $table = "nomination_consents";

    protected $fillable = [
        'nomination_submission_id', 'accuracy_declaration', 'privacy_declaration', 'due_diligence_consent',
        'declared_at', 'third_party_consent_token', 'third_party_consent_confirmed_at',
    ];

    public function submission()
    {
        return $this->belongsTo(NominationSubmission::class, 'nomination_submission_id');
    }
}
