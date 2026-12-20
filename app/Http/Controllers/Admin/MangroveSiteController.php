<?php

namespace App\Http\Controllers\Admin;

use App\Models\MangroveSite;

class MangroveSiteController extends CrudController
{
    protected function model(): string
    {
        return MangroveSite::class;
    }

    protected function routeName(): string
    {
        return 'admin.mangrove-sites';
    }

    protected function label(): string
    {
        return 'Mangrove Site';
    }

    protected function orderBy(): array
    {
        return ['order', 'asc'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'image', 'label' => 'Photo', 'type' => 'image', 'rules' => ['nullable', 'image', 'max:4096']],
            ['name' => 'name', 'label' => 'Site name', 'type' => 'text', 'rules' => ['required', 'string', 'max:150'], 'half' => true,
                'help' => 'e.g. Pulau Kelapa'],
            ['name' => 'region', 'label' => 'Region', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:150'], 'half' => true,
                'help' => 'e.g. Kepulauan Seribu, DKI Jakarta'],
            ['name' => 'detail_location', 'label' => 'Detailed location', 'type' => 'textarea', 'rows' => 2, 'rules' => ['nullable', 'string', 'max:500'], 'list' => false,
                'help' => 'Village, district, landmark…'],
            ['name' => 'latitude', 'label' => 'Latitude', 'type' => 'number', 'step' => 'any', 'rules' => ['required', 'numeric', 'between:-11.5,6.5'], 'half' => true,
                'help' => 'Right-click the spot in Google Maps and copy the first number (e.g. -6.8950).'],
            ['name' => 'longitude', 'label' => 'Longitude', 'type' => 'number', 'step' => 'any', 'rules' => ['required', 'numeric', 'between:94,141.5'], 'half' => true,
                'help' => 'The second number (e.g. 110.4870).'],
            ['name' => 'mangrove_count', 'label' => 'Number of mangroves', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0'], 'half' => true],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'rules' => ['nullable', 'date'], 'half' => true],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'rules' => ['required', 'in:'.implode(',', array_keys(MangroveSite::STATUSES))], 'half' => true,
                'options' => MangroveSite::STATUSES],
            ['name' => 'species', 'label' => 'Species', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255'], 'half' => true, 'list' => false],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'string', 'max:2000'], 'list' => false],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0'], 'half' => true, 'list' => false],
        ];
    }
}
