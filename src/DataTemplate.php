<?php

class DataTemplate implements Iterator {
    private array $data;



    public function __construct(array $data = []) {
        $this->data = $data;
    }

    public function addData(string $key, string $value) {
        $this->data[$key] = $value;
    }
    
    public function current(): mixed {
        return current($this->data);
    }

    public function key(): mixed {
        return key($this->data);
    }

    public function next(): void {
        next($this->data);
    }

    public function rewind(): void {
        reset($this->data);
    }

    public function valid(): bool {
        return current($this->data) !== false;
    }

    public function getTemplateBasedOnTitle(): File {
        require_once "File.php";

        if (!isset($this->data['title'])) {
            throw new Exception("Title not set in DataTemplate");
        }

        $title = strtolower($this->data['title']);
        $templatePath = "../templates/{$title}.html";

        return new File($templatePath);
    }
}