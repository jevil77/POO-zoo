<?php

require_once "animal.php";
require_once "interfaces.php";


class cat extends animal implements Walkable, Eater {
    public function makeSound(){
        return "miaule Miaou !<br>";
    }

    public function walk(){
        return "Le chat marche avec élégance<br>";
    }

    public function eat(){
        return $this->nom. " mange ses croquettes<br>";
    }


}



