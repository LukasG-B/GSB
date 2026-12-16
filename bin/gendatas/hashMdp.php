<?php

/**
 * Script de migration des mots de passe vers password_hash()
 *
 * PHP Version 8
 *
 * @category  PPE
 * @package   GSB
 * @author    Lukas Godayol-Bonay
 * @copyright 2026 Réseau CERTA
 * @license   Réseau CERTA
 * @version   GIT: <0>
 * @link      http://www.reseaucerta.org Contexte « Laboratoire GSB »
 */

require_once __DIR__ . '/../../config/bdd.php';

$pdo = new PDO(DB_DSN, DB_USER, DB_PWD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->query('SET CHARACTER SET utf8');

$tables = array('visiteur', 'comptable');

foreach ($tables as $table) {
    $pdo->exec('ALTER TABLE ' . $table . ' MODIFY mdp VARCHAR(255) DEFAULT NULL');

    $selectStmt = $pdo->query('SELECT id, mdp FROM ' . $table);
    $updateStmt = $pdo->prepare('UPDATE ' . $table . ' SET mdp = :hashMdp WHERE id = :unId');

    $nbHaches = 0;
    $nbIgnores = 0;

    while ($ligne = $selectStmt->fetch(PDO::FETCH_ASSOC)) {
        $mdpActuel = (string) $ligne['mdp'];
        $info = password_get_info($mdpActuel);

        if ($info['algo'] !== null) {
            $nbIgnores++;
            continue;
        }

        $hashMdp = password_hash($mdpActuel, PASSWORD_DEFAULT);
        $updateStmt->bindValue(':hashMdp', $hashMdp, PDO::PARAM_STR);
        $updateStmt->bindValue(':unId', $ligne['id'], PDO::PARAM_STR);
        $updateStmt->execute();
        $nbHaches++;
    }

    echo $table . ' : ' . $nbHaches . ' mot(s) de passe haché(s), ' . $nbIgnores . ' déjà haché(s).' . PHP_EOL;
}
