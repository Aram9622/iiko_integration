<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function update(User $user, Order $order)
    {
        $params = request()->collect(['table_id', 'user_id', 'total_person', 'status']);

        if ($user->isEmployee()) {
            # employee нельзя обновлять заказ другого пользователя
            # employee должен назначить заказ сначала на себя
            if (!($user->id === $order?->user_id || $user->id == $params->get('user_id'))) {
                return false;
            }
        }

        if ($user->isAdmin()) {
            # admin может изменять заказы только у себя, у employee или у заказа без исполнителя
            if (!(!$order->user || $order->user?->isEmployee() || $user->id === $order?->user_id)) {
                return false;
            }
        }

        if ($params->hasAny(['table_id', 'user_id', 'total_person'])) {
            return $order->canUpdate();
        }

        if ($params->has('status')) {
            return $order->canUpdate('status');
        }
    }

    public function updateDishes(User $user, Order $order)
    {
        if ($user->isEmployee()) {
            # employee можно обновлять блюда в заказе только у себя
            if (!($user->id === $order->user_id)) {
                return false;
            }
        }

        if ($user->isAdmin()) {
            # admin может изменять блюда в заказе только у себя, у employee или у заказа без исполнителя
            if (!(!$order->user || $order->user?->isEmployee() || $user->id === $order->user_id)) {
                return false;
            }
        }

        return true;
    }

    public function orderReverse(User $user, Order $order)
    {
        # делать возврат ДС по заказу могут только owner/admin
        if (!($user->isAdmin() || $user->isOwner())) {
            return false;
        }

        return $order->canUpdate('reverse');
    }
}
