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

$paramsCocher = '';
if ($toutCocher) {
    $paramsCocher .= '&toutCocher=1';
}
if ($toutCocherMP) {
    $paramsCocher .= '&toutCocherMP=1';
}

$sections = array(
    array(
        'titre' => 'Fiches de frais validées',
        'fiches' => $lesFichesValidees,
        'vide' => 'Aucune fiche de frais validée en attente de mise en paiement.',
        'action' => 'mettreEnPaiement',
        'formId' => 'formPaiement',
        'bouton' => 'Mettre en paiement',
        'classeBtn' => 'btn-success',
        'classeBadge' => 'bg-warning text-dark',
        'paramTout' => 'toutCocher',
        'estCoche' => $toutCocher
    ),
    array(
        'titre' => 'Fiches de frais mises en paiement',
        'fiches' => $lesFichesMisesEnPaiement,
        'vide' => 'Aucune fiche de frais mise en paiement en attente de remboursement.',
        'action' => 'rembourserFiches',
        'formId' => 'formRemboursement',
        'bouton' => 'Remboursée',
        'classeBtn' => 'btn-primary',
        'classeBadge' => 'bg-info text-dark',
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

    <?php if ($ficheDetailExiste) { ?>
        <div class="card mb-4" style="border-color:#ff8317">
            <div class="card-header d-flex justify-content-between align-items-center" style="background-color:#ff8317; border-color:#ff8317">
                <h5 class="card-title text-light mb-0">
                    Détail de la fiche du <?php echo htmlspecialchars($numMois . '/' . $numAnnee) ?>
                    (État : <?php echo htmlspecialchars($libEtat) ?> - Modifiée le <?php echo htmlspecialchars($dateModif) ?>)
                </h5>
                <a href="index.php?uc=suiviFrais<?php echo $paramsCocher ?>" class="btn btn-sm btn-light">
                    Fermer
                </a>
            </div>
            <div class="card-body">
                <p>
                    <strong>Justificatifs reçus :</strong> <?php echo htmlspecialchars($nbJustificatifs) ?>
                    &nbsp;|&nbsp;
                    <strong>Montant total :</strong> <?php echo htmlspecialchars(number_format((float) $montantTotal, 2, ',', ' ')) ?> €
                </p>

                <h5>Éléments forfaitisés</h5>
                <div class="table-responsive mb-3">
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

                <h5>Éléments hors forfait</h5>
                <?php if (empty($lesFraisHorsForfait)) { ?>
                    <p class="text-muted mb-0">Aucun élément hors forfait.</p>
                <?php } else { ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Libellé</th>
                                    <th>Montant</th>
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
    <?php } ?>

    <?php foreach ($sections as $uneSection) {
        $listeFiches = $uneSection['fiches'];
        $paramTout = $uneSection['paramTout'];
        $estCoche = $uneSection['estCoche'];
        $autreParam = '';
        if ($paramTout === 'toutCocher' && $toutCocherMP) {
            $autreParam = '&toutCocherMP=1';
        } elseif ($paramTout === 'toutCocherMP' && $toutCocher) {
            $autreParam = '&toutCocher=1';
        }
    ?>
        <div class="card mb-4" style="border-color:#ff8317">
            <div class="card-header" style="background-color:#ff8317; border-color:#ff8317">
                <h5 class="card-title text-light mb-0"><?php echo htmlspecialchars($uneSection['titre']) ?></h5>
            </div>
            <div class="card-body">
                <?php if (empty($listeFiches)) { ?>
                    <p class="text-muted mb-0"><?php echo htmlspecialchars($uneSection['vide']) ?></p>
                <?php } else { ?>
                    <div class="mb-3">
                        <button type="submit" form="<?php echo htmlspecialchars($uneSection['formId']) ?>"
                                class="btn <?php echo htmlspecialchars($uneSection['classeBtn']) ?>">
                            <?php echo htmlspecialchars($uneSection['bouton']) ?>
                        </button>
                        <?php if ($estCoche) { ?>
                            <a href="index.php?uc=suiviFrais<?php echo $autreParam ?>" class="btn btn-outline-secondary">
                                Tout décocher
                            </a>
                        <?php } else { ?>
                            <a href="index.php?uc=suiviFrais&<?php echo htmlspecialchars($paramTout) ?>=1<?php echo $autreParam ?>"
                               class="btn btn-outline-secondary">
                                Tout cocher
                            </a>
                        <?php } ?>
                    </div>

                    <form id="<?php echo htmlspecialchars($uneSection['formId']) ?>" method="post"
                          action="index.php?uc=suiviFrais&action=<?php echo htmlspecialchars($uneSection['action']) ?>">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 5%; text-align: center;">Choix</th>
                                        <th>Visiteur</th>
                                        <th>Mois</th>
                                        <th>Montant total</th>
                                        <th>Dernière modification</th>
                                        <th>État</th>
                                        <th>Détail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($listeFiches as $uneFiche) {
                                        $idVisiteur = $uneFiche['idVisiteur'];
                                        $moisFiche = $uneFiche['mois'];
                                        $moisFormate = substr($moisFiche, 4, 2) . '/' . substr($moisFiche, 0, 4);
                                    ?>
                                        <tr>
                                            <td style="text-align: center;">
                                                <input type="checkbox" name="fiches[]"
                                                       value="<?php echo htmlspecialchars($idVisiteur . '|' . $moisFiche) ?>"
                                                       class="form-check-input"
                                                       <?php echo $estCoche ? 'checked' : '' ?>>
                                            </td>
                                            <td><?php echo htmlspecialchars($uneFiche['nom'] . ' ' . $uneFiche['prenom']) ?></td>
                                            <td><?php echo htmlspecialchars($moisFormate) ?></td>
                                            <td><?php echo htmlspecialchars(number_format((float) $uneFiche['montantValide'], 2, ',', ' ')) ?> €</td>
                                            <td><?php echo htmlspecialchars(Utilitaires::dateAnglaisVersFrancais($uneFiche['dateModif'])) ?></td>
                                            <td>
                                                <span class="badge <?php echo htmlspecialchars($uneSection['classeBadge']) ?>">
                                                    <?php echo htmlspecialchars($uneFiche['libEtat']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($ficheDetailExiste && $idVisiteurSelectionne === $idVisiteur && $leMois === $moisFiche) { ?>
                                                    <a href="index.php?uc=suiviFrais<?php echo $paramsCocher ?>"
                                                       class="btn btn-sm btn-secondary">
                                                        Masquer
                                                    </a>
                                                <?php } else { ?>
                                                    <a href="index.php?uc=suiviFrais&action=voirDetail&choixVisiteur=<?php echo htmlspecialchars($idVisiteur) ?>&listMois=<?php echo htmlspecialchars($moisFiche) . $paramsCocher ?>"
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
