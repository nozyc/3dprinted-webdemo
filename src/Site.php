<?php
require_once "ToArrayInterface.php";
class Site implements ToArrayInterface {

    private ?int $id = null;
    private ?string $title = null;
    private ?string $content = null;
    private ?string $keyword = null;

    public function __get(string $name): mixed {
        return $this->$name;
    }

    public function __set(string $name, mixed $value): void {
        if ($name == "id" && $this->id !== null) {
            return;
        }
        $this->$name = $value;
    }

    public function toArray(): array {
        return [
            "id" => $this->id,
            "title" => $this->title,
            "keyword" => $this->keyword,
            "content" => $this->content,
        ];
    }
}