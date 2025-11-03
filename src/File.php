<?php

class File {
    private $path;

    public function __construct(string $path) {
        $this->path = $path;
    }

    public function getContent(): string|Exception {
        if (!file_exists($this->path)) {
            throw new Exception("File not found");
        }
        return file_get_contents($this->path);
    }
}