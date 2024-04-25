<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function reverse(Order $order, Collection $details = null)
    {
        $details = $details ?? $order->details->whereNull('paid_back_at');
        $total = $details->sum('amount');
        $b2pPrice = toUnitCurrency($total);

        $params = [
            'sector' => $order->project->settings->sector,
            'id' => $order->b2p_id,
            'amount' => $b2pPrice,
            'currency' => PaymentService::CURRENCY_CODES['RUB'],
            'fiscalData' => [
                'type' => PaymentService::PAYMENT_SIGNS['RETURN_RECEIPT'],
                'items' => collect($details)->map(function ($detail) use ($order) {
                    return [
                        'itemId' => $detail->id,
                        'quantity' => $detail->quantity,
                        'price' => toUnitCurrency($detail->amount),
                        'tax' => $order->project->settings->tax,
                        'text' => Str::limit($detail->disheSize->dishe->name, 125),
                    ];
                }),
                'receiptClose' => [
                    'taxationSystem' => $order->project->settings->taxation_system,
                    'payments' => collect($details)->map(function ($detail) {
                        return [
                            'type' => Payment::PAYMENT_METHOD_CARD,
                            'amount' => toUnitCurrency($detail->amount),
                        ];
                    }),
                ],
            ],
            'signature' => b2pSignature(
                $order->project->settings->signature,
                [
                    $order->project->settings->sector,
                    $order->b2p_id,
                    $b2pPrice,
                    PaymentService::CURRENCY_CODES['RUB'],
                ]
            ),
        ];

        $xml = $this->paymentService->reverse($params);

        if ($xml->state->__toString() === PaymentService::OPERATION_STATES['APPROVED']) {
            if ($xml->order_state->__toString() === PaymentService::ORDER_STATES['COMPLETED']) {
                return $order->partlyReverted($details->pluck('id')->toArray());
            }

            if ($xml->order_state->__toString() === PaymentService::ORDER_STATES['CANCELED']) {
                return $order->reverted();
            }
        }
    }
}
