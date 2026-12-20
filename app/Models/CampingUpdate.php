<?php

namespace App\Models;

use App\Support\DonorMailer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampingUpdate extends Model
{
    protected static function booted(): void
    {
        // Every new progress report is emailed to the campaign's donors.
        static::created(fn (CampingUpdate $update) => DonorMailer::campaignUpdate($update));
    }

    protected $fillable = ['camping_id', 'date', 'title', 'description', 'image'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function camping(): BelongsTo
    {
        return $this->belongsTo(Camping::class);
    }
}
