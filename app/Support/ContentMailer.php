<?php

namespace App\Support;

use App\Mail\BlogReviewedMail;
use App\Mail\BlogSubmittedMail;
use App\Models\Blog;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Emails for the blog approval flow. Failures are logged, never thrown.
 */
class ContentMailer
{
    /** A writer submitted a post: tell everyone who can publish. */
    public static function submitted(Blog $blog): void
    {
        $reviewers = User::all()
            ->filter(fn (User $user) => $user->can('publish blogs') && $user->id !== $blog->user_id)
            ->pluck('email')
            ->filter()
            ->unique();

        foreach ($reviewers as $email) {
            self::send($email, new BlogSubmittedMail($blog));
        }
    }

    /** A reviewer published or sent back a post: tell its writer. */
    public static function reviewed(Blog $blog): void
    {
        self::send($blog->author?->email, new BlogReviewedMail($blog));
    }

    private static function send(?string $to, $mail): void
    {
        if (! filled($to)) {
            return;
        }

        try {
            Mail::to($to)->send($mail);
        } catch (Throwable $e) {
            Log::warning('Content email failed: '.$e->getMessage(), ['to' => $to]);
        }
    }
}
