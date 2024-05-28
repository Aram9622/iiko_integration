<?php

namespace App\Rules;

use App\Models\Project;
use Illuminate\Contracts\Validation\InvokableRule;

class UserAssigneeToOrderRule implements InvokableRule
{
    private Project $project;

    public function __construct (Project $project)
    {
        $this->project = $project;
    }

    public function __invoke($attribute, $value, $fail)
    {
        # @owner - может назначать заказ на всех и на себя
        # @admin - может назначать на employee и на себя
        # @employee - может назначать на себя

        # привязан ли назначаемый сотрудник к проекту (есть связь в таблице project_user)
        $user = $this->project->users()->firstWhere('users.id', $value);

        if (auth()->user()->isOwner()) {
            # если не на себя или нет связанных пользователей (@admin или @employee)
            if (!(auth()->id() == $value || $user)) {
                return $fail('Пользователь не принадлежит проекту');
            }
        } else if (auth()->user()->isAdmin()) {
            # если не на себя или не на сотрудника в роли пользователя от @employee
            if (!(auth()->id() === $user?->id || $user?->isEmployee())) {
                return $fail('Можно назначать на себя, либо на сотрудника');
            }
        } else if (auth()->user()->isEmployee()) {
            # если не на себя
            if (!(auth()->id() === $user?->id)) {
                return $fail('Можно назначать только на себя');
            }
        }
    }
}
