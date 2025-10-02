<?php
namespace app\components\curl;

class CurlFetch{
    private object $ch;
    private string|bool $response;
    private string $error;
    private int $statusCode;

    public function __construct(private readonly string $url)
    {
        $this->init();
    }

    private function init(): void{
        $this->ch = curl_init($this->url);
        curl_setopt($this->ch, CURLOPT_RETURNTRANSFER, true);
        $this->response = curl_exec($this->ch);
        $this->error = curl_error($this->ch);
        $this->statusCode = curl_getinfo($this->ch, CURLINFO_HTTP_CODE);

    }

    public function close(): void{
        curl_close($this->ch);
    }

    public function getStatusCode(): int{
        return $this->statusCode;
    }

    public function getError(): string{
        return $this->error;
    }

    public function getResponse(): string|bool {
        return $this->response;
    }
}