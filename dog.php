<?php
require_once "animal.php";
require_once "interfaces.php";

class dog extends animal implements Walkable, Eater{
    public function makeSound(){
        return " aboie Wouaf wouaf ! <br>";
    }


    public function walk(){
        return $this->nom . " court après la balle<br> ";
    }

    public function eat(){
        return $this->nom . " mange ses croquettes et reçoit des friandises<br> ";
    }

    public function __toString(): string
    {
        return "Je suis un chien et je m'appelle {$this->name}";
    }
}


