<?php

require_once "animal.php";
require_once "interfaces.php";

class eagle extends animal implements flyable, Eater{
    public function makeSound(){
        return "Criiiiiii !<br>";
    }


    public function fly(){
        return $this->nom . " vole et cherche à cibler une proie<br>";
    }

    public function eat(){
        return $this->nom . " ";
    }

    public function __toString(): string
    {
        return "Je suis un aigle et je m'appelle {$this->name}";
    }
}
