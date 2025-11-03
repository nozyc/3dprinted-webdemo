<?php

require_once __DIR__ . "/../src/File.php";
require_once __DIR__ . "/../src/ParseTemplate.php";
require_once __DIR__ . "/../src/DataTemplate.php";
require_once __DIR__ . "/../src/Response.php";

$dataTemplate = new DataTemplate();
$dataTemplate->addData("title", "Home");
$dataTemplate->addData("header", "Welcome to 3D Printing Hub");
$dataTemplate->addData("content", "Welcome to your ultimate destination for everything 3D printing!");
$dataTemplate->addData("content2", "Whether you're just starting your journey into the fascinating world of additive manufacturing or looking to expand your knowledge, you've come to the right place. Our mission is to help newcomers navigate the exciting landscape of 3D printing technology with easy-to-understand guides, tips, and resources.");
$dataTemplate->addData("content3", "Stay up-to-date with the latest developments in 3D printing technology through our curated news articles. From breakthrough innovations in materials and techniques to industry trends and inspiring success stories, we bring you the most relevant content to keep you informed and inspired.");
$dataTemplate->addData("content4", "Explore our articles section to discover in-depth coverage of 3D printing topics, tutorials for beginners, and the latest news shaping the future of this revolutionary technology. Let's build something amazing together!");

$parseTemplate = new ParseTemplate($dataTemplate->getTemplateBasedOnTitle());
$response = new Response($parseTemplate->parse($dataTemplate));
$response->send();