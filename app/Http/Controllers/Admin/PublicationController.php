<?php

namespace App\Http\Controllers\Admin;

use App\Models\Publication;

class PublicationController extends CrudController
{
    protected function model(): string
    {
        return Publication::class;
    }

    protected function routeName(): string
    {
        return 'admin.publications';
    }

    protected function label(): string
    {
        return 'Publication';
    }

    protected function orderBy(): array
    {
        return ['year', 'desc'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'cover', 'label' => 'Cover', 'type' => 'image', 'rules' => ['nullable', 'image', 'max:4096']],
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'authors', 'label' => 'Authors', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255'], 'half' => true, 'list' => false,
                'help' => 'e.g. Prima Y., Kartika E., Saidah K.'],
            ['name' => 'venue', 'label' => 'Journal / Publisher', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255'], 'half' => true],
            ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'rules' => ['required', 'in:'.implode(',', array_keys(Publication::TYPES))], 'half' => true,
                'options' => Publication::TYPES],
            ['name' => 'year', 'label' => 'Year', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:1990', 'max:2100'], 'half' => true],
            ['name' => 'doi', 'label' => 'DOI', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255'], 'half' => true, 'list' => false,
                'help' => 'e.g. 10.1016/j.ocecoaman.2026.01.002'],
            ['name' => 'url', 'label' => 'Link to publication', 'type' => 'url', 'rules' => ['nullable', 'url', 'max:255'], 'half' => true, 'list' => false],
            ['name' => 'file', 'label' => 'PDF (optional)', 'type' => 'file', 'accept' => 'application/pdf',
                'rules' => ['nullable', 'file', 'mimes:pdf', 'max:20480'], 'list' => false,
                'help' => 'Upload only if Coasterra may share the full text. Max 20 MB.'],
            ['name' => 'abstract', 'label' => 'Abstract / summary', 'type' => 'textarea', 'rules' => ['nullable', 'string'], 'rows' => 5, 'list' => false],
            ['name' => 'featured', 'label' => 'Show first on the home page', 'type' => 'select', 'rules' => ['required', 'boolean'], 'half' => true,
                'options' => ['0' => 'No', '1' => 'Yes, feature it'], 'list' => false],
        ];
    }
}
