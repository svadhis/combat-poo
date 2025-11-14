<?php

include_once __DIR__ . '/config/autoload.php';
require_once __DIR__ . '/config/db.php';

$heroesManager = new HeroesManager($db);
$fightManager = new FightManager();

// recuperer mon heros
$hero = $heroesManager->find($_POST['heroid']);

// créer un monstre
$monster = $fightManager->createMonster();

// appeler fight avec le heros et le monstre
$actions = $fightManager->fight($hero, $monster);

// update la base de données avec le heros a jour
$heroesManager->update($hero);

foreach ($actions as $action) { ?>

<p><?= $action ?></p>

 <?php }