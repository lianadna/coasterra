<?php

namespace App\Models;

use App\Support\DonorMailer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Donation extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Donation $donation) {
            $donation->token ??= Str::random(40);
        });

        // The corner "just donated" notification caches the latest donations.
        static::saved(fn () => Cache::forget('donation-toasts'));
        static::deleted(fn () => Cache::forget('donation-toasts'));

        // A donation an admin enters as already confirmed (from the generic
        // Donations form) gets the confirmation email straight away.
        static::created(function (Donation $donation) {
            if (! self::$muteDonorMail && $donation->status === 'SUCCESS') {
                DonorMailer::confirmed($donation);
            }
        });

        // Tell the donor once their transfer has been confirmed by an admin.
        static::updated(function (Donation $donation) {
            if (! self::$muteDonorMail && $donation->wasChanged('status') && $donation->status === 'SUCCESS') {
                DonorMailer::confirmed($donation);
            }
        });
    }

    private static bool $muteDonorMail = false;

    /**
     * Run a callback without the automatic donor emails (the caller decides).
     */
    public static function withoutDonorMail(callable $callback): mixed
    {
        self::$muteDonorMail = true;

        try {
            return $callback();
        } finally {
            self::$muteDonorMail = false;
        }
    }

    /**
     * Public certificate / thank-you page, for the admin to forward.
     */
    public function getCertificateLinkAttribute(): ?string
    {
        return $this->token ? route('donation.thanks', $this->token) : null;
    }

    protected $fillable = ['token', 'camping_id', 'donor_id', 'amount', 'date', 'status', 'message'];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
            'amount' => 'integer',
        ];
    }

    public function camping(): BelongsTo
    {
        return $this->belongsTo(Camping::class);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donatur::class, 'donor_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
