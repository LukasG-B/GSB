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
               
        
        case 'afficherFraisVisiteur':
            $idVisiteurSelectionne = filter_input(INPUT_GET, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $lemois= filter_input(INPUT_GET, 'listMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $lesMois = $pdo->getLesMoisDispo($idVisiteurSelectionne);/*à faire*/
            $moisASelectionner=$lemois;
            $lesFraisHorsForfait=$pdo->getLesFraisHorsForfait($idVisiteurSelectionne, $lemois);
            $lesFraisForfait=$pdo->getLesFraisForfait($idVisiteurSelectionne, $lemois);
            $lesInfosFicheFrais= $pdo->getLesInfosFichesFrais($idVisiteurSelectionne,$lemois);
            $numAnnee=substr($lemois,0,4);
            $numMois=substr($lemois,4,2);
            $libEtat= $lesInfosFicheFrais['libEtat'];
            $montantValide= $lesInfosFicheFrais['montantValide'];
            $nbJustificatifs=$lesInfosFicheFrais['nbjustificatifs'];
            $dateModif= Utilitaires::dateAnglaisVersFrancais($lesInfosFicheFrais['dateModif']);
            require PATH_VIEWS . 'v_listeFraisCompatble.php';
            break;
    }
            