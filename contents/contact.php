<?php

require_once __DIR__ . "/../src/File.php";
require_once __DIR__ . "/../src/ParseTemplate.php";
require_once __DIR__ . "/../src/DataTemplate.php";
require_once __DIR__ . "/../src/Response.php";

$dataTemplate = new DataTemplate();
$dataTemplate->addData("title", "Contact");
$dataTemplate->addData("header", "Get in Touch with 3DPrinted and ask questions!");
$dataTemplate->addData("email", "mail.3dprinted.example");

$parseTemplate = new ParseTemplate($dataTemplate->getTemplateBasedOnTitle());
$response = new Response($parseTemplate->parse($dataTemplate));
$response->send();