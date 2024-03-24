<?php

namespace App\Rules;

use App\Models\Dishe;
use App\Models\Order;
use App\Models\Project;
use Illuminate\Contracts\Validation\InvokableRule;

class DishesRule implements InvokableRule
{
    private Project $project;
    private ?Order $order;

    private float $orderMinSum;
    private float $orderMaxSum;

    public function __construct (Project $project, Order $order = null) {
        $this->project = $project;
        $this->order = $order;

        $this->orderMinSum = config('app.order_min_sum');
        $this->orderMaxSum = config('app.order_max_sum');
    }

    public function __invoke($attribute, $value, $fail)
    {
        # валидируем приходящие значения
        validator($value, [
            '*.id' => ['required', 'numeric'],
            '*.quantity' => ['required', 'numeric', 'digits_between:1,99'],
            '*.comment' => ['nullable', 'string', 'min:1', 'max:255'],
        ])->validate();

        $dishesRequest = collect($value);

        # получаем блюда по списку идентификаторов
        $dishes = Dishe::ActiveById($dishesRequest->pluck('id'))->whereHas('menu', function ($query) {
            return $query->where('project_id', $this->project->id)->Active();
        })->get();

        # проверяем, что получено столько же, сколько отправлено
        if ($dishesRequest->count() !== $dishes->count()) {
            return $fail(__('validation.exists'));
        }

        # индексация по идентификатору
        $quantityDishes = $dishesRequest->pluck('quantity', 'id');

        # подсчет суммы блюд
        $totalDishes = $dishes->sum(function($dishe) use ($quantityDishes) {
            return $quantityDishes[$dishe->id] * $dishe->price;
        });

        # подсчет общей суммы заказа
        $total = $this->order ? $totalDishes + $this->order->totalPrice : $totalDishes;

        if ($total < $this->orderMinSum || $total > $this->orderMaxSum) {
            // TODO: вынести в lang/ru
            return $fail("Сумма заказа должна быть от {$this->orderMinSum} ₽ до {$this->orderMaxSum} ₽");
        }
    }
}
