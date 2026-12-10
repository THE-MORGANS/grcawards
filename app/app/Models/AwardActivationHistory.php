<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Append-only log. award_programs.status stays the source of truth for
 * whether a program is active; this records who changed it, when and why.
 */
class AwardActivationHistory extends Model
{
    const UPDATED_AT = null;

    protected $table = 'award_activation_history';

    protected $fillable = ['award_program_id', 'action', 'admin_id', 'reason'];
}
