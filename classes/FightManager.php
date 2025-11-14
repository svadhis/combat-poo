<?php

class FightManager {
  function createMonster() {
    $monster = new Monster('Monstre');

    return $monster;
  }

  function fight($hero, $monster) {
    $actions = [];

    while ($hero->isAlive() && $monster->isAlive()) {
      array_push($actions, $monster->hit($hero));

      if ($hero->isAlive()) {
        array_push($actions, $hero->hit($monster));
      }
    }

    if ($hero->isAlive()) {
      array_push($actions, "{$hero->getName()} a gagné le combat");
    } else {
      array_push($actions, "{$hero->getName()} a été vaincu");
    }

    return $actions;
  }
}