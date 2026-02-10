<?php

abstract class Animal {
 
    protected $nom;

    public function __construct($nom){
        $this->nom = $nom;
    }

    public function getName(){
        return $this->nom;
    }

    abstract public function makeSound();
}


