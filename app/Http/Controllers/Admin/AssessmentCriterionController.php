<?php

namespace App\Http\Controllers\Admin;

use App\Models\AssessmentCriterion;

class AssessmentCriterionController extends CrudController
{
    protected function model(): string
    {
        return AssessmentCriterion::class;
    }

    protected function routeName(): string
    {
        return 'admin.assessment-criteria';
    }

    protected function label(): string
    {
        return 'Assessment Criterion';
    }

    protected function orderBy(): array
    {
        return ['order', 'asc'];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Criterion', 'type' => 'text', 'rules' => ['required', 'string', 'max:100'],
                'help' => 'Column title, e.g. "Land Slope" or "Salinity (ppt)".'],
            ['name' => 'weight', 'label' => 'Weight', 'type' => 'number', 'step' => '0.01', 'rules' => ['required', 'numeric', 'min:0', 'max:1'], 'half' => true,
                'help' => 'Between 0 and 1. All weights together should add up to 1.'],
            ['name' => 'order', 'label' => 'Column order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0'], 'half' => true],
        ];
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $total = round(AssessmentCriterion::sum('weight'), 3);

        if (abs($total - 1) > 0.001) {
            session()->now('error', "The weights add up to {$total}, not 1. Final grades will be off until they do.");
        }

        return parent::index($request);
    }
}
