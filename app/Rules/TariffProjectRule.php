<?php

namespace App\Rules;

use App\Models\Project;
use App\Models\Tariff;
use Illuminate\Contracts\Validation\InvokableRule;

class TariffProjectRule implements InvokableRule
{
    private Project $project;
    private Tariff $tariff;

    public function __construct (Project $project, Tariff $tariff) {
        $this->project = $project;
        $this->tariff = $tariff;
    }

    public function __invoke($attribute, $value, $fail)
    {
        $currentTariff = $this->project->currentTariff;

        if ($currentTariff?->tariff->id === $this->tariff->id) {
            # проверка, что аналогичный тариф уже подключен
            return $fail(__('tariffs.messages.already_exists'));
        }

        if (!$this->tariff->isActive()) {
            return $fail(__('Данный тариф отключен в настройках системы'));
        }

        if ($this->tariff->isDynamicTariff()) {
            if (!$this->project->hasTariffRequest()) {
                return $fail(__('Заявка на переход не была создана'));
            }
    
            if (!$this->project->settings->isVerifyB2pFields()) {
                return $fail(__('Нужно заполнить поля по эквайрингу'));
            }

            if (!$this->project->currentTariffRequest?->isContracted()) {
                return $fail(__('Договор еще не подписан'));
            }
        }
    }
}
