<?php


class FeedingService {
    public function feed(Eater $animal) { return $animal->eat(); }
}


class MovementService {
    public function moveAnimal($animal){
        if($animal instanceof Walkable) return $animal->walk();
        if($animal instanceof Flyable)  return $animal->fly();
        if($animal instanceof Swimmable) return $animal->swim();
        if($animal instanceof Slide) return $animal->slide();
        return "L'animal ne bouge pas.";
    }

}


class AnimalPresenter {
        public function describe(Animal $animal) {
            return "{$animal->getName()} fait le bruit : {$animal->makeSound()}";
    }

}




class ShowService {

    public function performNumber(Animal $animal){
        $presenter = new AnimalPresenter();
        $movement  = new MovementService();
        $feeder    = new FeedingService();

        echo "Début du numéro avec " . $animal->getName() . " <br>";
        echo $presenter->describe($animal);
        echo $movement->moveAnimal($animal);

        if ($animal instanceof Eater) {
            echo " Le dresseur récompense " . $animal->getName() . "<br>";
            echo $feeder->feed($animal);
        }

        echo "Les spectateurs applaudissent.<br>Fin du spectacle... <br>";
    
    }
}
