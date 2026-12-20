<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contact;
use Illuminate\Support\Facades\Storage;

class ContactController extends CrudController
{
    protected function model(): string
    {
        return Contact::class;
    }

    protected function routeName(): string
    {
        return 'admin.contacts';
    }

    protected function label(): string
    {
        return 'Message';
    }

    /**
     * Messages arrive from the landing page contact form, so the panel only
     * lists and deletes them.
     */
    protected function canCreate(): bool
    {
        return false;
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => ['required', 'email', 'max:255']],
            ['name' => 'number', 'label' => 'Phone', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:50']],
            ['name' => 'organization', 'label' => 'Organization', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'subject', 'label' => 'Subject', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'rules' => ['required', 'string']],
            ['name' => 'created_at', 'label' => 'Received', 'type' => 'datetime', 'rules' => ['nullable', 'date']],
        ];
    }

    /** "Open" link per row: full message, attachments and Gmail reply. */
    protected function listFields(): array
    {
        return [
            ...parent::listFields(),
            ['name' => 'detail_link', 'label' => 'Open', 'type' => 'url'],
        ];
    }

    public function show(Contact $contact)
    {
        $this->authorizeModule();

        return view('admin.contacts.show', ['contact' => $contact]);
    }

    /**
     * Download one attachment (stored on the private disk).
     */
    public function attachment(Contact $contact, int $index)
    {
        $this->authorizeModule();

        $file = $contact->attachments[$index] ?? null;
        abort_unless($file && Storage::disk('local')->exists($file['path']), 404);

        return Storage::disk('local')->download($file['path'], $file['name']);
    }

    public function destroy(int $id)
    {
        $contact = Contact::find($id);

        foreach ($contact?->attachments ?? [] as $file) {
            Storage::disk('local')->delete($file['path']);
        }

        return parent::destroy($id);
    }
}
