<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Order\OrderUpdateRequest;
use App\Http\Requests\OrderDishe\OrderDisheRequest;
use App\Models\Project;
use App\Models\Order;

use App\Http\Requests\Order\OrderCreateRequest;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\OrderDishe\OrderDisheReverseRequest;
use App\Http\Resources\OrderResource;
use App\Models\Dishe;
use App\Services\OrderService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class OrderController extends BaseController
{
    private $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function show(Project $project, Order $order)
    {
        $order->load(['dishes', 'user', 'table', 'dishes']);

        return $this->baseJson(data: new OrderResource($order));
    }

    public function create(OrderCreateRequest $request, Project $project)
    {
        DB::transaction(function () use ($request, $project) {
            $order = $project->orders()->create($request->only('table_id'));

            collect($request->get('dishes'))->each(function ($dishe) use ($order) {
                repeatCallback($dishe['quantity'], function() use($order, $dishe) {
                    $order->dishes()->attach($dishe['id'], [
                        'comment' => Arr::get($dishe, 'comment'),
                        'price' => Dishe::find($dishe['id'])->price,
                    ]);
                });
            });
        });
        
        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.created')), status: 201);
    }

    public function getAll(Project $project)
    {
        # Создать OrderGetAllRequest
        # TODO: добавить валидацию для user_id и status
        # добавить валидацию ко всем запросам (page, limit), т. к. если это не numeric = 500 ошибка
        $orders = $project->orders()
            ->when(request('user_id'), function($query, $userId) {
                return $query->ByUserId($userId);
            })
            ->when(request('status'), function($query, $status) {
                return $query->ByStatus($status);
            })
            ->with(['user', 'table', 'dishes'])
            ->orderBy('id', 'desc')
            ->paginate(request('limit', 10));

        return OrderResource::collection($orders);
    }

    public function destroy(Project $project, Order $order)
    {
        $order->delete();

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.deleted')));
    }

    public function update(OrderUpdateRequest $request, Project $project, Order $order)
    {
        $params = $request->validated();

        if ($request->get('status') === Order::PAID) {
            $params['payment_type'] = Order::PAYMENT_TYPE_CASH;
        }

        $order->fill($params);
        $order->saveOrFail();

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.update.success')));
    }

    public function destroyDishes(OrderDisheRequest $request, Project $project, Order $order)
    {
        $order->dishes()->newPivotQuery()->whereIn('id', $request->get('order_dishe_ids'))->delete();

        event(new \App\Events\OrderUpdatedEvent($order));

        // $order->notify(new \App\Notifications\Websocket\Public\OrderDisheUpdateNotification());

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.update.success')));
    }

    public function addDishes(OrderDisheRequest $request, Project $project, Order $order)
    {
        collect($request->get('dishes'))->each(function ($dishe) use ($order) {
            repeatCallback($dishe['quantity'], function() use($order, $dishe) {
                $order->dishes()->attach($dishe['id'], [
                    'comment' => $dishe['comment'] ?? null,
                    'price' => Dishe::find($dishe['id'])->price,
                ]);
            });
        });

        event(new \App\Events\OrderUpdatedEvent($order));

        // $order->notify(new \App\Notifications\Websocket\Public\OrderDisheUpdateNotification());

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.update.success')));
    }

    public function reverseOrder(OrderDisheReverseRequest $request, Project $project, Order $order)
    {
        $orderDisheIds = $request->get('order_dishe_ids');
        $dishes = $order->dishes->whereIn('pivot.id', $orderDisheIds);

        $this->orderService->reverse($order, $dishes);

        if ($order->dishes->whereNull('pivot.paid_back_at')->count() === $dishes->count()) {
            return $this->baseJson(message: ResponseHelper::success(__('orders.messages.reverse.success')));
        }

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.reverse.partly.success')));
    }
}
