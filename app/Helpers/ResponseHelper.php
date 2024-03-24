<?php
namespace App\Helpers;

class ResponseHelper
{
    public static function getMessage($message, $type) {
      return [
        'type' => $type,
        'text' => $message,
      ];
    }

    public static function success($message) {
        return self::getMessage($message, 'success');
    }

    public static function error($message) {
        return self::getMessage($message, 'error');
    }

    public static function info($message) {
        return self::getMessage($message, 'info');
    }
}
