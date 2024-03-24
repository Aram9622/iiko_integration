<?php

namespace App\Rules;

use App\Models\Dishe;
use App\Models\Project;
use Illuminate\Contracts\Validation\InvokableRule;

// TODO: не используется

class DisheProjectRule implements InvokableRule
{
    private Project $project;

    public function __construct (Project $project) {
        $this->project = $project;
    }

    public function __invoke($attribute, $value, $fail)
    {
        $exists = Dishe::where('id', $value)->Active()->whereHas('menu', function ($query) {
            return $query->where('project_id', $this->project->id)->Active();
        })->exists();

        if (!$exists) {
            $fail(__('validation.exists'));
        }
    }
}
