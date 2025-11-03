<?php
require_once "File.php";

class ParseTemplate {
    private File $file;
    private ?File $mainTemplate = null;

    public function __construct(File $file, bool $useMainTemplate = true) {
        $this->file = $file;
        if ($useMainTemplate) {
            $this->mainTemplate = new File("../templates/main.html");
        }
    }

    public function parse(Iterator $data): string|Exception {
        $content = $this->file->getContent();
        foreach ($data as $key => $value) {
            $content = str_replace("{{" . $key . "}}", $value, $content);
        }

        if ($this->mainTemplate !== null) {
            $mainContent = $this->mainTemplate->getContent();
            $mainContent = str_replace("{{body}}", $content, $mainContent);

            $data->rewind();
            foreach ($data as $key => $value) {
                $mainContent = str_replace("{{" . $key . "}}", $value, $mainContent);
            }
            return $mainContent;
        }

        return $content;
    }
}