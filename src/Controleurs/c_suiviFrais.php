<?php

/**
 * Contrôleur de suivi du paiement des fiches de frais (comptable)
 *
 * PHP Version 8
 *
 * @category  PPE
 * @package   GSB
 * @author    Lukas Godayol-Bonay
 * @copyright 2026 Réseau CERTA
 * @license   Réseau CERTA
 * @version   GIT: <0>
 */

use Outils\Utilitaires;

if (!Utilitaires::estConnecteComptable()) {
    Utilitaires::ajouterErreur('Accès réservé aux comptables.');
    include PATH_VIEWS . 'v_erreurs.php';
} else {
    $action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if (empty($action)) {
        $action = 'listeFiches';
    }

    $toutCocher = filter_input(INPUT_GET, 'toutCocher', FILTER_SANITIZE_FULL_SPECIAL_CHARS) === '1';
    $toutCocherMP = filter_input(INPUT_GET, 'toutCocherMP', FILTER_SANITIZE_FULL_SPECIAL_CHARS) === '1';

    if ($action === 'mettreEnPaiement' || $action === 'rembourserFiches') {
        $nouvelEtat = ($action === 'mettreEnPaiement') ? 'MP' : 'RB';
        $fichesSelectionnees = filter_input(INPUT_POST, 'fiches', FILTER_DEFAULT, FILTER_FORCE_ARRAY);
        if (is_array($fichesSelectionnees) && !empty($fichesSelectionnees)) {
            $nbModifiees = 0;
            foreach ($fichesSelectionnees as $uneFiche) {
                $parties = explode('|', $uneFiche, 2);
                if (count($parties) === 2 && $parties[0] !== '' && $parties[1] !== '') {
                    $pdo->majEtatFicheFrais($parties[0], $parties[1], $nouvelEtat);
                    $nbModifiees++;
                }
            }
            if ($nouvelEtat === 'MP') {
                $msg = ($nbModifiees > 1)
                    ? $nbModifiees . ' fiches de frais ont été mises en paiement.'
                    : 'La fiche de frais a été mise en paiement.';
            } else {
                $msg = ($nbModifiees > 1)
                    ? $nbModifiees . ' fiches de frais ont été marquées comme remboursées.'
                    : 'La fiche de frais a été marquée comme remboursée.';
            }
            if ($nbModifiees > 0) {
                Utilitaires::ajouterMessage($msg);
            }
        } else {
            Utilitaires::ajouterErreur('Veuillez cocher au moins une fiche de frais.');
        }
    }

    $ficheDetailExiste = false;
    $lesFraisForfait = array();
    $lesFraisHorsForfait = array();
    $lesInfosFicheFrais = array();
    $montantTotal = 0;

    if ($action === 'voirDetail') {
        $idVisiteurSelectionne = filter_input(INPUT_GET, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $leMois = filter_input(INPUT_GET, 'listMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        if ($idVisiteurSelectionne && $leMois) {
            $lesInfosFicheFrais = $pdo->getLesInfosFicheFrais($idVisiteurSelectionne, $leMois);
            if (is_array($lesInfosFicheFrais) && in_array($lesInfosFicheFrais['idEtat'], array('VA', 'MP'))) {
                $ficheDetailExiste = true;
                $lesFraisForfait = $pdo->getLesFraisForfait($idVisiteurSelectionne, $leMois);
                $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($idVisiteurSelectionne, $leMois);
                $numAnnee = substr($leMois, 0, 4);
                $numMois = substr($leMois, 4, 2);
                $libEtat = $lesInfosFicheFrais['libEtat'];
                $nbJustificatifs = $lesInfosFicheFrais['nbJustificatifs'];
                $dateModif = Utilitaires::dateAnglaisVersFrancais($lesInfosFicheFrais['dateModif']);
                $montantTotal = $pdo->calculerMontantTotal($idVisiteurSelectionne, $leMois);
            }
        }
    }

    $lesFichesValidees = $pdo->getLesFichesParEtat('VA');
    $lesFichesMisesEnPaiement = $pdo->getLesFichesParEtat('MP');

    require PATH_VIEWS . 'v_suiviFrais.php';
}
