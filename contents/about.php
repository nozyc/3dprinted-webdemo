<?php

require_once __DIR__ . "/../src/File.php";
require_once __DIR__ . "/../src/ParseTemplate.php";
require_once __DIR__ . "/../src/DataTemplate.php";
require_once __DIR__ . "/../src/Response.php";

$dataTemplate = new DataTemplate();
$dataTemplate->addData("title", "About");
$dataTemplate->addData("header", "Who we are?");
$dataTemplate->addData("content", "lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.");

$parseTemplate = new ParseTemplate($dataTemplate->getTemplateBasedOnTitle());
$response = new Response($parseTemplate->parse($dataTemplate));
$response->send();