<?php

/**
 * Vue Suivi du paiement des fiches de frais (Comptable)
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

$paramsFiltre = '';
if ($rechercheVisiteur !== '') {
    $paramsFiltre .= '&rechercheVisiteur=' . urlencode($rechercheVisiteur);
}
if ($idVisiteurSelectionne !== '') {
    $paramsFiltre .= '&choixVisiteur=' . urlencode($idVisiteurSelectionne);
}
if ($leMois !== '') {
    $paramsFiltre .= '&listMois=' . urlencode($leMois);
}

$paramsCocher = $paramsFiltre;
if ($toutCocher) {
    $paramsCocher .= '&toutCocher=1';
}
if ($toutCocherMP) {
    $paramsCocher .= '&toutCocherMP=1';
}

$tableaux = array(
    array(
        'titre' => 'Fiches validées',
        'fiches' => $lesFichesValidees,
        'vide' => 'Aucune fiche validée en attente de mise en paiement.',
        'badge' => 'bg-warning text-dark',
        'action' => 'mettreEnPaiementLot',
        'formId' => 'formPaiementLot',
        'bouton' => 'Mettre en paiement',
        'classeBtn' => 'btn-success',
        'paramTout' => 'toutCocher',
        'estCoche' => $toutCocher
    ),
    array(
        'titre' => 'Fiches mises en paiement',
        'fiches' => $lesFichesMisesEnPaiement,
        'vide' => 'Aucune fiche mise en paiement en attente de remboursement.',
        'badge' => 'bg-info text-dark',
        'action' => 'rembourserLot',
        'formId' => 'formRemboursementLot',
        'bouton' => 'Remboursée',
        'classeBtn' => 'btn-primary',
        'paramTout' => 'toutCocherMP',
        'estCoche' => $toutCocherMP
    )
);

?>

<div class="container-fluid">
    <h2>Suivre le paiement des fiches de frais</h2>

    <?php if (Utilitaires::nbErreurs() > 0) { ?>
        <div class="alert alert-danger" role="alert">
            <?php foreach ($_REQUEST['erreurs'] as $erreur) { ?>
                <p class="mb-0"><?php echo htmlspecialchars($erreur) ?></p>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if (Utilitaires::nbMessages() > 0) { ?>
        <div class="alert alert-success" role="alert">
            <?php foreach ($_REQUEST['messages'] as $message) { ?>
                <p class="mb-0"><?php echo htmlspecialchars($message) ?></p>
            <?php } ?>
        </div>
    <?php } ?>

    <div class="mb-3">
        <form id="formSelectionSuivi" method="post" action="index.php?uc=suiviFrais&action=afficherFiche" class="row g-2 align-items-end">
            <input type="hidden" name="ancienneRecherche" value="<?php echo htmlspecialchars($rechercheVisiteur) ?>">
            <input type="hidden" name="ancienVisiteur" value="<?php echo htmlspecialchars($idVisiteurSelectionne) ?>">
            <input type="hidden" name="ancienMois" value="<?php echo htmlspecialchars($leMois) ?>">
            <div class="col-md-4">
                <label for="choixVisiteur" class="form-label">Choisir le visiteur :</label>
                <input type="text" id="rechercheVisiteur" name="rechercheVisiteur"
                       value="<?php echo htmlspecialchars($rechercheVisiteur) ?>"
                       class="form-control mb-1" placeholder="Taper le nom pour filtrer">
                <select id="choixVisiteur" name="choixVisiteur" class="form-select">
                    <option value="">Tous les visiteurs</option>
                    <?php foreach ($lesVisiteurs as $unVisiteur) {
                        $idV = $unVisiteur['id'];
                        $nomPrenom = $unVisiteur['nom'] . ' ' . $unVisiteur['prenom'];
                        $selected = ($idV === $idVisiteurSelectionne) ? 'selected' : '';
                    ?>
                        <option value="<?php echo htmlspecialchars($idV) ?>" <?php echo $selected ?>>
                            <?php echo htmlspecialchars($nomPrenom) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-3">
                <label for="listMois" class="form-label">Mois :</label>
                <select id="listMois" name="listMois" class="form-select">
                    <option value="">Tous les mois</option>
                    <?php foreach ($lesMois as $unMois) {
                        $valMois = $unMois['mois'];
                        $libMois = $unMois['numMois'] . '/' . $unMois['numAnnee'];
                        $selectedMois = ($valMois === $leMois) ? 'selected' : '';
                    ?>
                        <option value="<?php echo htmlspecialchars($valMois) ?>" <?php echo $selectedMois ?>>
                            <?php echo htmlspecialchars($libMois) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-5">
                <button type="submit" class="btn btn-primary">Valider</button>
                <a href="index.php?uc=suiviFrais" class="btn btn-outline-secondary">Réinitialiser</a>
            </div>
        </form>
    </div>

    <?php if ($ficheExiste) {
        if ($idEtat === 'RB') {
            $classeEtat = 'bg-success';
        } elseif ($idEtat === 'MP') {
            $classeEtat = 'bg-info text-dark';
        } elseif ($idEtat === 'VA') {
            $classeEtat = 'bg-warning text-dark';
        } else {
            $classeEtat = 'bg-secondary';
        }
    ?>
        <hr>
        <div class="row">
            <div class="col-md-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h3>
                        Fiche de frais du mois <?php echo htmlspecialchars($numMois . '/' . $numAnnee) ?>
                        - État : <span class="badge <?php echo $classeEtat ?>">
                            <?php echo htmlspecialchars($libEtat) ?>
                        </span>
                        <?php if (!empty($dateModif)) { ?>
                            (Dernière modification le <?php echo htmlspecialchars($dateModif) ?>)
                        <?php } ?>
                    </h3>
                    <p>
                        <strong>Justificatifs reçus :</strong> <?php echo htmlspecialchars($nbJustificatifs) ?>
                        &nbsp;|&nbsp;
                        <strong>Montant total :</strong>
                        <span class="badge bg-dark fs-6">
                            <?php echo htmlspecialchars(number_format((float) $montantTotal, 2, ',', ' ')) ?> €
                        </span>
                    </p>
                </div>
                <?php if ($detailVisiteur !== '') { ?>
                    <a href="index.php?uc=suiviFrais<?php echo htmlspecialchars($paramsCocher) ?>" class="btn btn-outline-secondary">
                        Fermer le détail
                    </a>
                <?php } ?>
            </div>
        </div>

        <div class="card mb-3" style="border-color:#ff8317">
            <div class="card-header" style="background-color:#ff8317; border-color:#ff8317">
                <h5 class="card-title text-light mb-0">Éléments forfaitisés</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <?php foreach ($lesFraisForfait as $unFrais) { ?>
                                <th><?php echo htmlspecialchars($unFrais['libelle']) ?></th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php foreach ($lesFraisForfait as $unFrais) { ?>
                                <td><?php echo htmlspecialchars($unFrais['quantite']) ?></td>
                            <?php } ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mb-3" style="border-color:#ff8317">
            <div class="card-header" style="background-color:#ff8317; border-color:#ff8317">
                <h5 class="card-title text-light mb-0">Descriptif des éléments hors forfait</h5>
            </div>
            <div class="card-body">
                <?php if (empty($lesFraisHorsForfait)) { ?>
                    <p class="text-muted mb-0">Aucun élément hors forfait pour cette fiche.</p>
                <?php } else { ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 20%;">Date</th>
                                    <th style="width: 60%;">Libellé</th>
                                    <th style="width: 20%;">Montant</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lesFraisHorsForfait as $unFraisHF) {
                                    $libelleHF = $unFraisHF['libelle'];
                                    $estRefuse = str_starts_with($libelleHF, 'REFUSE');
                                ?>
                                    <tr class="<?php echo $estRefuse ? 'table-danger text-muted' : '' ?>">
                                        <td><?php echo htmlspecialchars($unFraisHF['date']) ?></td>
                                        <td>
                                            <?php echo htmlspecialchars($libelleHF) ?>
                                            <?php if ($estRefuse) { ?>
                                                <span class="badge bg-danger ms-1">(non pris en compte)</span>
                                            <?php } ?>
                                        </td>
                                        <td><?php echo htmlspecialchars(number_format((float) $unFraisHF['montant'], 2, ',', ' ')) ?> €</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="card mb-4 border-secondary">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <strong>Montant total :</strong>
                    <?php echo htmlspecialchars(number_format((float) $montantTotal, 2, ',', ' ')) ?> €
                </div>
                <div>
                    <?php if ($idEtat === 'VA') { ?>
                        <form method="post" action="index.php?uc=suiviFrais&action=mettreEnPaiement" class="d-inline">
                            <input type="hidden" name="detailVisiteur" value="<?php echo htmlspecialchars($cibleVisiteur) ?>">
                            <input type="hidden" name="detailMois" value="<?php echo htmlspecialchars($cibleMois) ?>">
                            <input type="hidden" name="rechercheVisiteur" value="<?php echo htmlspecialchars($rechercheVisiteur) ?>">
                            <input type="hidden" name="choixVisiteur" value="<?php echo htmlspecialchars($idVisiteurSelectionne) ?>">
                            <input type="hidden" name="listMois" value="<?php echo htmlspecialchars($leMois) ?>">
                            <button type="submit" class="btn btn-warning">
                                Mettre en paiement
                            </button>
                        </form>
                    <?php } elseif ($idEtat === 'MP') { ?>
                        <form method="post" action="index.php?uc=suiviFrais&action=rembourserFiche" class="d-inline">
                            <input type="hidden" name="detailVisiteur" value="<?php echo htmlspecialchars($cibleVisiteur) ?>">
                            <input type="hidden" name="detailMois" value="<?php echo htmlspecialchars($cibleMois) ?>">
                            <input type="hidden" name="rechercheVisiteur" value="<?php echo htmlspecialchars($rechercheVisiteur) ?>">
                            <input type="hidden" name="choixVisiteur" value="<?php echo htmlspecialchars($idVisiteurSelectionne) ?>">
                            <input type="hidden" name="listMois" value="<?php echo htmlspecialchars($leMois) ?>">
                            <button type="submit" class="btn btn-success">
                                Remboursée
                            </button>
                        </form>
                    <?php } ?>
                </div>
            </div>
        </div>

    <?php } elseif (Utilitaires::nbMessages() === 0 && (($idVisiteurSelectionne !== '' && $leMois !== '') || (empty($lesFichesValidees) && empty($lesFichesMisesEnPaiement) && ($rechercheVisiteur !== '' || $idVisiteurSelectionne !== '' || $leMois !== '')))) { ?>
        <div class="alert alert-warning" role="alert">
            Pas de fiche de frais pour ce visiteur ce mois
        </div>
    <?php } ?>

    <?php foreach ($tableaux as $unTableau) {
        $listeFiches = $unTableau['fiches'];
        $paramTout = $unTableau['paramTout'];
        $estCoche = $unTableau['estCoche'];
        $autreParam = $paramsFiltre;
        if ($paramTout === 'toutCocher' && $toutCocherMP) {
            $autreParam .= '&toutCocherMP=1';
        } elseif ($paramTout === 'toutCocherMP' && $toutCocher) {
            $autreParam .= '&toutCocher=1';
        }
    ?>
        <div class="card mt-3" style="border-color:#ff8317">
            <div class="card-header" style="background-color:#ff8317; border-color:#ff8317">
                <h5 class="card-title text-light mb-0">
                    <?php echo htmlspecialchars($unTableau['titre']) ?> (<?php echo count($listeFiches) ?>)
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($listeFiches)) { ?>
                    <p class="text-muted mb-0"><?php echo htmlspecialchars($unTableau['vide']) ?></p>
                <?php } else { ?>
                    <div class="mb-3">
                        <button type="submit" form="<?php echo htmlspecialchars($unTableau['formId']) ?>"
                                class="btn <?php echo htmlspecialchars($unTableau['classeBtn']) ?>">
                            <?php echo htmlspecialchars($unTableau['bouton']) ?>
                        </button>
                        <?php if ($estCoche) { ?>
                            <a href="index.php?uc=suiviFrais<?php echo htmlspecialchars($autreParam) ?>" class="btn btn-outline-secondary">
                                Tout décocher
                            </a>
                        <?php } else { ?>
                            <a href="index.php?uc=suiviFrais&<?php echo htmlspecialchars($paramTout) ?>=1<?php echo htmlspecialchars($autreParam) ?>"
                               class="btn btn-outline-secondary">
                                Tout cocher
                            </a>
                        <?php } ?>
                    </div>

                    <form id="<?php echo htmlspecialchars($unTableau['formId']) ?>" method="post"
                          action="index.php?uc=suiviFrais&action=<?php echo htmlspecialchars($unTableau['action']) ?>">
                        <input type="hidden" name="rechercheVisiteur" value="<?php echo htmlspecialchars($rechercheVisiteur) ?>">
                        <input type="hidden" name="choixVisiteur" value="<?php echo htmlspecialchars($idVisiteurSelectionne) ?>">
                        <input type="hidden" name="listMois" value="<?php echo htmlspecialchars($leMois) ?>">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 5%; text-align: center;">Choix</th>
                                        <th>Visiteur</th>
                                        <th>Mois</th>
                                        <th>Montant validé</th>
                                        <th>État</th>
                                        <th>Dernière modification</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($listeFiches as $uneFiche) {
                                        $idV = $uneFiche['idVisiteur'];
                                        $moisFiche = $uneFiche['mois'];
                                        $moisFormate = substr($moisFiche, 4, 2) . '/' . substr($moisFiche, 0, 4);
                                        $estEnDetail = ($ficheExiste && $cibleVisiteur === $idV && $cibleMois === $moisFiche);
                                    ?>
                                        <tr>
                                            <td style="text-align: center;">
                                                <input type="checkbox" name="fiches[]"
                                                       value="<?php echo htmlspecialchars($idV . '|' . $moisFiche) ?>"
                                                       class="form-check-input"
                                                       <?php echo $estCoche ? 'checked' : '' ?>>
                                            </td>
                                            <td><?php echo htmlspecialchars($uneFiche['nom'] . ' ' . $uneFiche['prenom']) ?></td>
                                            <td><?php echo htmlspecialchars($moisFormate) ?></td>
                                            <td><?php echo htmlspecialchars(number_format((float) $uneFiche['montantValide'], 2, ',', ' ')) ?> €</td>
                                            <td><span class="badge <?php echo htmlspecialchars($unTableau['badge']) ?>"><?php echo htmlspecialchars($uneFiche['libEtat']) ?></span></td>
                                            <td><?php echo htmlspecialchars(Utilitaires::dateAnglaisVersFrancais($uneFiche['dateModif'])) ?></td>
                                            <td>
                                                <?php if ($estEnDetail && $detailVisiteur !== '') { ?>
                                                    <a href="index.php?uc=suiviFrais<?php echo htmlspecialchars($paramsCocher) ?>"
                                                       class="btn btn-sm btn-secondary">
                                                        Masquer
                                                    </a>
                                                <?php } else { ?>
                                                    <a href="index.php?uc=suiviFrais&action=voirDetail&detailVisiteur=<?php echo htmlspecialchars($idV) ?>&detailMois=<?php echo htmlspecialchars($moisFiche) . htmlspecialchars($paramsCocher) ?>"
                                                       class="btn btn-sm btn-outline-primary">
                                                        Consulter
                                                    </a>
                                                <?php } ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>
