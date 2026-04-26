<?php

namespace LitePress\Http;

class Response
{
    private int $statusCode;
    private array $headers;
    private mixed $content;
    private string $protocol = 'HTTP/1.1';

    private static array $statusTexts = [
        200 => 'OK',
        201 => 'Created',
        204 => 'No Content',
        301 => 'Moved Permanently',
        302 => 'Found',
        400 => 'Bad Request',
        401 => 'Unauthorized',
        403 => 'Forbidden',
        404 => 'Not Found',
        405 => 'Method Not Allowed',
        422 => 'Unprocessable Entity',
        429 => 'Too Many Requests',
        500 => 'Internal Server Error',
    ];

    public function __construct(mixed $content = '', int $statusCode = 200, array $headers = [])
    {
        $this->content = $content;
        $this->statusCode = $statusCode;
        $this->headers = $headers;
    }

    public static function json(mixed $data, int $status = 200): self
    {
        $response = new self(json_encode($data), $status, ['Content-Type' => 'application/json']);
        return $response;
    }

    public static function html(string $html, int $status = 200): self
    {
        return new self($html, $status, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    public static function plain(string $text, int $status = 200): self
    {
        return new self($text, $status, ['Content-Type' => 'text/plain']);
    }

    public static function redirect(string $url, int $status = 302): self
    {
        return new self('', $status, ['Location' => $url]);
    }

    public static function notFound(string $message = 'Not Found'): self
    {
        return new self($message, 404);
    }

    public static function error(string $message, int $status = 500): self
    {
        return new self($message, $status);
    }

    public function withHeader(string $key, string $value): self
    {
        $this->headers[$key] = $value;
        return $this;
    }

    public function withoutHeader(string $key): self
    {
        unset($this->headers[$key]);
        return $this;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getContent(): mixed
    {
        return $this->content;
    }

    public function send(): void
    {
        // status
        $statusText = self::$statusTexts[$this->statusCode] ?? 'Unknown';
        header("{$this->protocol} {$this->statusCode} {$statusText}");

        // headers
        foreach ($this->headers as $key => $value) {
            header("{$key}: {$value}");
        }

        // body
        if ($this->content !== '' && $this->content !== null) {
            echo $this->content;
        }
    }
}
