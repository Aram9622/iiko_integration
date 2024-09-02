<?php

namespace App\Http\Controllers\Public;

use App\Helpers\ResponseHelper;
use App\Http\Requests\Order\Public\ProjectPointOrderCreateRequest;
use App\Http\Requests\Order\Public\ProjectPointOrderPayRequest;
use App\Http\Resources\Public\MenuResource;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Public\OrderResource;
use App\Http\Resources\Public\ProjectResource;
use App\Models\DisheSize;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Project;
use App\Presenters\OrderPayPresenter;
use App\Services\PaymentService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ProjectPointController extends BaseController
{
    public function showProject(Project $project)
    {
        $project->load([
            'settings',
            'menus' => function ($query) {
                return $query->active()->whereHas('activeCategoriesWithDishes');
            }
        ]);

        return new ProjectResource($project);
    }

    public function showMenu(Project $project, Menu $menu)
    {
        $menu->load('activeCategoriesWithDishes.activeDishes.activeSizes');

        abort_if($menu->activeCategoriesWithDishes->isEmpty(), 404);

        return $this->baseJson(data: new MenuResource($menu));
    }

    public function showOrder(Project $project, Order $order)
    {
        $order->load('details.disheSize.dishe');

        return new OrderResource($order);
    }

    public function createOrder(ProjectPointOrderCreateRequest $request, Project $project)
    {
        $order = DB::transaction(function () use ($request, $project)
        {
            $order = $project->orders()->create();

            collect($request->get('dishe_sizes'))->each(function ($disheSize) use ($order) {
                repeatCallback($disheSize['quantity'], function () use ($order, $disheSize) {
                    $order->details()->create([
                        'dishe_size_id' => $disheSize['id'],
                        'comment' => Arr::get($disheSize, 'comment'),
                        'amount' => DisheSize::find($disheSize['id'])->price,
                    ]);
                });
            });

            return $order;
        });

        # уведомление для обновления списка заказов
        $project->notify(new \App\Notifications\Websocket\Admin\ProjectOrderCreationNotification());

        return $this->baseJson(
            message: ResponseHelper::success(__('orders.messages.created')),
            data: new OrderResource($order),
            status: 201
        );
    }

    public function payOrder(
        ProjectPointOrderPayRequest $request,
        PaymentService $paymentService,
        Project $project,
        Order $order
    )
    {
        $amount = $order->details->sum('amount');

        $payment = $order->payments()->create([
            'amount' => $amount,
            'method' => Payment::PAYMENT_METHOD_CARD,
        ]);

        $payment->orderDetails()->attach($order->details()->get());

        $b2pOrder = $paymentService->registerOrder((new OrderPayPresenter($payment))->format());

        return redirect($paymentService->createPaymentUrl([
            # required
            'sector' => $project->settings->sector,
            'id' => (string) $b2pOrder->id, # без приведения типа не работает
            'signature' => b2pSignature($project->settings->signature, [$project->settings->sector, (string) $b2pOrder->id])
        ]));
    }
}
