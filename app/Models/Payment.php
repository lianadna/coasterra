<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected static function booted(): void
    {
        // Confirming the payment confirms the donation it belongs to.
        static::updated(function (Payment $payment) {
            if ($payment->wasChanged('status') && strtoupper($payment->status) === 'SUCCESS') {
                $donation = $payment->donation;

                if ($donation && $donation->status !== 'SUCCESS') {
                    $donation->update(['status' => 'SUCCESS']);
                }
            }
        });
    }

    /**
     * Admin-only link to the uploaded transfer proof.
     */
    public function getProofLinkAttribute(): ?string
    {
        return $this->proof ? route('admin.payments.proof', $this) : null;
    }

    protected $fillable = ['donation_id', 'method', 'date', 'code', 'proof', 'status'];

    protected function casts(): array
    {
        return ['date' => 'datetime'];
    }

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }
}
