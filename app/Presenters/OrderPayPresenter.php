<?php

namespace App\Presenters;

use App\Models\Payment;
use App\Models\Table;
use App\Services\PaymentService;
use Illuminate\Support\Str;

class OrderPayPresenter
{
    public function __construct(
        private Table $table,
        private Payment $payment,
    ) {}

    public function format(): array
    {
        $appUrl = config('app.url');
        $totalPrice = toUnitCurrency($this->payment->amount);

        return [
            # required
            'sector' => $this->table->project->settings->sector,
            'currency' => PaymentService::CURRENCY_CODES['RUB'],
            'amount' => $totalPrice,
            'description' => "Заказ №{$this->table->currentOrder->id} (платеж №{$this->payment->id})",
            # optional
            'reference' => $this->payment->id,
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

    private function getFiscalData(): string
    {
        return json_encode([
            'type' => PaymentService::PAYMENT_SIGNS['RECEIPT'],
            'items' => collect($this->table->currentOrder->details)->map(function ($detail) {
                return [
                    'itemId' => $detail->id,
                    'quantity' => $detail->quantity,
                    'price' => toUnitCurrency($detail->amount),
                    'tax' => $this->table->currentOrder->project->settings->tax,
                    'text' => Str::limit($detail->disheSize->dishe->name, 125),
                ];
            }),
            'receiptClose' => [
                'taxationSystem' => $this->table->currentOrder->project->settings->taxation_system,
                'payments' => collect($this->table->currentOrder->details)->map(function ($detail) {
                    return [
                        'type' => Payment::PAYMENT_METHOD_CARD,
                        'amount' => toUnitCurrency($detail->amount),
                    ];
                }),
            ],
        ]);
    }
}
