<?php

namespace App\Services;

use App\Api\ApiInterface;

class PaymentService
{
    # TODO: добавить таблицу для справочников?
    # id, name, type, code, value, active
    const CURRENCY_CODES = [
        'RUB' => 643,
        'EUR' => 978,
        'USD' => 840,
    ];

    const PAYMENT_SIGNS = [
        'RECEIPT' => 1, #  Приход
        'RETURN_RECEIPT' => 2, #  Возврат прихода
        'EXPENSE' => 3, #  Расход
        'RETURN_EXPENSE' => 4, #  Возврат расхода
    ];

    const VAT_RATES = [
        'VAT_20' => 1, # ставка НДС 20%
        'VAT_10' => 2, # ставка НДС 10%
        'VAT_20_120' => 3, # ставка НДС расч. 20/120
        'VAT_10_120' => 4, # ставка НДС расч. 10/120
        'VAT_0' => 5, # ставка НДС 0%
        'NON_VAT' => 6, # НДС не облагается
    ];

    const TAX_SYSTEMS = [
        'GENERAL_DOS' => 0, # Общая, ОСН
        'USN_INCOME' => 1, # Упрощенная доход, УСН доход
        'USN_INCOME_CONSUMPTION' => 2, # Упрощенная доход - расход, УСН доход - расход
        # 'UTII' => 3, # Единый налог на вмененный доход, ЕНВД (отменен в 01.01.2021)
        'UST' => 4, # Единый сельскохозяйственный налог, ЕСН
        'PATENT' => 5, # Патентная система налогообложения, Патент
    ];

    const ORDER_STATES = [
        'REGISTERED' => 'REGISTERED',
        'AUTHORIZED' => 'AUTHORIZED',
        'P2PAUTHORIZED' => 'P2PAUTHORIZED',
        'COMPLETED' => 'COMPLETED',
        'CANCELED' => 'CANCELED',
        'BLOCKED' => 'BLOCKED',
        'EXPIRED' => 'EXPIRED',
    ];

    const OPERATION_STATES = [
        'REGISTERED' => 'REGISTERED',
        'PENDING' => 'PENDING',
        'APPROVED' => 'APPROVED',
        'REJECTED' => 'REJECTED',
        'TIMEOUT' => 'TIMEOUT',
        'ERROR' => 'ERROR',
    ];

    private $api;

    public function __construct(ApiInterface $api)
    {
        $this->api = $api;
    }

    public function registerOrder($params)
    {
        $response = $this->api->request('POST', '/webapi/Register', [
            ...$params,
            # 'signature' => b2pSignature([$params['sector'], $params['amount'], $params['currency']]),
        ]);

        # throw_if(!$response->id, new B2pException('Неизвестная ошибка'));

        return $response;
    }

    public function getOrder($params)
    {
        $response = $this->api->request('GET', '/webapi/Order', $params);
        dd($response);
    }

    public function createPaymentUrl($params)
    {
        return config('app.b2p_api_url') . '/webapi/Purchase?' . http_build_query([
                ...$params,
                # 'signature' => b2pSignature([$params['sector'], $params['id']]),
            ]);
    }

    public function reverse($params)
    {
        return $this->api->request('POST', '/webapi/Reverse', $params);
    }
}
