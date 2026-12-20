<?php

namespace App\Http\Controllers\Admin;

use App\Models\AssessmentCriterion;
use App\Models\AssessmentSite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Sites (islands) in the assessment table. One score field per criterion is
 * generated from the criteria list; scores are stored together as JSON.
 */
class AssessmentSiteController extends CrudController
{
    protected function model(): string
    {
        return AssessmentSite::class;
    }

    protected function routeName(): string
    {
        return 'admin.assessment-sites';
    }

    protected function label(): string
    {
        return 'Assessment Site';
    }

    protected function orderBy(): array
    {
        return ['order', 'asc'];
    }

    protected function fields(): array
    {
        $fields = [
            ['name' => 'name', 'label' => 'Site / island', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
            ['name' => 'order', 'label' => 'Row order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0'], 'half' => true],
        ];

        foreach (AssessmentCriterion::ordered()->get() as $criterion) {
            $fields[] = [
                'name' => 'score_'.$criterion->id,
                'label' => $criterion->name.' (weight '.rtrim(rtrim(number_format($criterion->weight, 3), '0'), '.').')',
                'type' => 'number',
                'step' => '0.1',
                'rules' => ['nullable', 'numeric', 'min:0', 'max:10'],
                'half' => true,
            ];
        }

        return $fields;
    }

    /** Index shows the name, every score and the computed final grade. */
    protected function listFields(): array
    {
        return [
            ...parent::listFields(),
            ['name' => 'final_grade', 'label' => 'Final Grade', 'type' => 'text'],
        ];
    }

    /** Fold the score_<id> inputs into the JSON "scores" column. */
    protected function validated(Request $request, ?Model $record = null): array
    {
        $data = parent::validated($request, $record);
        $scores = [];

        foreach ($data as $key => $value) {
            if (str_starts_with($key, 'score_')) {
                $scores[substr($key, 6)] = $value === null ? null : (float) $value;
                unset($data[$key]);
            }
        }

        $data['scores'] = $scores;
        $data['order'] ??= 0;

        return $data;
    }
}
