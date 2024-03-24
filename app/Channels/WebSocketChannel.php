<?php

namespace App\Channels;

use App\Services\WebSocketNotification;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

/**
 * Class WebSocketChannel
 * @package App\Broadcasting
 */
class WebSocketChannel
{
  /**
   * @var WebSocketNotification
   */
  private $webSocketNotification;

  /**
   * WebSocketChannel constructor.
   *
   * @param WebSocketNotification $webSocketNotification
   */
  public function __construct(WebSocketNotification $webSocketNotification)
  {
    $this->webSocketNotification = $webSocketNotification;
  }

  /**
   * @param $notifiable
   * @param Notification $notification
   *
   * @throws \Exception
   */
  public function send($notifiable, Notification $notification)
  {
    $message = $notification->toWebSocket($notifiable);

    try {
      $this->webSocketNotification->send('', $notification->getSid($notifiable), ['data' => $message]);
    } catch (\Exception $exception) {
      Log::error('WebSocketChannel Error-> '.$exception->getMessage());
    }
  }
}
