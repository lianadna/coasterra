<?php

namespace App\Http\Controllers\Admin;

use App\Models\Donation;
use App\Models\Payment;
use Illuminate\Support\Facades\Storage;

class PaymentController extends CrudController
{
    protected function model(): string
    {
        return Payment::class;
    }

    protected function routeName(): string
    {
        return 'admin.payments';
    }

    protected function label(): string
    {
        return 'Payment';
    }

    protected function with(): array
    {
        return ['donation'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'donation_id', 'label' => 'Donation', 'type' => 'select', 'rules' => ['required', 'exists:donations,id'], 'half' => true,
                'relation' => ['model' => Donation::class, 'label' => 'id', 'name' => 'donation']],
            ['name' => 'code', 'label' => 'Reference Code', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255'], 'half' => true],
            ['name' => 'method', 'label' => 'Method', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255'], 'half' => true],
            ['name' => 'date', 'label' => 'Date', 'type' => 'datetime', 'rules' => ['nullable', 'date'], 'half' => true],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'rules' => ['required', 'in:SUCCESS,PENDING,FAILED'],
                'options' => ['PENDING' => 'Pending', 'SUCCESS' => 'Success', 'FAILED' => 'Failed']],
        ];
    }

    /** Show the transfer proof column on the payments table. */
    protected function listFields(): array
    {
        return [
            ...parent::listFields(),
            ['name' => 'proof_link', 'label' => 'Transfer Proof', 'type' => 'url'],
        ];
    }

    /**
     * Stream a transfer proof from the private disk to a signed-in admin.
     */
    public function proof(Payment $payment)
    {
        $this->authorizeModule();
        abort_unless($payment->proof && Storage::disk('local')->exists($payment->proof), 404);

        return Storage::disk('local')->response($payment->proof);
    }
}
