<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwardProgram extends Model
{
    use HasFactory;

    protected $table = "award_programs";

    protected $fillable = ['name', 'year', 'location'];

    protected $casts = [
        'nominations_opens_at' => 'datetime',
        'nominations_closes_at' => 'datetime',
        'judging_opens_at' => 'datetime',
        'judging_closes_at' => 'datetime',
        'voting_opens_at' => 'datetime',
        'voting_closes_at' => 'datetime',
        'dates_confirmed' => 'boolean',
    ];

    // Editions before this were run without dates here, and stay closed for good.
    public const FIRST_CYCLE_YEAR = 2027;

    public function hasCycle(): bool
    {
        return (int) $this->year >= self::FIRST_CYCLE_YEAR;
    }

    /**
     * Whether nominations, judging or voting is running: from its opening time
     * up to, but not including, its closing time.
     */
    public function isOpen(string $phase): bool
    {
        return $this->hasDates($phase)
            && now()->gte($this->{"{$phase}_opens_at"})
            && now()->lt($this->{"{$phase}_closes_at"});
    }

    public function phaseMessage(string $phase): string
    {
        $label = ucfirst($phase);
        [$is, $has] = $phase === 'nominations' ? ['are', 'have'] : ['is', 'has'];

        if (!$this->hasDates($phase)) {
            return $this->hasCycle() ? "{$label} {$is} not open yet." : "{$label} {$has} closed for this edition.";
        }

        if ($this->isOpen($phase)) {
            return "{$label} {$is} open until {$this->phaseDate($phase, 'closes')}.";
        }

        return now()->lt($this->{"{$phase}_opens_at"})
            ? "{$label} will open on {$this->phaseDate($phase, 'opens')}."
            : "{$label} {$has} closed.";
    }

    private function phaseDate(string $phase, string $edge): string
    {
        return $this->{"{$phase}_{$edge}_at"}->format('j F Y, H:i') . ' UTC';
    }

    private function hasDates(string $phase): bool
    {
        return $this->hasCycle()
            && $this->dates_confirmed
            && $this->{"{$phase}_opens_at"}
            && $this->{"{$phase}_closes_at"};
    }

    /**
     * The edition whose results the public pages show. Pinned to a year so
     * that activating the next edition doesn't publish its interim scores.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 1)->where('year', config('site.results_year'));
    }

    public function admin(){
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function sectors(){
        return $this->hasMany(Sector::class, 'award_program_id');
    }

    public function categories(){
        return $this->hasMany(Category::class, 'award_program_id');
    }

    public function voters(){
        return $this->hasMany(Voter::class, 'award_program_id');
    }
    public function gallery(){
        return $this->hasMany(Gallery::class, 'award_program_id');
    }
}
