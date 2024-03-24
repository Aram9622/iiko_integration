<?php
namespace App\Services;

use GuzzleHttp\Client;

/**
 * Class WebSocketNotification
 * @package App\Services\Notification
 */
class WebSocketNotification
{

    /**
     * @var string
     */
    private $host;//websocket host
    /**
     * @var string
     */
    private $endPoint;

    /**
     * WebSocketNotification constructor.
     *
     * @param string $host
     * @param string $endPoint
     */
    public function __construct($host, $endPoint)
    {
        $this->host = $host;
        $this->endPoint = ($endPoint && $host) ? $this->host.$endPoint : $this->host.'/api/socket-io/emit';
    }


    /**
     * @param string $from
     * @param string $to
     * @param array $arData
     *
     * @return bool
     * @throws \Exception
     */
    public function send(string $from, string $to, array $arData = []): bool
    {
        $client = new Client();

        if (!isset($to) || empty($to)) {
            throw new \Exception("The receiver is required");
        }

        $post = $client->post(
            $this->endPoint,
            [
                'json' => array_merge(
                    [
                        'sid' => $to,
                    ],
                    $arData
                ),
            ]
        );

        return $post->getStatusCode() === 200;
    }
}
