<?php

namespace LitePress\Exceptions;

class Handler
{
    private bool $debug;

    public function __construct(bool $debug = false)
    {
        $this->debug = $debug;
    }

    public function register(): void
    {
        set_error_handler([$this, 'handleError']);
        set_exception_handler([$this, 'handleException']);
    }

    public function handleError(int $level, string $message, string $file, int $line): bool
    {
        if (!(error_reporting() & $level)) return false;

        throw new \ErrorException($message, 0, $level, $file, $line);
    }

    public function handleException(\Throwable $e): void
    {
        $code = $e->getCode();
        if ($code < 400 || $code > 599) $code = 500;

        http_response_code($code);

        if ($this->debug) {
            echo "<h1>Error</h1>";
            echo "<p><strong>Message:</strong> {$e->getMessage()}</p>";
            echo "<p><strong>File:</strong> {$e->getFile()}:{$e->getLine()}</p>";
            echo "<pre>{$e->getTraceAsString()}</pre>";
        } else {
            echo "<h1>500 Server Error</h1>";
            echo "<p>Something went wrong.</p>";
        }

        // log
        $log = date('Y-m-d H:i:s') . " {$e->getMessage()} in {$e->getFile()}:{$e->getLine()}\n";
        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) mkdir($logDir, 0755, true);
        file_put_contents($logDir . '/litecms.log', $log, FILE_APPEND);

        exit(1);
    }
}
