<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class WordCount implements Rule
{
    private int $min;
    private int $max;

    public function __construct(int $min, int $max)
    {
        $this->min = $min;
        $this->max = $max;
    }

    public function passes($attribute, $value)
    {
        $words = is_string($value) ? (int) preg_match_all('/\S+/u', $value) : 0;

        return $words >= $this->min && $words <= $this->max;
    }

    public function message()
    {
        return $this->min > 1
            ? "The :attribute must be between {$this->min} and {$this->max} words."
            : "The :attribute must be no more than {$this->max} words.";
    }
}
