<?php

namespace App\Http\Controllers\Public;

use App\Helpers\ResponseHelper;
use App\Http\Resources\Public\MenuResource;
use App\Http\Resources\Public\OrderResource;
use App\Http\Resources\Public\TableResource;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Order\Public\OrderCreateRequest;
use App\Http\Requests\Order\Public\OrderPayRequest;
use App\Http\Requests\OrderDetail\Public\OrderDetailRequest;
use App\Http\Requests\TableAlert\Public\TableAlertCreateRequest;
use App\Http\Resources\Public\ProjectResource;
use App\Models\DisheSize;
use App\Models\Menu;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Table;
use App\Presenters\OrderPayPresenter;
use App\Services\PaymentService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ProjectController extends BaseController
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function showProject(Table $table)
    {
        $project = $table->project;

        $project->load([
            'settings',
            'menus' => function($query) {
                return $query->active()->whereHas('activeCategoriesWithDishes');
            }
        ]);

        return new ProjectResource($project);
    }

    public function showTable(Table $table)
    {
        $table->load(['currentOrder.details.disheSize.dishe']);

        return $this->baseJson(data: new TableResource($table));
    }

    public function showOrder(Table $table)
    {
        $table->load('currentOrder.details.disheSize.dishe');

        abort_if(!$table->currentOrder, 404);

        return new OrderResource($table->currentOrder);
    }

    public function showMenu(Table $table, Menu $menu)
    {
        $menu->load('activeCategoriesWithDishes.activeDishes.activeSizes');

        abort_if($menu->activeCategoriesWithDishes->isEmpty(), 404);

        return $this->baseJson(data: new MenuResource($menu));
    }

    public function callWaiter(TableAlertCreateRequest $request, Table $table)
    {
        $table->alerts()->create($request->validated());

        return $this->baseJson(message: ResponseHelper::success('Мы оповестили официанта, он скоро подойдет'), status: 201);
    }

    public function cancelWaiter()
    {
        # отмена вызова официанта
    }

    public function createOrder(OrderCreateRequest $request, Table $table)
    {
        DB::transaction(function () use($request, $table) {
            $order = $table->project->orders()->create([
                'table_id' => $table->id,
            ]);

            collect($request->get('dishe_sizes'))->each(function ($disheSize) use ($order) {
                repeatCallback($disheSize['quantity'], function() use($order, $disheSize) {
                    $order->details()->create([
                        'dishe_size_id' => $disheSize['id'],
                        'comment' => Arr::get($disheSize, 'comment'),
                        'amount' => DisheSize::find($disheSize['id'])->price,
                    ]);
                });
            });
        });

        # уведомление для обновления информации о заказе в публичной части
        $table->notify(new \App\Notifications\Websocket\Public\TableOrderCreationNotification());
        # уведомление для обновления списка заказов
        $table->project->notify(new \App\Notifications\Websocket\Admin\ProjectOrderCreationNotification());

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.created')), status: 201);
    }

    public function addDetails(OrderDetailRequest $request, Table $table)
    {
        $table->load('currentOrder');
        $order = $table->currentOrder;

        collect($request->get('dishe_sizes'))->each(function ($disheSize) use ($order) {
            repeatCallback($disheSize['quantity'], function() use($order, $disheSize) {
                $order->details()->create([
                    'dishe_size_id' => $disheSize['id'],
                    'comment' => $disheSize['comment'] ?? null,
                    'amount' => DisheSize::find($disheSize['id'])->price,
                ]);
            });
        });

        event(new \App\Events\OrderUpdatedEvent($order));

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.update.success')));
    }

    public function payOrder(OrderPayRequest $request, Table $table)
    {
        $table->load('currentOrder');

        $type = $request->input('type') ?? Payment::TYPES['FULL'];
        $orderDetailIds = $request->input('order_detail_ids') ?? $table->currentOrder->details()->unpaid()->notReverted()->pluck('id');

        $amount = $table->currentOrder
            ->details
            ->whereIn('id', $orderDetailIds)
            ->sum('amount');

        $payment = $table->currentOrder->payments()->create([
            'type' => $type,
            'amount' => $amount,
            'method' => Payment::PAYMENT_METHOD_CARD,
        ]);

        $payment->orderDetails()->attach($orderDetailIds);

        $b2pOrder = $this->paymentService->registerOrder((new OrderPayPresenter($table, $payment))->format());

        return redirect($this->paymentService->createPaymentUrl([
            # required
            'sector' => $table->project->settings->sector,
            'id' => (string) $b2pOrder->id, # без приведения типа не работает
            'signature' => b2pSignature($table->project->settings->signature, [$table->project->settings->sector, (string) $b2pOrder->id])
        ]));
    }
}
