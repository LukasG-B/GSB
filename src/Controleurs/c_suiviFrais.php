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

use Outils\PdfFicheFrais;
use Outils\Utilitaires;

if (!Utilitaires::estConnecteComptable()) {
    Utilitaires::ajouterErreur('Accès réservé aux comptables.');
    include PATH_VIEWS . 'v_erreurs.php';
} else {
    $action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if (empty($action)) {
        $action = 'selectionnerMois';
    }

    $rechercheVisiteur = filter_input(INPUT_POST, 'rechercheVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($rechercheVisiteur === null) {
        $rechercheVisiteur = filter_input(INPUT_GET, 'rechercheVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    $rechercheVisiteur = trim((string) $rechercheVisiteur);

    $ancienneRecherche = filter_input(INPUT_POST, 'ancienneRecherche', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $ancienneRecherche = trim((string) $ancienneRecherche);

    $idVisiteurSelectionne = filter_input(INPUT_POST, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($idVisiteurSelectionne === null) {
        $idVisiteurSelectionne = filter_input(INPUT_GET, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    $idVisiteurSelectionne = trim((string) $idVisiteurSelectionne);

    $ancienVisiteur = filter_input(INPUT_POST, 'ancienVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $ancienVisiteur = trim((string) $ancienVisiteur);

    $leMois = filter_input(INPUT_POST, 'listMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($leMois === null) {
        $leMois = filter_input(INPUT_GET, 'listMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    $leMois = trim((string) $leMois);

    $ancienMois = filter_input(INPUT_POST, 'ancienMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $ancienMois = trim((string) $ancienMois);

    $toutCocher = filter_input(INPUT_GET, 'toutCocher', FILTER_SANITIZE_FULL_SPECIAL_CHARS) === '1';
    $toutCocherMP = filter_input(INPUT_GET, 'toutCocherMP', FILTER_SANITIZE_FULL_SPECIAL_CHARS) === '1';

    $detailVisiteur = filter_input(INPUT_GET, 'detailVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $detailVisiteur = trim((string) $detailVisiteur);
    $detailMois = filter_input(INPUT_GET, 'detailMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $detailMois = trim((string) $detailMois);

    switch ($action) {
        case 'afficherFiche':
            if ($leMois !== $ancienMois && $idVisiteurSelectionne === $ancienVisiteur && $rechercheVisiteur === $ancienneRecherche) {
                $idVisiteurSelectionne = '';
                $rechercheVisiteur = '';
            } elseif ($rechercheVisiteur !== $ancienneRecherche) {
                if ($rechercheVisiteur !== '') {
                    $lesVisiteurs = $pdo->getLesVisiteursSuiviPaiement($rechercheVisiteur, $leMois);
                    if (count($lesVisiteurs) === 1) {
                        $idVisiteurSelectionne = $lesVisiteurs[0]['id'];
                    } else {
                        $idVisiteurSelectionne = '';
                    }
                } else {
                    $lesVisiteurs = $pdo->getLesVisiteursSuiviPaiement('', $leMois);
                }
            }
            break;

        case 'mettreEnPaiement':
            $v = filter_input(INPUT_POST, 'detailVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $m = filter_input(INPUT_POST, 'detailMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            if ($v && $m) {
                $pdo->majEtatFicheFrais($v, $m, 'MP');
                PdfFicheFrais::invaliderCache($v, $m);
                $detailVisiteur = $v;
                $detailMois = $m;
                Utilitaires::ajouterMessage('La fiche de frais a été mise en paiement.');
            }
            break;

        case 'rembourserFiche':
            $v = filter_input(INPUT_POST, 'detailVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $m = filter_input(INPUT_POST, 'detailMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            if ($v && $m) {
                $pdo->majEtatFicheFrais($v, $m, 'RB');
                PdfFicheFrais::invaliderCache($v, $m);
                $detailVisiteur = $v;
                $detailMois = $m;
                Utilitaires::ajouterMessage('La fiche de frais a été marquée comme remboursée.');
            }
            break;

        case 'mettreEnPaiementLot':
        case 'rembourserLot':
            $nouvelEtat = ($action === 'mettreEnPaiementLot') ? 'MP' : 'RB';
            $fichesSelectionnees = filter_input(INPUT_POST, 'fiches', FILTER_DEFAULT, FILTER_FORCE_ARRAY);
            if (is_array($fichesSelectionnees) && !empty($fichesSelectionnees)) {
                $nbModifiees = 0;
                foreach ($fichesSelectionnees as $uneFiche) {
                    $parties = explode('|', $uneFiche, 2);
                    if (count($parties) === 2 && $parties[0] !== '' && $parties[1] !== '') {
                        $pdo->majEtatFicheFrais($parties[0], $parties[1], $nouvelEtat);
                        PdfFicheFrais::invaliderCache($parties[0], $parties[1]);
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
            break;

        default:
            break;
    }

    if (!isset($lesVisiteurs)) {
        $lesVisiteurs = $pdo->getLesVisiteursSuiviPaiement($rechercheVisiteur, $leMois);
    }

    $lesMois = $pdo->getLesMoisSuiviPaiement();
    $lesFichesValidees = $pdo->getLesFichesEnAttentePaiement($rechercheVisiteur, $leMois, $idVisiteurSelectionne, 'VA');
    $lesFichesMisesEnPaiement = $pdo->getLesFichesEnAttentePaiement($rechercheVisiteur, $leMois, $idVisiteurSelectionne, 'MP');

    $ficheExiste = false;
    $lesFraisForfait = array();
    $lesFraisHorsForfait = array();
    $lesInfosFicheFrais = array();
    $montantTotal = 0;

    $cibleVisiteur = ($detailVisiteur !== '') ? $detailVisiteur : $idVisiteurSelectionne;
    $cibleMois = ($detailMois !== '') ? $detailMois : $leMois;

    if ($cibleVisiteur !== '' && $cibleMois !== '') {
        $lesInfosFicheFrais = $pdo->getLesInfosFicheFrais($cibleVisiteur, $cibleMois);
        if (is_array($lesInfosFicheFrais) && in_array($lesInfosFicheFrais['idEtat'], array('VA', 'MP', 'RB'))) {
            $ficheExiste = true;
            $lesFraisForfait = $pdo->getLesFraisForfait($cibleVisiteur, $cibleMois);
            $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($cibleVisiteur, $cibleMois);
            $numAnnee = substr($cibleMois, 0, 4);
            $numMois = substr($cibleMois, 4, 2);
            $libEtat = $lesInfosFicheFrais['libEtat'];
            $idEtat = $lesInfosFicheFrais['idEtat'];
            $nbJustificatifs = $lesInfosFicheFrais['nbJustificatifs'];
            $dateModif = Utilitaires::dateAnglaisVersFrancais($lesInfosFicheFrais['dateModif']);
            $montantTotal = $pdo->calculerMontantTotal($cibleVisiteur, $cibleMois);
        }
    }

    require PATH_VIEWS . 'v_suiviFrais.php';
}
