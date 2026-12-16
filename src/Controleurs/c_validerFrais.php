<?php

/**
 * Contrôleur de validation des fiches de frais (comptable)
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
        $action = 'validerFrais';
    }

    $rechercheVisiteur = filter_input(INPUT_POST, 'rechercheVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $rechercheVisiteur = trim((string) $rechercheVisiteur);
    $ancienneRecherche = filter_input(INPUT_POST, 'ancienneRecherche', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $ancienneRecherche = trim((string) $ancienneRecherche);

    $idVisiteurSelectionne = filter_input(INPUT_POST, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if (!$idVisiteurSelectionne) {
        $idVisiteurSelectionne = filter_input(INPUT_GET, 'choixVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }

    $ancienVisiteur = filter_input(INPUT_POST, 'ancienVisiteur', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $leMois = filter_input(INPUT_POST, 'listMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if (!$leMois) {
        $leMois = filter_input(INPUT_GET, 'listMois', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    if ($ancienVisiteur && $ancienVisiteur !== $idVisiteurSelectionne) {
        $leMois = '';
    }

    switch ($action) {
        case 'afficherFraisVisiteur':
            if ($rechercheVisiteur !== $ancienneRecherche) {
                if ($rechercheVisiteur !== '') {
                    $lesVisiteurs = $pdo->getLaRechercheDenom($rechercheVisiteur);
                    if (count($lesVisiteurs) === 1) {
                        $idVisiteurSelectionne = $lesVisiteurs[0]['id'];
                        $leMois = '';
                    } else {
                        $idVisiteurSelectionne = '';
                        $leMois = '';
                        if (empty($lesVisiteurs)) {
                            Utilitaires::ajouterErreur('Aucun visiteur trouvé pour cette recherche.');
                        }
                    }
                } else {
                    $lesVisiteurs = $pdo->getLesVisiteurs();
                }
            }
            break;

        case 'corrigerFraisForfait':
            $lesFrais = filter_input(INPUT_POST, 'lesFrais', FILTER_DEFAULT, FILTER_FORCE_ARRAY);
            $idVehicule = filter_input(INPUT_POST, 'idVehicule', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            if ($idVisiteurSelectionne && $leMois && is_array($lesFrais)) {
                if (Utilitaires::lesQteFraisValides($lesFrais)) {
                    if (!empty($idVehicule)) {
                        $pdo->majVehiculeVisiteur($idVisiteurSelectionne, $idVehicule);
                    }
                    $pdo->majFraisForfait($idVisiteurSelectionne, $leMois, $lesFrais);
                    PdfFicheFrais::invaliderCache($idVisiteurSelectionne, $leMois);
                    Utilitaires::ajouterMessage('Les frais forfaitisés ont été mis à jour.');
                } else {
                    Utilitaires::ajouterErreur('Les valeurs des frais doivent être numériques.');
                }
            }
            break;

        case 'corrigerFraisHorsForfait':
            $idFrais = filter_input(INPUT_POST, 'idFrais', FILTER_SANITIZE_NUMBER_INT);
            $libelleHF = filter_input(INPUT_POST, 'libelleHF', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $dateHF = filter_input(INPUT_POST, 'dateHF', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $montantHF = filter_input(INPUT_POST, 'montantHF', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

            if ($idFrais && $libelleHF && $dateHF && is_numeric($montantHF)) {
                Utilitaires::valideInfosFrais($dateHF, $libelleHF, $montantHF);
                if (Utilitaires::nbErreurs() === 0) {
                    $pdo->majFraisHorsForfait((int) $idFrais, $libelleHF, $dateHF, (float) $montantHF);
                    if ($idVisiteurSelectionne && $leMois) {
                        PdfFicheFrais::invaliderCache($idVisiteurSelectionne, $leMois);
                    }
                    Utilitaires::ajouterMessage('Le frais hors forfait a été modifié.');
                }
            } else {
                Utilitaires::ajouterErreur('Tous les champs du frais hors forfait doivent être renseignés.');
            }
            break;

        case 'refuserFraisHorsForfait':
            $idFrais = filter_input(INPUT_GET, 'idFrais', FILTER_SANITIZE_NUMBER_INT);
            if ($idFrais) {
                $pdo->refuserFraisHorsForfait((int) $idFrais);
                if ($idVisiteurSelectionne && $leMois) {
                    PdfFicheFrais::invaliderCache($idVisiteurSelectionne, $leMois);
                }
                Utilitaires::ajouterMessage('Le frais hors forfait a été refusé.');
            }
            break;

        case 'reporterFraisHorsForfait':
            $idFrais = filter_input(INPUT_GET, 'idFrais', FILTER_SANITIZE_NUMBER_INT);
            if ($idFrais) {
                $moisSuivant = $pdo->reporterFraisHorsForfait((int) $idFrais);
                if ($moisSuivant) {
                    if ($idVisiteurSelectionne && $leMois) {
                        PdfFicheFrais::invaliderCache($idVisiteurSelectionne, $leMois);
                    }
                    if ($idVisiteurSelectionne) {
                        PdfFicheFrais::invaliderCache($idVisiteurSelectionne, $moisSuivant);
                    }
                    $moisAffiche = substr($moisSuivant, 4, 2) . '/' . substr($moisSuivant, 0, 4);
                    Utilitaires::ajouterMessage('Le frais hors forfait a été reporté sur le mois ' . $moisAffiche . '.');
                } else {
                    Utilitaires::ajouterErreur('Impossible de reporter ce frais hors forfait.');
                }
            }
            break;

        case 'validerFiche':
            $nbJustificatifs = filter_input(INPUT_POST, 'nbJustificatifs', FILTER_SANITIZE_NUMBER_INT);
            if ($idVisiteurSelectionne && $leMois) {
                if ($nbJustificatifs === null || $nbJustificatifs === false || !Utilitaires::estEntierPositif($nbJustificatifs)) {
                    Utilitaires::ajouterErreur('Le nombre de justificatifs doit être un entier positif.');
                } else {
                    $pdo->majNbJustificatifs($idVisiteurSelectionne, $leMois, (int) $nbJustificatifs);
                    $montantTotal = $pdo->calculerMontantTotal($idVisiteurSelectionne, $leMois);
                    $pdo->validerFicheFrais($idVisiteurSelectionne, $leMois, $montantTotal);
                    PdfFicheFrais::invaliderCache($idVisiteurSelectionne, $leMois);
                    Utilitaires::ajouterMessage('La fiche de frais a été validée (montant : ' . number_format($montantTotal, 2, ',', ' ') . ' €).');
                }
            }
            break;

        default:
            break;
    }

    if (!isset($lesVisiteurs)) {
        if ($rechercheVisiteur !== '') {
            $lesVisiteurs = $pdo->getLaRechercheDenom($rechercheVisiteur);
        } else {
            $lesVisiteurs = $pdo->getLesVisiteurs();
        }
    }

    $lesMois = array();
    $ficheExiste = false;
    $lesFraisForfait = array();
    $lesFraisHorsForfait = array();
    $lesInfosFicheFrais = array();

    if ($idVisiteurSelectionne) {
        $lesMois = $pdo->getLesMoisDisponibles($idVisiteurSelectionne);
        if (!$leMois && count($lesMois) > 0) {
            $leMois = $lesMois[0]['mois'];
        }

        if ($leMois) {
            $lesInfosFicheFrais = $pdo->getLesInfosFicheFrais($idVisiteurSelectionne, $leMois);
            if (is_array($lesInfosFicheFrais)) {
                $ficheExiste = true;
                $lesFraisForfait = $pdo->getLesFraisForfait($idVisiteurSelectionne, $leMois);
                $lesFraisHorsForfait = $pdo->getLesFraisHorsForfait($idVisiteurSelectionne, $leMois);
                $lesVehicules = $pdo->getLesVehicules();
                $vehiculeVisiteur = $pdo->getVehiculeVisiteur($idVisiteurSelectionne);
                $numAnnee = substr($leMois, 0, 4);
                $numMois = substr($leMois, 4, 2);
                $libEtat = $lesInfosFicheFrais['libEtat'];
                $idEtat = $lesInfosFicheFrais['idEtat'];
                $nbJustificatifs = $lesInfosFicheFrais['nbJustificatifs'];
                $dateModif = Utilitaires::dateAnglaisVersFrancais($lesInfosFicheFrais['dateModif']);
            }
        }
    }

    require PATH_VIEWS . 'v_validerFrais.php';
}
