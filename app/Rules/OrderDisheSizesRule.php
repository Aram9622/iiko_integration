<?php

namespace App\Rules;

use App\Models\DisheSize;
use App\Models\Order;
use App\Models\Project;
use Illuminate\Contracts\Validation\InvokableRule;

class OrderDisheSizesRule implements InvokableRule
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

        $disheSizesRequest = collect($value);

        $disheSizes = DisheSize::query()
            ->whereKey($disheSizesRequest->pluck('id'))
            ->active()
            ->available()
            ->whereHas('dishe', function($query) {
                $query->active()->whereHas('menu', function ($query) {
                    $query->where('project_id', $this->project->id)->active();
                });
            })
            ->get();

        # проверяем, что получено столько же, сколько отправлено
        if ($disheSizesRequest->count() !== $disheSizes->count()) {
            return $fail(__('validation.exists'));
        }

        # индексация по идентификатору
        $quantities = $disheSizesRequest->pluck('quantity', 'id');

        # подсчет суммы блюд
        $totalDishes = $disheSizes->sum(function($disheSize) use ($quantities) {
            return $quantities[$disheSize->id] * $disheSize->price;
        });

        # подсчет общей суммы заказа
        $total = $this->order ? $totalDishes + $this->order->totalPrice : $totalDishes;

        if ($total < $this->orderMinSum || $total > $this->orderMaxSum) {
            return $fail(__('orders.messages.create.total.range', [
                'orderMinSum' => $this->orderMinSum,
                'orderMaxSum' => $this->orderMaxSum,
            ]));
        }
    }
}
