<?php

require_once "animal.php";
require_once "interfaces.php";

class snake extends animal implements Slide, Eater{
    public function makeSound(){
        return "Psssssss Psssssss !<br>";
    }


    public function slide(){
        return $this->nom . " rampe en ondulant sur le sable<br>";
    }

    public function eat(){
        return $this->nom . " est cruel et mange de petits mammifères<br>";
    }

    public function __toString(): string
    {
        return "Je suis un serpent et je m'appelle {$this->name}";
    }
}
