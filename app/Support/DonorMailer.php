<?php

namespace App\Support;

use App\Mail\CampaignProgressMail;
use App\Mail\DonationConfirmedMail;
use App\Mail\DonationReceivedMail;
use App\Mail\NewDonationAdminMail;
use App\Models\CampingUpdate;
use App\Models\Donation;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Emails sent to donors as their donation moves along.
 *
 * Mail is sent synchronously (the host has no queue worker) and a failure is
 * only logged, so a broken SMTP setting never blocks a donation or an admin
 * save.
 */
class DonorMailer
{
    /** Right after the donor submits the form and transfer proof. */
    public static function received(Donation $donation): void
    {
        self::send($donation->donor?->email, new DonationReceivedMail($donation));

        if ($admin = setting('donation_notify_email')) {
            self::send($admin, new NewDonationAdminMail($donation));
        }
    }

    /** When an admin confirms the money has arrived. */
    public static function confirmed(Donation $donation): void
    {
        self::send($donation->donor?->email, new DonationConfirmedMail($donation));
    }

    /** A progress report posted on the campaign, sent to each donor once. */
    public static function campaignUpdate(CampingUpdate $update): void
    {
        $donations = Donation::with('donor')
            ->where('camping_id', $update->camping_id)
            ->whereIn('status', ['SUCCESS', 'PENDING'])
            ->latest('id')
            ->get()
            ->filter(fn (Donation $d) => filled($d->donor?->email))
            ->unique(fn (Donation $d) => strtolower($d->donor->email));

        foreach ($donations as $donation) {
            self::send($donation->donor->email, new CampaignProgressMail($update, $donation));
        }
    }

    private static function send(?string $to, Mailable $mail): void
    {
        if (! filled($to) || ! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::to($to)->send($mail);
        } catch (Throwable $e) {
            Log::warning('Donor email failed: '.$e->getMessage(), ['to' => $to, 'mail' => $mail::class]);
        }
    }
}
