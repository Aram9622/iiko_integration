<?php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\BaseController;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class WebHooksController extends BaseController
{
  public function b2pStatus()
  {
    $xml = simplexml_load_string(request()->getContent());

    // Log::debug('b2pStatus', $xml);

    if ($xml->order_state->__toString() === PaymentService::ORDER_STATES['COMPLETED']) {
      $params = (array) $xml;
      # unset($params['signature']);
  
      $order = Order::with('project.settings')->findOrFail($xml->reference);

      if ($order->isPaid()) {
        return response('ok', 200)->header('Content-Type', 'text/plain');
      }

      # проверяем подпись
      if ($xml->signature->__toString() === b2pSignature($order->project->settings?->signature, array_values(Arr::except($params, ['signature'])))) {
        if ($order->status === Order::WORK) {
          $order->status = Order::PAID;
          $order->payment_type = Order::PAYMENT_TYPE_CARD;
          $order->b2p_id = $xml->order_id;
          $order->paid_at = now();
          $order->saveOrFail();
  
          return response('ok', 200)->header('Content-Type', 'text/plain');
        }
      }
    }
  }
}
