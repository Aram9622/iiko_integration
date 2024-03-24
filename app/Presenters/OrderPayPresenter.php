<?php

namespace App\Presenters;

use App\Models\Order;
use App\Models\Table;
use App\Services\PaymentService;
use Illuminate\Support\Str;

class OrderPayPresenter
{
  private $table;

  public function __construct(Table $table)
  {
    $this->table = $table;
  }

  public function format() {
    $appUrl = config('app.url');
    $totalPrice = b2pPriceFormat($this->table->currentOrder->total_price);

    return [
      # required
      'sector' => $this->table->project->settings->sector,
      'currency' => PaymentService::CURRENCY_CODES['RUB'],
      'amount' => $totalPrice,
      'description' => "Заказ №{$this->table->currentOrder->id}",
      # optional
      'reference' => $this->table->currentOrder->id,
      // TODO: добавить в url id заказа
      'url' => "{$appUrl}/qr/{$this->table->uuid}/order/status?status=success",
      'failurl' => "{$appUrl}/qr/{$this->table->uuid}/order/status?status=error",
      'fiscalData' => $this->getFiscalData(),
      'signature' => b2pSignature(
        $this->table->project->settings->signature,
        [
          $this->table->project->settings->sector,
          $totalPrice,
          PaymentService::CURRENCY_CODES['RUB'],
        ]
      ),
    ];
  }

  private function getFiscalData() {
    return json_encode([
      'type' => PaymentService::PAYMENT_SIGNS['RECEIPT'],
      'items' => collect($this->table->currentOrder->dishes)->map(function ($dishe) {
        return [
          'itemId' => $dishe->pivot->id,
          'quantity' => $dishe->pivot->quantity,
          'price' => b2pPriceFormat($dishe->pivot->price),
          'tax' => $this->table->currentOrder->project->settings->tax,
          'text' => Str::limit($dishe->name, 125),
        ];
      }),
      'receiptClose' => [
        'taxationSystem' => $this->table->currentOrder->project->settings->taxation_system,
        'payments' => collect($this->table->currentOrder->dishes)->map(function ($dishe) {
          return [
            'type' => Order::PAYMENT_TYPE_CARD,
            'amount' => b2pPriceFormat($dishe->pivot->price),
          ];
        }),
      ],
    ]);
  }
}