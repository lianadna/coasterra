<?php

namespace App\Http\Controllers;

use App\Models\Camping;
use App\Models\CampingUpdate;
use App\Models\Donation;
use App\Models\Donatur;
use App\Models\Event;
use App\Models\Payment;
use App\Support\DonorMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    /**
     * Record a donation pledged from the landing page.
     *
     * No payment gateway is wired up yet: the donor transfers manually and
     * uploads the proof, and the donation stays PENDING until an admin
     * confirms it from the panel (which emails the donor).
     */
    public function store(Request $request, Camping $camping)
    {
        $validated = $request->validateWithBag('donation', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'amount' => ['required', 'integer', 'min:10000'],
            'method' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:1000'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'proof.required' => 'Please upload your transfer proof.',
            'amount.min' => 'The minimum donation is Rp 10.000.',
        ]);

        // Transfer proofs show bank details, so they stay off the public disk.
        $proofPath = $request->file('proof')->store('payment-proofs', 'local');

        $donation = DB::transaction(function () use ($validated, $camping, $proofPath) {
            $donor = Donatur::firstOrCreate(
                ['email' => $validated['email'], 'name' => $validated['name']],
                ['phone' => $validated['phone'] ?? null]
            );

            $donation = Donation::create([
                'camping_id' => $camping->id,
                'donor_id' => $donor->id,
                'amount' => $validated['amount'],
                'date' => now(),
                'status' => 'PENDING',
                'message' => $validated['message'] ?? null,
            ]);

            Payment::create([
                'donation_id' => $donation->id,
                'method' => $validated['method'] ?? 'Bank transfer',
                'date' => now(),
                'code' => 'CST-'.Str::upper(Str::random(8)),
                'proof' => $proofPath,
                'status' => 'PENDING',
            ]);

            return $donation;
        });

        DonorMailer::received($donation->load(['donor', 'camping', 'payment']));

        return redirect()->route('donation.thanks', $donation->token);
    }

    /**
     * A field update (survey, planting...) turned into an Instagram story
     * personalised for this donor. Linked from the campaign update email.
     */
    public function updateStory(string $token, CampingUpdate $update)
    {
        $donation = Donation::with(['donor', 'camping'])
            ->where('token', $token)
            ->firstOrFail();

        abort_unless((int) $update->camping_id === (int) $donation->camping_id, 404);

        return view('pages.updateStory', [
            'donation' => $donation,
            'update' => $update,
            'camping' => $donation->camping,
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }

    /**
     * The donor's personal page: status, certificate and shareable content.
     * Reached through the unguessable token emailed to the donor.
     */
    public function show(string $token)
    {
        $donation = Donation::with(['donor', 'camping', 'payment'])
            ->where('token', $token)
            ->firstOrFail();

        return view('pages.donationThanks', [
            'donation' => $donation,
            'camping' => $donation->camping,
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }
}
