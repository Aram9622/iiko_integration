<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\BaseController;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Services\PaymentService;
use DB;
use Illuminate\Support\Arr;

class WebHooksController extends BaseController
{
    public function b2pStatus()
    {
        $xml = simplexml_load_string(request()->getContent());

        // Log::debug('b2pStatus', $xml);

        if ($xml->order_state->__toString() === PaymentService::ORDER_STATES['COMPLETED'])
        {
            $params = (array) $xml;
            # unset($params['signature']);

            $payment = Payment::with('order.project.settings')
                ->findOrFail($xml->reference);

            if ($payment->isPaid()) {
                return response('ok', 200)->header('Content-Type', 'text/plain');
            }

            # проверяем подпись
            if ($xml->signature->__toString() !== b2pSignature($payment->order->project->settings?->signature, array_values(Arr::except($params, ['signature'])))) {
                return [];
            }

            # проверяем статус заказа
            if ($payment->order->status !== Order::WORK) {
                return [];
            }

            $payment->status = Payment::PAID;
            $payment->method = Payment::PAYMENT_METHOD_CARD;
            $payment->b2p_id = $xml->order_id;
            $payment->paid_at = now();

            DB::transaction(function() use ($payment)
            {
                $payment->saveOrFail();

                $payment->orderDetails()->update(['status' => OrderDetail::PAID]);

                if ($payment->isFullType() || $payment->order->details()->unpaid()->notReverted()->doesntExist()) {
                    $payment->order->status = Order::PAID;
                }

                $payment->order->saveOrFail();
            });

            return response('ok', 200)->header('Content-Type', 'text/plain');
        }
    }
}
