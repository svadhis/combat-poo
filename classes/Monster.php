<?php

class Monster {
  private $name;
  private $healthPoints;

  function __construct($name, $healthPoints = 100)
  {
    $this->setName($name);
    $this->setHealthPoints($healthPoints);
  }

  function getName()
  {
    return $this->name;
  }

  function setName($name)
  {
    $this->name = $name;
  }

  function getHealthPoints()
  {
    return $this->healthPoints;
  }

  function setHealthPoints($healthPoints)
  {
    $this->healthPoints = $healthPoints;
  }

  function isAlive() {
    return $this->getHealthPoints() > 0;
  }

  function hit($hero)
  {
    // Récupérer les points de vie du héros
    $heroHealth = $hero->getHealthPoints();

    // Définir un chiffre random entre 0 et 50
    $hit = rand(0, 50);

    // Retirer les points de vie du héros
    $hero->setHealthPoints($heroHealth - $hit);

    // Retourner un log de l'action passée
    return "{$this->getName()} a mis $hit dégats à {$hero->getName()}";
  }
}