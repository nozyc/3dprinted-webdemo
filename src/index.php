<?php 
require_once "File.php";
require_once "ParseTemplate.php";
require_once "DataTemplate.php";
require_once "Response.php";

$page = isset($_GET["site"]) && !empty($_GET["site"]) ? $_GET["site"] : "home";

$pageFile = __DIR__ . "/../contents/" . strtolower($page) . ".php";

if (file_exists($pageFile)) {
    require_once $pageFile;
} else {
    require_once __DIR__ . "/../contents/404.php";
}
