<?php

/**
 * Migration de la base de données pour la gestion des véhicules et du barème kilométrique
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

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS vehicule ('
    . 'id char(4) NOT NULL, '
    . 'libelle varchar(40) NOT NULL, '
    . 'montant decimal(5,3) NOT NULL, '
    . 'PRIMARY KEY (id)'
    . ') ENGINE=InnoDB'
);

$vehicules = array(
    array('4CVD', 'Véhicule 4CV Diesel', '0.529'),
    array('56CD', 'Véhicule 5/6CV Diesel', '0.606'),
    array('4CVE', 'Véhicule 4CV Essence', '0.636'),
    array('56CE', 'Véhicule 5/6CV Essence', '0.665'),
);

$stmtInsert = $pdo->prepare(
    'INSERT INTO vehicule (id, libelle, montant) VALUES (:id, :libelle, :montant) '
    . 'ON DUPLICATE KEY UPDATE libelle = VALUES(libelle), montant = VALUES(montant)'
);
foreach ($vehicules as $vehicule) {
    $stmtInsert->execute(array(
        ':id' => $vehicule[0],
        ':libelle' => $vehicule[1],
        ':montant' => $vehicule[2],
    ));
}

$colExists = $pdo->query("SHOW COLUMNS FROM visiteur LIKE 'idvehicule'")->fetch();
if (!$colExists) {
    $pdo->exec("ALTER TABLE visiteur ADD COLUMN idvehicule char(4) DEFAULT '4CVD'");
    $pdo->exec("UPDATE visiteur SET idvehicule = '4CVD' WHERE idvehicule IS NULL");
    $pdo->exec(
        'ALTER TABLE visiteur ADD CONSTRAINT fk_visiteur_vehicule '
        . 'FOREIGN KEY (idvehicule) REFERENCES vehicule(id)'
    );
}

echo 'Migration vehicule terminée.' . PHP_EOL;
