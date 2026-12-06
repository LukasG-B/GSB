<?php

/**
 * Vue Validation des fiches de frais (Rôle Comptable)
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

?>

<div class="container-fluid">

    <!-- Sélection du visiteur et du mois -->
    <div class="mb-3">
        <div class="mb-2">
            <h3>Sélectionner un visiteur et un mois</h3>
        </div>
        <div>
            <form id="formSelection" method="post" action="index.php?uc=validerFrais&action=afficherFraisVisiteur">
                <div class="mb-3">
                    <label for="choixVisiteur" class="col-sm-2 form-label">Choisir le visiteur :</label>
                    <div class="col-sm-5">
                        <input type="text" id="rechercheVisiteur" class="form-control" placeholder="Taper le nom pour filtrer" style="margin-bottom: 5px;">
                        <select id="choixVisiteur" name="choixVisiteur" class="form-select" onchange="this.form.submit()">
                            <option value="">Sélectionner un visiteur</option>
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

                    <label for="listMois" class="col-sm-1 form-label mt-2">Mois :</label>
                    <div class="col-sm-3">
                        <select id="listMois" name="listMois" class="form-select" onchange="this.form.submit()">
                            <?php if (empty($lesMois)) { ?>
                                <option value="">Aucun mois disponible</option>
                            <?php } else {
                                foreach ($lesMois as $unMois) {
                                    $valMois = $unMois['mois'];
                                    $libMois = $unMois['numMois'] . '/' . $unMois['numAnnee'];
                                    $selectedMois = ($valMois === $leMois) ? 'selected' : '';
                            ?>
                                    <option value="<?php echo htmlspecialchars($valMois) ?>" <?php echo $selectedMois ?>>
                                        <?php echo htmlspecialchars($libMois) ?>
                                    </option>
                            <?php }
                            } ?>
                        </select>
                    </div>

                    <div class="col-sm-1">
                        <button type="submit" class="btn btn-primary btn-hf" title="Afficher la fiche">Afficher</button>
                    </div>
                </div>
            </form>

            <h2>Valider la fiche de frais</h2>

            <!-- Affichage des messages d'erreur -->
            <?php if (Utilitaires::nbErreurs() > 0) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php foreach ($_REQUEST['erreurs'] as $erreur) { ?>
                        <p class="mb-0"><?php echo htmlspecialchars($erreur) ?></p>
                    <?php } ?>
                </div>
            <?php } ?>

            <!-- Affichage des messages de succès -->
            <?php if (Utilitaires::nbMessages() > 0) { ?>
                <div class="alert alert-success" role="alert">
                    <?php foreach ($_REQUEST['messages'] as $message) { ?>
                        <p class="mb-0"><?php echo htmlspecialchars($message) ?></p>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Affichage et validation de la fiche de frais -->
    <?php if ($ficheExiste) { ?>
        <hr>
        <div class="row">
            <div class="col-md-12">
                <h3>
                    Fiche de frais du mois <?php echo htmlspecialchars($numMois . '/' . $numAnnee) ?>
                    <small class="text-body-secondary">
                        - État : <span class="badge <?php echo ($idEtat === 'VA') ? 'bg-success' : (($idEtat === 'CL') ? 'bg-warning text-dark' : 'bg-secondary') ?>">
                            <?php echo htmlspecialchars($libEtat) ?>
                        </span>
                        <?php if (!empty($dateModif)) { ?>
                            (Dernière modification le <?php echo htmlspecialchars($dateModif) ?>)
                        <?php } ?>
                    </small>
                </h3>
            </div>
        </div>

        <!-- Éléments forfaitisés -->
        <div class="mb-3">
            <div class="mb-2">
                <h4>Éléments forfaitisés</h4>
            </div>
            <div>
                <form method="post" action="index.php?uc=validerFrais&action=corrigerFraisForfait">
                    <input type="hidden" name="choixVisiteur" value="<?php echo htmlspecialchars($idVisiteurSelectionne) ?>">
                    <input type="hidden" name="listMois" value="<?php echo htmlspecialchars($leMois) ?>">

                    <div class="row">
                        <?php foreach ($lesFraisForfait as $unFrais) {
                            $idFrais = $unFrais['idfrais'];
                            $libelle = $unFrais['libelle'];
                            $quantite = $unFrais['quantite'];
                        ?>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="frais_<?php echo htmlspecialchars($idFrais) ?>" class="form-label"><?php echo htmlspecialchars($libelle) ?></label>
                                    <input type="number" id="frais_<?php echo htmlspecialchars($idFrais) ?>"
                                           name="lesFrais[<?php echo htmlspecialchars($idFrais) ?>]"
                                           value="<?php echo htmlspecialchars($quantite) ?>"
                                           class="form-control" min="0" required>
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                    <button class="btn btn-success btn-hf" type="submit">
                        Corriger
                    </button>
                    <button class="btn btn-danger btn-hf" type="reset">
                        Réinitialiser
                    </button>
                </form>
            </div>
        </div>

        <!-- Descriptif des éléments hors forfait -->
        <div class="card" style="border-color:#ff8317">
            <div class="card-header" style="background-color:#ff8317; border-color:#ff8317">
                <h5 class="card-title text-light mb-0">Descriptif des éléments hors forfait</h5>
            </div>
            <div class="card-body">
                <?php if (empty($lesFraisHorsForfait)) { ?>
                    <p class="text-muted mb-0">Aucun élément hors forfait pour cette fiche.</p>
                <?php } else { ?>
                    <?php foreach ($lesFraisHorsForfait as $unFraisHF) {
                        $idHF = $unFraisHF['id'];
                    ?>
                        <form id="formHF_<?php echo htmlspecialchars($idHF) ?>" method="post" action="index.php?uc=validerFrais&action=corrigerFraisHorsForfait">
                            <input type="hidden" name="idFrais" value="<?php echo htmlspecialchars($idHF) ?>">
                            <input type="hidden" name="choixVisiteur" value="<?php echo htmlspecialchars($idVisiteurSelectionne) ?>">
                            <input type="hidden" name="listMois" value="<?php echo htmlspecialchars($leMois) ?>">
                        </form>
                    <?php } ?>

                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th style="width: 15%;">Date</th>
                                <th style="width: 45%;">Libellé</th>
                                <th style="width: 15%;">Montant</th>
                                <th style="width: 25%;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lesFraisHorsForfait as $unFraisHF) {
                                $idHF = $unFraisHF['id'];
                                $formId = 'formHF_' . $idHF;
                                $dateHF = $unFraisHF['date'];
                                $libelleHF = $unFraisHF['libelle'];
                                $montantHF = $unFraisHF['montant'];
                                $estRefuse = str_starts_with($libelleHF, 'REFUSE');
                            ?>
                                <tr class="<?php echo $estRefuse ? 'table-danger text-muted' : '' ?>">
                                    <td>
                                        <input type="text" form="<?php echo htmlspecialchars($formId) ?>" name="dateHF" value="<?php echo htmlspecialchars($dateHF) ?>"
                                               class="form-control form-control-sm" placeholder="jj/mm/aaaa" <?php echo $estRefuse ? 'readonly' : '' ?> required>
                                    </td>
                                    <td>
                                        <input type="text" form="<?php echo htmlspecialchars($formId) ?>" name="libelleHF" value="<?php echo htmlspecialchars($libelleHF) ?>"
                                               class="form-control form-control-sm" maxlength="100" <?php echo $estRefuse ? 'readonly' : '' ?> required>
                                        <?php if ($estRefuse) { ?>
                                            <span class="badge bg-danger mt-1">Refusé (non pris en compte)</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <input type="number" form="<?php echo htmlspecialchars($formId) ?>" step="0.01" min="0" name="montantHF" value="<?php echo htmlspecialchars($montantHF) ?>"
                                               class="form-control form-control-sm" <?php echo $estRefuse ? 'readonly' : '' ?> required>
                                    </td>
                                    <td>
                                        <?php if (!$estRefuse) { ?>
                                            <button type="submit" form="<?php echo htmlspecialchars($formId) ?>" class="btn btn-warning btn-sm" title="Enregistrer les modifications">
                                                Corriger
                                            </button>
                                            <button type="reset" form="<?php echo htmlspecialchars($formId) ?>" class="btn btn-outline-secondary btn-sm">
                                                Réinitialiser
                                            </button>
                                            <a href="index.php?uc=validerFrais&action=refuserFraisHorsForfait&idFrais=<?php echo htmlspecialchars($idHF) ?>&choixVisiteur=<?php echo htmlspecialchars($idVisiteurSelectionne) ?>&listMois=<?php echo htmlspecialchars($leMois) ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Voulez-vous vraiment refuser ce frais hors forfait ?');"
                                               title="Refuser cette ligne">
                                                Refuser
                                            </a>
                                        <?php } else { ?>
                                            <span class="text-danger"><em>Frais refusé</em></span>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>
        </div>

        <!-- Validation de la fiche de frais -->
        <div class="mt-3">
            <form method="post" action="index.php?uc=validerFrais&action=validerFiche">
                <input type="hidden" name="choixVisiteur" value="<?php echo htmlspecialchars($idVisiteurSelectionne) ?>">
                <input type="hidden" name="listMois" value="<?php echo htmlspecialchars($leMois) ?>">

                <div class="mb-3">
                    <label for="nbJustificatifs" class="col-sm-3 form-label">Nombre de justificatifs :</label>
                    <div class="col-sm-2">
                        <input type="number" id="nbJustificatifs" name="nbJustificatifs"
                               value="<?php echo htmlspecialchars($nbJustificatifs) ?>"
                               class="form-control" min="0" required>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="offset-sm-3 col-sm-9">
                        <button type="submit" class="btn btn-success btn-hf"
                                onclick="return confirm('Confirmez-vous la validation de cette fiche de frais ?');">
                            Valider
                        </button>
                        <button type="reset" class="btn btn-danger btn-hf">
                            Réinitialiser
                        </button>
                    </div>
                </div>
            </form>
        </div>

    <?php } elseif ($idVisiteurSelectionne && $leMois) { ?>
        <div class="alert alert-warning" role="alert">
            Aucune fiche de frais trouvée pour ce visiteur pour le mois sélectionné.
        </div>
    <?php } ?>

</div>

<!-- Script de filtre des visiteurs -->
<script>
    document.getElementById('rechercheVisiteur')?.addEventListener('input', function() {
        var filtre = this.value.toLowerCase().trim();
        var select = document.getElementById('choixVisiteur');
        for (var i = 1; i < select.options.length; i++) {
            var texte = select.options[i].text.toLowerCase();
            select.options[i].style.display = texte.includes(filtre) ? '' : 'none';
        }
    });
</script>
