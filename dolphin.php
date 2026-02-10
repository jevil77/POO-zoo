<?php
require_once "animal.php";
require_once "interfaces.php";

class dolphin extends animal implements Swimmable, Eater{
    public function makeSound(){
        return "Hihiiii !<br>";
    }



    public function swim(){
        return $this->nom . " nage et fait des sauts à la surface de l'eau<br>";
    }

    public function eat(){
        return $this->nom . " attrappe des poissons<br>";
    }

    public function __toString(){
        return "Je suis un dauphin et je m'appelle {$this->name}";
    }


}
