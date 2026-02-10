<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spectacle du Zoo</title>

    
    <style>
        body { font-family: 'Courier New' }
        .show-title { color: #2c3e50; }
    </style>

</head>
<body>
    
</body>
</html>



<?php
require_once "animal.php";
require_once "dog.php";
require_once "cat.php";
require_once "dolphin.php";
require_once "eagle.php";
require_once "fish.php";
require_once "eagle.php";
require_once "snake.php";
require_once "interfaces.php";
require_once "zoo.php";
require_once "services.php";



$twix = new dog("Titi");
$dolphin = new dolphin("Flipper");
$cat = new cat("Praline");
$fish = new fish("Blouby");
$eagle = new eagle("Rapass");
$snake = new snake("Serpentin");

//echo $twix->walk();
//echo $twix->makeSound();

$zoo = new Zoo();
$showService = new ShowService();

$zoo->addAnimal(new Dog("Titi"));
$zoo->addAnimal(new Dog("Twix"));
$zoo->addAnimal(new Dolphin("Flip"));
$zoo->addAnimal(new Cat("Minouche"));
$zoo->addAnimal(new Fish("Blouby"));
$zoo->addAnimal(new Eagle("Rapass"));
$zoo->addAnimal(new snake("Serpentin"));

foreach ($zoo->getAnimals() as $animal) {
    $showService->performNumber($animal);
}

$zoo2 = new Zoo();
$showService = new ShowService();

$zoo2->addAnimal(new Dog("Toutou"));
$zoo2->addAnimal(new Dog("Bijou"));
$zoo2->addAnimal(new Cat("Rouky"));

foreach ($zoo2->getAnimals() as $animal) {
    $showService->performNumber($animal);
}



