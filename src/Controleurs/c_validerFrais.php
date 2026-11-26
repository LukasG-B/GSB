<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
use Outils\Utilitaires;

$idVisiteur  = $_SESSION['id'];
 /* $lesVisiteurs =  $pdo->getAllVisiteurs($motscles);à faire*/

$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$recherche=filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

switch ($action){
        case 'validerFrais':
            if($recherche){
                $pdo->getLaRechercheDenom($recherche);
                }
                require PATH_VIEWS . 'v_validerFrais.php';
                break;
}
