<?php
namespace app\components\messages\Sms;

use app\components\messages\IMessage;
use app\components\curl\CurlFetch;

class Sms implements IMessage {
    private string $baseUrl;
    private readonly string $apiKey;
    private string $url;
    private string $to;
    private string $messageText;

    private CurlFetch $curl;

    public function __construct() {
        $this->apiKey = $_ENV['API_KEY'] ?? '';
        $this->baseUrl = 'https://smspilot.ru/api.php';
    }

    private function buildUrl(bool $isTest = true): void {
        $this->url = $this->baseUrl
            . '?send=' . urlencode($this->messageText)
            . '&to=' . urlencode($this->to)
            . '&apikey=' . urlencode($this->apiKey)
            . '&format=json'
            . ($isTest ? '&test=1' : '');
    }

    public function buildMessage(string $to, string $messageText): void {
        $this->to = $to;
        $this->messageText = $messageText;
    }

    private function sendQuery(): array {
        $this->curl = new CurlFetch($this->url);
        $response = $this->curl->getResponse();
        $statusCode = $this->curl->getStatusCode();
        $error = $this->curl->getError();
        $this->curl->close();

        return [
            'statusCode' => $statusCode,
            'response'   => $response,
            'error'      => $error,
        ];
    }

    public function send(bool $isTest = true): array {
        $this->buildUrl($isTest);
        $result = $this->sendQuery();

        if ($result['statusCode'] === 200 && $result['response']) {
            return [
                'status'  => true,
                'message' => 'успешно',
                'data'    => json_decode($result['response'], true),
            ];
        }

        return [
            'status'  => false,
            'message' => $result['error'] ?: 'Ошибка запроса',
        ];
    }

}
