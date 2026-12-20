<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Publication extends Model
{
    public const TYPES = [
        'journal' => 'Journal Article',
        'conference' => 'Conference Paper',
        'report' => 'Research Report',
        'policy' => 'Policy Brief',
        'book' => 'Book / Chapter',
    ];

    protected $fillable = ['cover', 'title', 'authors', 'venue', 'year', 'type', 'abstract', 'doi', 'url', 'file', 'featured'];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'featured' => 'boolean',
        ];
    }

    /** Featured first, then newest. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('featured')->orderByDesc('year')->orderByDesc('id');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst((string) $this->type);
    }

    /** Best link to read it: the PDF, the publisher page, or the DOI. */
    public function readUrl(): ?string
    {
        if ($this->file) {
            return Storage::url($this->file);
        }

        if ($this->url) {
            return $this->url;
        }

        return $this->doi ? 'https://doi.org/'.preg_replace('#^https?://(dx\.)?doi\.org/#', '', $this->doi) : null;
    }
}
