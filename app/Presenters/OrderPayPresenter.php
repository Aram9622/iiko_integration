<?php

namespace App\Presenters;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Project;
use App\Services\PaymentService;
use Illuminate\Support\Str;

class OrderPayPresenter
{
    public function __construct(
        protected Payment $payment
    ) {}

    public function format(): array
    {
        $totalPrice = toUnitCurrency($this->payment->amount);

        return [
            # required
            'sector' => $this->project()->settings->sector,
            'currency' => PaymentService::CURRENCY_CODES['RUB'],
            'amount' => $totalPrice,
            'description' => "Заказ №{$this->order()->id} (платеж №{$this->payment->id})",
            # optional
            'reference' => $this->payment->id,
            // TODO: добавить в url id заказа
            'url' => $this->getStatusUrl('success'),
            'failurl' => $this->getStatusUrl('error'),
            'fiscalData' => $this->getFiscalData(),
            'signature' => b2pSignature(
                $this->project()->settings->signature,
                [
                    $this->project()->settings->sector,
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
            'items' => collect($this->order()->details)->map(function ($detail) {
                return [
                    'itemId' => $detail->id,
                    'quantity' => $detail->quantity,
                    'price' => toUnitCurrency($detail->amount),
                    'tax' => $this->project()->settings->tax,
                    'text' => Str::limit($detail->disheSize->dishe->name, 125),
                ];
            }),
            'receiptClose' => [
                'taxationSystem' => $this->project()->settings->taxation_system,
                'payments' => collect($this->order()->details)->map(function ($detail) {
                    return [
                        'type' => Payment::PAYMENT_METHOD_CARD,
                        'amount' => toUnitCurrency($detail->amount),
                    ];
                }),
            ],
        ]);
    }

    protected function getStatusUrl(string $status): string
    {
        $appUrl = config('app.url');

        if ($this->project()->isCafeType()) {
            return "{$appUrl}/qr/{$this->order()->table->uuid}/order/status?status={$status}";
        }

        return "{$appUrl}/{$this->project()->alias}/order/status?id={$this->order()->id}&status={$status}";
    }

    protected function order(): Order
    {
        return $this->payment->order;
    }

    protected function project(): Project
    {
        return $this->payment->order->project;
    }
}
