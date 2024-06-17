<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Order\OrderUpdateRequest;
use App\Http\Requests\OrderDetail\OrderDetailRequest;
use App\Models\DisheSize;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Order;
use App\Http\Requests\Order\OrderCreateRequest;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\BaseController;
use App\Http\Requests\OrderDetail\OrderDetailReverseRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class OrderController extends BaseController
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function show(Project $project, Order $order)
    {
        $order->load([
            'user',
            'table',
            'details.disheSize.dishe',
        ]);

        return $this->baseJson(data: new OrderResource($order));
    }

    public function create(OrderCreateRequest $request, Project $project)
    {
        DB::transaction(function () use ($request, $project)
        {
            $order = $project->orders()->create($request->only('table_id'));
            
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
            ->with(['user', 'table', 'details.disheSize.dishe'])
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
        DB::transaction(function() use ($request, $order)
        {
            if ($request->input('status') === Order::PAID) {
                $order->payments()->create([
                    'amount' => $order->total_price,
                    'method' => Payment::PAYMENT_METHOD_CASH,
                    'paid_at' => now(),
                    'status' => Payment::PAID,
                ]);

                $order->details()->update([
                    'status' => OrderDetail::PAID,
                ]);
            }

            $order->fill($request->validated());
            $order->saveOrFail();
        });

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.update.success')));
    }

    public function destroyDetails(OrderDetailRequest $request, Project $project, Order $order)
    {
        $order->details()
            ->whereKey($request->get('order_detail_ids'))
            ->delete();

        event(new \App\Events\OrderUpdatedEvent($order));

        // $order->notify(new \App\Notifications\Websocket\Public\OrderDisheUpdateNotification());

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.update.success')));
    }

    public function addDetails(OrderDetailRequest $request, Project $project, Order $order)
    {
        collect($request->get('dishe_sizes'))->each(function ($disheSize) use ($order) {
            repeatCallback($disheSize['quantity'], function() use($order, $disheSize) {
                $order->details()->create([
                    'dishe_size_id' => $disheSize['id'],
                    'comment' => $dishe['comment'] ?? null,
                    'amount' => DisheSize::find($disheSize['id'])->price,
                ]);
            });
        });

        event(new \App\Events\OrderUpdatedEvent($order));

        // $order->notify(new \App\Notifications\Websocket\Public\OrderDisheUpdateNotification());

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.update.success')));
    }

    public function reverseOrder(OrderDetailReverseRequest $request, Project $project, Order $order)
    {
        $orderDetailIds = $request->get('order_detail_ids');
        $orderDetails = $order->details->whereIn('id', $orderDetailIds);

        $this->orderService->reverse($order, $orderDetails);

        if ($order->details->whereNull('paid_back_at')->count() === $orderDetails->count()) {
            return $this->baseJson(message: ResponseHelper::success(__('orders.messages.reverse.success')));
        }

        return $this->baseJson(message: ResponseHelper::success(__('orders.messages.reverse.partly.success')));
    }
}
