<?php

namespace App\Http\Controllers\Admin;

use App\Models\Camping;
use App\Models\CampingUpdate;

class CampingUpdateController extends CrudController
{
    protected function model(): string
    {
        return CampingUpdate::class;
    }

    protected function routeName(): string
    {
        return 'admin.camping-updates';
    }

    protected function label(): string
    {
        return 'Campaign Update';
    }

    protected function with(): array
    {
        return ['camping'];
    }

    protected function orderBy(): array
    {
        return ['date', 'desc'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'image', 'label' => 'Photo', 'type' => 'image', 'rules' => ['nullable', 'image', 'max:4096']],
            ['name' => 'camping_id', 'label' => 'Campaign', 'type' => 'select', 'rules' => ['required', 'exists:campings,id'], 'half' => true,
                'relation' => ['model' => Camping::class, 'label' => 'title', 'name' => 'camping']],
            ['name' => 'date', 'label' => 'Date', 'type' => 'date', 'rules' => ['nullable', 'date'], 'half' => true],
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:255'],
                'help' => 'e.g. "500 mangrove seedlings planted in Demak"'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rules' => ['nullable', 'string'], 'rows' => 5, 'list' => false],
        ];
    }
}
