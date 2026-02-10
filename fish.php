<?php

require_once "animal.php";
require_once "interfaces.php";

class fish extends animal implements Swimmable, Eater{
    public function makeSound(){
        return "Blou Blou !<br>";
    }


    public function swim(){
        return $this->nom . " nage paisiblement dans le bassin<br>";
    }

    public function eat(){
        return $this->nom . " mange sa nourriture<br>";
    }

    public function __toString(): string
    {
        return "Je suis un poisson et je m'appelle {$this->name}";
    }
}
