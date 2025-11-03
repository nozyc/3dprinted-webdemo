<?php

require_once __DIR__ . "/../src/File.php";
require_once __DIR__ . "/../src/ParseTemplate.php";
require_once __DIR__ . "/../src/DataTemplate.php";
require_once __DIR__ . "/../src/Response.php";

$dataTemplate = new DataTemplate();
$dataTemplate->addData("title", "Articles");
$dataTemplate->addData("article1-header", "New Revolutions in 3D Printing Technology");
$dataTemplate->addData("article1-content-peek", "The company has last week released new nozzle production technology that will revolutionize the manufacturing industry. This breakthrough allows for faster printing speeds and higher precision, enabling the creation of complex structures that were previously impossible. Early adopters in the aerospace and medical industries have already reported significant improvements in production efficiency and product quality.");
$dataTemplate->addData("article1-creator", "Jhon Doe");
$dataTemplate->addData("article1-date", "2024-05-01");

$dataTemplate->addData("article2-header", "Complete Beginner's Guide to Starting with 3D Printing");
$dataTemplate->addData("article2-content-peek", "Getting started with 3D printing has never been more accessible. This comprehensive guide walks you through choosing your first printer, understanding different printing technologies like FDM and resin printing, and selecting the right materials for your projects. Learn about essential software tools for slicing, basic maintenance tips, and troubleshooting common issues. Whether you're interested in hobbyist projects, prototyping, or educational purposes, this guide provides everything you need to begin your 3D printing journey with confidence.");
$dataTemplate->addData("article2-creator", "Jane Smith");
$dataTemplate->addData("article2-date", "2024-06-15");

$dataTemplate->addData("article3-header", "Revolutionary Filament Recycling Technology Reduces Waste");
$dataTemplate->addData("article3-content-peek", "A groundbreaking new technology allows 3D printing enthusiasts to recycle failed prints and waste filament into high-quality printing material at home. The innovative system shreds old prints, melts the plastic under controlled conditions, and extrudes new filament with consistent diameter and quality. This advancement not only reduces plastic waste significantly but also cuts printing costs by up to 70%. Environmental studies show that widespread adoption could prevent millions of pounds of plastic from ending up in landfills each year.");
$dataTemplate->addData("article3-creator", "Michael Green");
$dataTemplate->addData("article3-date", "2024-08-22");


$parseTemplate = new ParseTemplate($dataTemplate->getTemplateBasedOnTitle());
$response = new Response($parseTemplate->parse($dataTemplate));
$response->send();