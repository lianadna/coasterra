<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /** Inquiry types offered on the contact form. */
    public const SUBJECTS = [
        'General question',
        'Partnership / collaboration',
        'CSR / ESG program',
        'Donation',
        'Media & publication',
        'Volunteer / internship',
    ];

    /**
     * Store a message sent from the contact forms. It shows up in the admin
     * panel under Messages, where it can be answered through Gmail.
     * Partnership proposals can be attached (stored privately).
     */
    public function store(Request $request)
    {
        $validated = $request->validateWithBag('contact', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'number' => ['nullable', 'string', 'max:50'],
            'organization' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', Rule::in(self::SUBJECTS)],
            'message' => ['required', 'string', 'max:5000'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png', 'max:10240'],
        ], [
            'attachments.max' => 'You can attach up to 5 files.',
            'attachments.*.max' => 'Each file may be at most 10 MB.',
            'attachments.*.mimes' => 'Attachments must be PDF, Word, PowerPoint, Excel or an image.',
        ]);

        $files = [];
        foreach ($request->file('attachments', []) as $file) {
            $files[] = [
                'path' => $file->store('contact-attachments', 'local'),
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
            ];
        }

        Contact::create([
            ...collect($validated)->except('attachments')->all(),
            'attachments' => $files ?: null,
        ]);

        return back()
            ->with('contact_success', 'Thank you! Your message has been sent, we will get back to you soon.')
            ->withFragment('ct-contact-form');
    }
}
