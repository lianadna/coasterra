<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AssessmentCriterion extends Model
{
    protected $table = 'assessment_criteria';

    protected $fillable = ['name', 'weight', 'order'];

    protected function casts(): array
    {
        return [
            'weight' => 'float',
            'order' => 'integer',
        ];
    }

    /** An empty "order" field in the admin form means 0. */
    public function setOrderAttribute($value): void
    {
        $this->attributes['order'] = (int) ($value ?? 0);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order')->orderBy('id');
    }
}
