<?php
require_once "Shoe.php";
require_once "ShoeManager.php";

$shoe1 = new Shoe("Adidas", [35, 42, 44], Type::SPORT, "Leather", 20);
$shoe2 = new Shoe("Nike", [36, 40, 41], Type::FORMAL, "Denim", 50);
$shoe3 = new Shoe("Puma", [37, 38, 39], Type::SCHOOL, "Plastic", 30);
$shoe4 = new Shoe("Reebok", [38, 42, 43], Type::SPORT, "Leather", 60);

$manager = new ShoeManager([]);

$manager->addShoe($shoe1);
$manager->addShoe($shoe2);
$manager->addShoe($shoe3);
$manager->addShoe($shoe4);

$cheapestList = $manager->getShoesCheaperThan(40);
$manager->printShoeList($cheapestList);

$shoesByTypeSize = $manager->filterByTypeSize(42, Type::SPORT);
$manager->printShoeList($shoesByTypeSize);
