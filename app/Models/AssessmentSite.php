<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class AssessmentSite extends Model
{
    protected $fillable = ['name', 'scores', 'order'];

    protected function casts(): array
    {
        return [
            'scores' => 'array',
            'order' => 'integer',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order')->orderBy('id');
    }

    public function score(int $criterionId): ?float
    {
        $value = $this->scores[(string) $criterionId] ?? null;

        return $value === null || $value === '' ? null : (float) $value;
    }

    /**
     * Weighted final grade: sum of weight x score over the given criteria.
     *
     * @param  Collection<int, AssessmentCriterion>  $criteria
     */
    public function finalGrade(Collection $criteria): float
    {
        return round($criteria->sum(fn (AssessmentCriterion $c) => $c->weight * ($this->score($c->id) ?? 0)), 2);
    }

    /** "high" (red), "mid" (orange) or "low" (green), from the site settings. */
    public static function level(float $grade): string
    {
        $high = (float) setting('assessment_high_threshold', '3.0');
        $mid = (float) setting('assessment_mid_threshold', '2.8');

        // Compare in hundredths so 2.80 >= 2.8 holds despite float rounding.
        $g = (int) round($grade * 100);

        return match (true) {
            $g >= (int) round($high * 100) => 'high',
            $g >= (int) round($mid * 100) => 'mid',
            default => 'low',
        };
    }

    /** Lets the generic admin form read "score_<id>" fields. */
    public function getAttribute($key)
    {
        if (is_string($key) && str_starts_with($key, 'score_')) {
            return $this->score((int) substr($key, 6));
        }

        if ($key === 'final_grade') {
            static $criteria;
            $criteria ??= AssessmentCriterion::ordered()->get();

            return number_format($this->finalGrade($criteria), 2);
        }

        return parent::getAttribute($key);
    }
}
