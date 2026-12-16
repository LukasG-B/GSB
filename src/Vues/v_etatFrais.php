<?php

/**
 * Vue État de Frais
 *
 * PHP Version 8
 *
 * @category  PPE
 * @package   GSB
 * @author    Réseau CERTA <contact@reseaucerta.org>
 * @author    José GIL <jgil@ac-nice.fr>
 * @copyright 2026 Réseau CERTA
 * @license   Réseau CERTA
 * @version   GIT: <0>
 * @link      http://www.reseaucerta.org Contexte « Laboratoire GSB »
 * @link      https://getbootstrap.com/docs/5.3/ Documentation Bootstrap v5
 */

?>
<hr>
<div class="card border-primary mb-3">
    <div class="card-header bg-primary text-light d-flex justify-content-between align-items-center">
        <span>Fiche de frais du mois <?php echo htmlspecialchars($numMois . '-' . $numAnnee) ?> :</span>
        <a href="index.php?uc=etatFrais&action=telechargerPdf&mois=<?php echo htmlspecialchars($leMois) ?>"
           class="btn btn-light btn-sm">Télécharger PDF</a>
    </div>
    <div class="card-body">
        <strong><u>Etat :</u></strong> <?php echo htmlspecialchars($libEtat) ?>
        depuis le <?php echo htmlspecialchars($dateModif) ?> <br> 
        <strong><u>Montant validé :</u></strong> <?php echo htmlspecialchars($montantValide) ?>
        <?php if (!empty($vehiculeVisiteur) && is_array($vehiculeVisiteur)) { ?>
            <br>
            <strong><u>Véhicule déclaré :</u></strong>
            <?php echo htmlspecialchars($vehiculeVisiteur['libelle'] . ' (' . number_format((float) $vehiculeVisiteur['montant'], 3, ',', ' ') . ' € / km)') ?>
        <?php } ?>
    </div>
</div>
<div class="card border-info mb-3">
    <div class="card-header bg-info-subtle">Eléments forfaitisés</div>
    <div class="table-responsive">
        <table class="table table-bordered mb-0">
            <tr>
                <?php
                foreach ($lesFraisForfait as $unFraisForfait) {
                    $libelle = $unFraisForfait['libelle']; ?>
                    <th> <?php echo htmlspecialchars($libelle) ?></th>
                    <?php
                }
                ?>
            </tr>
            <tr>
                <?php
                foreach ($lesFraisForfait as $unFraisForfait) {
                    $quantite = $unFraisForfait['quantite']; ?>
                    <td class="qteForfait"><?php echo htmlspecialchars($quantite) ?> </td>
                    <?php
                }
                ?>
            </tr>
        </table>
    </div>
</div>
<div class="card border-info mb-3">
    <div class="card-header bg-info-subtle">Descriptif des éléments hors forfait - 
        <?php echo htmlspecialchars($nbJustificatifs) ?> justificatifs reçus</div>
    <div class="table-responsive">
        <table class="table table-bordered mb-0">
            <tr>
                <th class="date">Date</th>
                <th class="libelle">Libellé</th>
                <th class='montant'>Montant</th>                
            </tr>
            <?php
            foreach ($lesFraisHorsForfait as $unFraisHorsForfait) {
                $date = $unFraisHorsForfait['date'];
                $libelle = htmlspecialchars($unFraisHorsForfait['libelle']);
                $montant = $unFraisHorsForfait['montant']; ?>
                <tr>
                    <td><?php echo htmlspecialchars($date) ?></td>
                    <td><?php echo $libelle ?></td>
                    <td><?php echo htmlspecialchars($montant) ?></td>
                </tr>
                <?php
            }
            ?>
        </table>
    </div>
</div>