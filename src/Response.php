<?php

class Response {
    private mixed $content;
    private int $code;
    private array $headers;

    public function __construct(mixed $content, int $code=200, array $headers=[]) {
        $this->content = $content;
        $this->code = $code;
        $this->headers = $headers;
    }
    public function send(): void {
        http_response_code($this->code);
        echo $this->content;
    }
}