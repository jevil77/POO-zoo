<?php

class Zoo {
    private array $animals = [];

    public function addAnimal (Animal $animal){
         $this->animals[] = $animal;
    }

    public function getAnimals(){
        return $this->animals;
    }






}