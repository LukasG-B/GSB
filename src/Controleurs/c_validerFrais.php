<?php

/**
 * Contrôleur pour la validation des fiches de frais (Rôle Comptable)
 *
 * PHP Version 8
 *
 * @category  PPE
 * @package   GSB
 * @author    Lukas
 * @copyright 2026 Réseau CERTA
 * @license   Réseau CERTA
 * @version   GIT: <0>
 */

use Outils\Utilitaires;

// Sécurité : vérifier que l'utilisateur est bien un comptable
if (!Utilitaires::estConnecteComptable()) {
    Utilitaires::ajouterErreur('Accès réservé aux comptables.');
    include PATH_VIEWS . 'v_erreurs.php';
    return;
}

$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
if (empty($action)) {
    $action = 'validerFrais';
}

// Récupération des paramètres visiteur et mois (GET ou POST)
$idVisiteurSelectionne = filter_input(INPUT_POST, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
if (!$idVisiteurSelectionne) {
    $idVisiteurSelectionne = filter_input(INPUT_GET, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
}

$leMois = filter_input(INPUT_POST, 'listMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
if (!$leMois) {
    $leMois = filter_input(INPUT_GET, 'listMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
}

// Traitement des actions
switch ($action) {
    case 'corrigerFraisForfait':
        $lesFrais = filter_input(INPUT_POST, 'lesFrais', FILTER_DEFAULT, FILTER_FORCE_ARRAY);
        if ($idVisiteurSelectionne && $leMois && is_array($lesFrais)) {
            if (Utilitaires::lesQteFraisValides($lesFrais)) {
                $pdo->majFraisForfait($idVisiteurSelectionne, $leMois, $lesFrais);
                Utilitaires::ajouterMessage('Les éléments forfaitisés ont été mis à jour avec succès.');
            } else {
                Utilitaires::ajouterErreur('Les valeurs des frais forfaitisés doivent être des nombres entiers positifs.');
            }
        }
        break;

    case 'corrigerFraisHorsForfait':
        $idFrais = filter_input(INPUT_POST, 'idFrais', FILTER_SANITIZE_NUMBER_INT);
        $libelleHF = filter_input(INPUT_POST, 'libelleHF', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $dateHF = filter_input(INPUT_POST, 'dateHF', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $montantHF = filter_input(INPUT_POST, 'montantHF', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

        if ($idFrais && $libelleHF !== null && $libelleHF !== '' && $dateHF && $montantHF !== null && $montantHF !== false && $montantHF !== '') {
            Utilitaires::valideInfosFrais($dateHF, $libelleHF, $montantHF);
            if (Utilitaires::nbErreurs() === 0) {
                $pdo->majFraisHorsForfait((int) $idFrais, $libelleHF, $dateHF, (float) $montantHF);
                Utilitaires::ajouterMessage('Le frais hors forfait a été modifié avec succès.');
            }
        } else {
            Utilitaires::ajouterErreur('Tous les champs du frais hors forfait doivent être renseignés.');
        }
        break;

    case 'refuserFraisHorsForfait':
        // Tâche 4 : Marquer le libellé par "REFUSE : " sans le supprimer
        $idFrais = filter_input(INPUT_GET, 'idFrais', FILTER_SANITIZE_NUMBER_INT);
        if ($idFrais) {
            $pdo->refuserFraisHorsForfait((int) $idFrais);
            Utilitaires::ajouterMessage('Le frais hors forfait a été refusé.');
        }
        break;

    case 'validerFiche':
        // Tâche 1 : Enregistrement du nombre de justificatifs, calcul du montant et passage à 'VA'
        $nbJustificatifs = filter_input(INPUT_POST, 'nbJustificatifs', FILTER_SANITIZE_NUMBER_INT);
        if ($idVisiteurSelectionne && $leMois) {
            if ($nbJustificatifs === null || $nbJustificatifs === false || !Utilitaires::estEntierPositif($nbJustificatifs)) {
                Utilitaires::ajouterErreur('Le nombre de justificatifs doit être un nombre entier positif.');
            } else {
                $pdo->majNbJustificatifs($idVisiteurSelectionne, $leMois, (int) $nbJustificatifs);
                $montantTotal = $pdo->calculerMontantTotal($idVisiteurSelectionne, $leMois);
                $pdo->validerFicheFrais($idVisiteurSelectionne, $leMois, $montantTotal);
                Utilitaires::ajouterMessage('La fiche de frais a été validée avec succès ! Montant validé : ' . number_format($montantTotal, 2, ',', ' ') . ' €.');
            }
        }
        break;

    case 'validerFrais':
    case 'selectionnerVisiteur':
    case 'afficherFraisVisiteur':
    default:
        // Consultation / affichage par défaut
        break;
}

// Données nécessaires à l'affichage : Liste des visiteurs
$lesVisiteurs = $pdo->getLesVisiteurs();

// Si aucun visiteur n'est sélectionné, on ne sélectionne personne par défaut
$lesMois = [];
$ficheExiste = false;
$lesFraisForfait = [];
$lesFraisHorsForfait = [];
$lesInfosFicheFrais = [];

if ($idVisiteurSelectionne) {
    $lesMois = $pdo->getLesMoisDisponibles($idVisiteurSelectionne);

    // Si aucun mois sélectionné mais que des mois existent pour ce visiteur, prendre le premier
    if (!$leMois && count($lesMois) > 0) {
        $leMois = $lesMois[0]['mois'];
    }

    if ($leMois) {
        $lesInfosFicheFrais = $pdo->getLesInfosFicheFrais($idVisiteurSelectionne, $leMois);
        if (is_array($lesInfosFicheFrais)) {
            $ficheExiste = true;
            $lesFraisForfait = $pdo->getLesFraisForfait($idVisiteurSelectionne, $leMois);
            $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($idVisiteurSelectionne, $leMois);
            $numAnnee = substr($leMois, 0, 4);
            $numMois = substr($leMois, 4, 2);
            $libEtat = $lesInfosFicheFrais['libEtat'] ?? 'Non défini';
            $idEtat = $lesInfosFicheFrais['idEtat'] ?? '';
            $montantValide = $lesInfosFicheFrais['montantValide'] ?? 0;
            $nbJustificatifs = $lesInfosFicheFrais['nbJustificatifs'] ?? 0;
            $dateModif = isset($lesInfosFicheFrais['dateModif'])
                ? Utilitaires::dateAnglaisVersFrancais($lesInfosFicheFrais['dateModif'])
                : '';
        }
    }
}

require PATH_VIEWS . 'v_validerFrais.php';
