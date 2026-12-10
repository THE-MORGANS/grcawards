<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nominee extends Model
{
    use HasFactory;

    protected $table = "nominees";

    protected $fillable = ['name', 'sector_id','award_program_id', 'award_id', 'award_ids'];

    public static function forAward(Award $award)
    {
        return static::where('award_program_id', $award->award_program_id)
            ->where('sector_id', $award->sector_id)
            ->orderBy('name')
            ->get()
            ->filter(fn ($nominee) => in_array($award->id, json_decode($nominee->award_ids, true) ?? []))
            ->values();
    }

    public function awardProgram(){
        return $this->belongsTo(AwardProgram::class, 'award_program_id');
    }

    public function sector(){
        return $this->belongsTo(Sector::class, 'sector_id');
    }

}
