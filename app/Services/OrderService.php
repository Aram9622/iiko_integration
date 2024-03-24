<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class OrderService
{
  private $paymentService;

  public function __construct(PaymentService $paymentService)
  {
    $this->paymentService = $paymentService;
  }

  public function reverse(Order $order, Collection $dishes = null)
  {
    $dishes = $dishes ?? $order->dishes->whereNull('pivot.paid_back_at');
    $total = $dishes->sum('pivot.price');
    $b2pPrice = b2pPriceFormat($total);

    $params = [
      'sector' => $order->project->settings->sector,
      'id' => $order->b2p_id,
      'amount' => $b2pPrice,
      'currency' => PaymentService::CURRENCY_CODES['RUB'],
      'fiscalData' => [
        'type' => PaymentService::PAYMENT_SIGNS['RETURN_RECEIPT'],
        'items' => collect($dishes)->map(function ($dishe) use ($order) {
          return [
            'itemId' => $dishe->pivot->id,
            'quantity' => $dishe->pivot->quantity,
            'price' => b2pPriceFormat($dishe->pivot->price),
            'tax' => $order->project->settings->tax,
            'text' => Str::limit($dishe->name, 125),
          ];
        }),
        'receiptClose' => [
          'taxationSystem' => $order->project->settings->taxation_system,
          'payments' => collect($dishes)->map(function ($dishe) {
            return [
              'type' => Order::PAYMENT_TYPE_CARD,
              'amount' => b2pPriceFormat($dishe->pivot->price),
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
        return $order->partlyReverted($dishes->pluck('pivot.id')->toArray());
      }

      if ($xml->order_state->__toString() === PaymentService::ORDER_STATES['CANCELED']) {
        return $order->reverted();
      }
    }
  }
}