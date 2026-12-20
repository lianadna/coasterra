<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Camping;
use App\Models\Donation;
use App\Models\Donatur;
use App\Models\Payment;
use App\Support\DonorMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Record a donation that did not come through the website form: cash at an
 * event, or a transfer the donor made straight to the account. The admin
 * fills in donor, campaign and proof in one go; the donor still gets a
 * certificate page and, optionally, the confirmation email.
 */
class OfflineDonationController extends Controller
{
    private function authorizeModule(): void
    {
        abort_unless(request()->user()?->can('manage donations'), 403);
    }

    public function index()
    {
        $this->authorizeModule();

        return view('admin.donations.offline', [
            'campaigns' => Camping::orderBy('title')->pluck('title', 'id'),
            'donors' => Donatur::orderBy('name')->get(['id', 'name', 'email', 'phone']),
            'recent' => Donation::with(['donor', 'camping', 'payment'])
                ->whereHas('payment', fn ($q) => $q->where('code', 'like', 'OFF-%'))
                ->latest('id')->take(10)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeModule();

        $validated = $request->validate([
            'camping_id' => ['required', 'exists:campings,id'],
            'donor_id' => ['nullable', 'exists:donaturs,id'],
            'name' => ['required_without:donor_id', 'nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'amount' => ['required', 'integer', 'min:1'],
            'date' => ['required', 'date'],
            'method' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:SUCCESS,PENDING'],
            'message' => ['nullable', 'string', 'max:1000'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'send_email' => ['nullable', 'boolean'],
        ], [
            'name.required_without' => 'Pick an existing donor or type the donor name.',
        ]);

        $proofPath = $request->file('proof')?->store('payment-proofs', 'local');

        $donation = DB::transaction(function () use ($validated, $proofPath) {
            $donor = ! empty($validated['donor_id'])
                ? Donatur::findOrFail($validated['donor_id'])
                : Donatur::firstOrCreate(
                    ['name' => $validated['name'], 'email' => $validated['email'] ?? null],
                    ['phone' => $validated['phone'] ?? null]
                );

            // The email (if wanted) is sent below, once the payment exists.
            $donation = Donation::withoutDonorMail(fn () => Donation::create([
                'camping_id' => $validated['camping_id'],
                'donor_id' => $donor->id,
                'amount' => $validated['amount'],
                'date' => $validated['date'],
                'status' => $validated['status'],
                'message' => $validated['message'] ?? null,
            ]));

            Payment::create([
                'donation_id' => $donation->id,
                'method' => $validated['method'],
                'date' => $validated['date'],
                'code' => 'OFF-'.Str::upper(Str::random(8)),
                'proof' => $proofPath,
                'status' => $validated['status'],
            ]);

            return $donation->load(['donor', 'camping', 'payment']);
        });

        $emailed = false;
        if ($request->boolean('send_email') && filled($donation->donor?->email)) {
            $validated['status'] === 'SUCCESS'
                ? DonorMailer::confirmed($donation)
                : DonorMailer::received($donation);
            $emailed = true;
        }

        return redirect()
            ->route('admin.offline-donations.index')
            ->with('success', 'Offline donation recorded for '.$donation->donor?->name.'.'.($emailed ? ' The donor has been emailed.' : ''))
            ->with('certificate_url', route('donation.thanks', $donation->token))
            ->with('certificate_phone', $donation->donor?->phone);
    }
}
