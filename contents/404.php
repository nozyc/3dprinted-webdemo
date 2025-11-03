<?php

require_once "File.php";
require_once "ParseTemplate.php";
require_once "DataTemplate.php";
require_once "Response.php";

$template = new File(path: "../templates/index.html");
$dataTemplate = new DataTemplate();
$dataTemplate->addData("title", "404 Not Found");
$dataTemplate->addData("content", "The page you are looking for does not exist.");

$parseTemplate = new ParseTemplate($template);
$response = new Response($parseTemplate->parse($dataTemplate));
$response->send();