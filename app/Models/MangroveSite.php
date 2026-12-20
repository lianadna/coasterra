<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MangroveSite extends Model
{
    public const STATUSES = [
        'surveyed' => 'Surveyed',
        'planted' => 'Planted',
        'monitoring' => 'Monitoring',
    ];

    protected $fillable = [
        'name', 'region', 'detail_location', 'latitude', 'longitude',
        'mangrove_count', 'species', 'date', 'status', 'image', 'description', 'order',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'mangrove_count' => 'integer',
            'date' => 'date',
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

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }
}
