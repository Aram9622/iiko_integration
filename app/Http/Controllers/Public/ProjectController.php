<?php

namespace App\Http\Controllers\Public;

use App\Helpers\ResponseHelper;
use App\Http\Resources\Public\MenuResource;
use App\Http\Resources\Public\OrderResource;
use App\Http\Resources\Public\TableResource;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Order\Public\OrderCreateRequest;
use App\Http\Requests\Order\Public\OrderPayRequest;
use App\Http\Requests\OrderDishe\Public\OrderDisheRequest;
use App\Http\Requests\TableAlert\Public\TableAlertCreateRequest;
use App\Http\Resources\Public\ProjectResource;
use App\Models\Dishe;
use App\Models\Menu;
use App\Models\Table;
use App\Presenters\OrderPayPresenter;
use App\Services\PaymentService;
use Illuminate\Support\Facades\DB;

class ProjectController extends BaseController
{
    private $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function showProject(Table $table) {
        $project = $table->project;

        $project->load([
            'settings',
            'menus' => function($query) {
                return $query->active()->whereHas('activeCategoriesWithDishes');
            }
        ]);

        return new ProjectResource($project);
    }

    public function showTable(Table $table) {
        $table->load(['currentOrder']);

        return $this->baseJson(data: new TableResource($table));
    }

    public function showOrder(Table $table)
    {
        $table->load('currentOrder');

        abort_if(!$table->currentOrder, 404);

        return new OrderResource($table->currentOrder);
    }

    public function showMenu(Table $table, Menu $menu) {
        $menu->load('activeCategoriesWithDishes.activeDishes');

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
    
            collect($request->get('dishes'))->each(function ($dishe) use ($order) {
                repeatCallback($dishe['quantity'], function() use($order, $dishe) {
                    $order->dishes()->attach($dishe['id'], [
                        'comment' => $dishe['comment'] ?? null,
                        'price' => Dishe::find($dishe['id'])->price,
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

    public function addDishes(OrderDisheRequest $request, Table $table)
    {
        $table->load('currentOrder');
        $order = $table->currentOrder;

        collect($request->get('dishes'))->each(function ($dishe) use ($order) {
            repeatCallback($dishe['quantity'], function() use($order, $dishe) {
                $order->dishes()->attach($dishe['id'], [
                    'comment' => $dishe['comment'] ?? null,
                    'price' => Dishe::find($dishe['id'])->price,
                ]);
            });
        });

        event(new \App\Events\OrderUpdatedEvent($order));

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.update.success')));
    }
    
    public function payOrder(OrderPayRequest $request, Table $table)
    {
        $table->load('currentOrder');

        $b2pOrder = $this->paymentService->registerOrder((new OrderPayPresenter($table))->format());

        return redirect($this->paymentService->createPaymentUrl([
            # required
            'sector' => $table->project->settings->sector,
            'id' => (string) $b2pOrder->id, # без приведения типа не работает
            'signature' => b2pSignature($table->project->settings->signature, [$table->project->settings->sector, (string) $b2pOrder->id])
        ]));
    }
}
