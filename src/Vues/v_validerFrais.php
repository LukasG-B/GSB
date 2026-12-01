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
    <h2>Validation des fiches de frais</h2>

    <!-- Affichage des messages d'erreur -->
    <?php if (Utilitaires::nbErreurs() > 0) { ?>
        <div class="alert alert-danger" role="alert">
            <?php foreach ($_REQUEST['erreurs'] as $erreur) { ?>
                <p><span class="glyphicon glyphicon-exclamation-sign"></span> <?php echo htmlspecialchars($erreur) ?></p>
            <?php } ?>
        </div>
    <?php } ?>

    <!-- Affichage des messages de succès -->
    <?php if (Utilitaires::nbMessages() > 0) { ?>
        <div class="alert alert-success" role="alert">
            <?php foreach ($_REQUEST['messages'] as $message) { ?>
                <p><span class="glyphicon glyphicon-ok"></span> <?php echo htmlspecialchars($message) ?></p>
            <?php } ?>
        </div>
    <?php } ?>

    <!-- 1. Sélection du visiteur et du mois -->
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h3 class="panel-title"><span class="glyphicon glyphicon-user"></span> Sélectionner un visiteur et un mois</h3>
        </div>
        <div class="panel-body">
            <form id="formSelection" method="post" action="index.php?uc=validerFrais&action=afficherFraisVisiteur" class="form-horizontal">
                <div class="form-group">
                    <label for="choixVisiteur" class="col-sm-2 control-label">Choisir le visiteur :</label>
                    <div class="col-sm-5">
                        <input type="text" id="rechercheVisiteur" class="form-control" placeholder="Taper le nom pour filtrer..." style="margin-bottom: 5px;">
                        <select id="choixVisiteur" name="choixVisiteur" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Sélectionner un visiteur --</option>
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

                    <label for="listMois" class="col-sm-1 control-label">Mois :</label>
                    <div class="col-sm-3">
                        <select id="listMois" name="listMois" class="form-control" onchange="this.form.submit()">
                            <?php if (empty($lesMois)) { ?>
                                <option value="">-- Aucun mois disponible --</option>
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
                        <button type="submit" class="btn btn-primary" title="Afficher la fiche">Afficher</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. Affichage et validation de la fiche de frais -->
    <?php if ($ficheExiste) { ?>
        <hr>
        <div class="row">
            <div class="col-md-12">
                <h3>
                    Fiche de frais du mois <?php echo htmlspecialchars($numMois . '/' . $numAnnee) ?> 
                    <small>
                        - État : <span class="label <?php echo ($idEtat === 'VA') ? 'label-success' : (($idEtat === 'CL') ? 'label-warning' : 'label-default') ?>">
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
        <div class="panel panel-info">
            <div class="panel-heading">
                <h4 class="panel-title"><span class="glyphicon glyphicon-list-alt"></span> Éléments forfaitisés</h4>
            </div>
            <div class="panel-body">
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
                                <div class="form-group">
                                    <label for="frais_<?php echo htmlspecialchars($idFrais) ?>"><?php echo htmlspecialchars($libelle) ?></label>
                                    <input type="number" id="frais_<?php echo htmlspecialchars($idFrais) ?>"
                                           name="lesFrais[<?php echo htmlspecialchars($idFrais) ?>]"
                                           value="<?php echo htmlspecialchars($quantite) ?>"
                                           class="form-control" min="0" required>
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                    <button class="btn btn-success" type="submit">
                        <span class="glyphicon glyphicon-ok"></span> Corriger
                    </button>
                    <button class="btn btn-danger" type="reset">
                        <span class="glyphicon glyphicon-remove"></span> Réinitialiser
                    </button>
                </form>
            </div>
        </div>

        <!-- Descriptif des éléments hors forfait -->
        <div class="panel panel-info">
            <div class="panel-heading">
                <h4 class="panel-title"><span class="glyphicon glyphicon-tags"></span> Descriptif des éléments hors forfait</h4>
            </div>
            <div class="panel-body">
                <?php if (empty($lesFraisHorsForfait)) { ?>
                    <p class="text-muted">Aucun élément hors forfait pour cette fiche.</p>
                <?php } else { ?>
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr class="info">
                                <th style="width: 15%;">Date</th>
                                <th style="width: 45%;">Libellé</th>
                                <th style="width: 15%;">Montant (€)</th>
                                <th style="width: 25%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lesFraisHorsForfait as $unFraisHF) {
                                $idHF = $unFraisHF['id'];
                                $dateHF = $unFraisHF['date'];
                                $libelleHF = $unFraisHF['libelle'];
                                $montantHF = $unFraisHF['montant'];
                                $estRefuse = str_starts_with($libelleHF, 'REFUSE');
                            ?>
                                <tr class="<?php echo $estRefuse ? 'danger text-muted' : '' ?>">
                                    <form method="post" action="index.php?uc=validerFrais&action=corrigerFraisHorsForfait">
                                        <input type="hidden" name="idFrais" value="<?php echo htmlspecialchars($idHF) ?>">
                                        <input type="hidden" name="choixVisiteur" value="<?php echo htmlspecialchars($idVisiteurSelectionne) ?>">
                                        <input type="hidden" name="listMois" value="<?php echo htmlspecialchars($leMois) ?>">

                                        <td>
                                            <input type="text" name="dateHF" value="<?php echo htmlspecialchars($dateHF) ?>" 
                                                   class="form-control input-sm" placeholder="jj/mm/aaaa" <?php echo $estRefuse ? 'readonly' : '' ?> required>
                                        </td>
                                        <td>
                                            <input type="text" name="libelleHF" value="<?php echo htmlspecialchars($libelleHF) ?>" 
                                                   class="form-control input-sm" maxlength="100" <?php echo $estRefuse ? 'readonly' : '' ?> required>
                                            <?php if ($estRefuse) { ?>
                                                <span class="label label-danger">Refusé (non pris en compte)</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0" name="montantHF" value="<?php echo htmlspecialchars($montantHF) ?>" 
                                                   class="form-control input-sm" <?php echo $estRefuse ? 'readonly' : '' ?> required>
                                        </td>
                                        <td>
                                            <?php if (!$estRefuse) { ?>
                                                <button type="submit" class="btn btn-warning btn-sm" title="Enregistrer les modifications">
                                                    <span class="glyphicon glyphicon-pencil"></span> Corriger
                                                </button>
                                                <button type="reset" class="btn btn-default btn-sm">
                                                    Réinitialiser
                                                </button>
                                                <a href="index.php?uc=validerFrais&action=refuserFraisHorsForfait&idFrais=<?php echo htmlspecialchars($idHF) ?>&choixVisiteur=<?php echo htmlspecialchars($idVisiteurSelectionne) ?>&listMois=<?php echo htmlspecialchars($leMois) ?>"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Voulez-vous vraiment refuser ce frais hors forfait ?');"
                                                   title="Refuser cette ligne ">
                                                    <span class="glyphicon glyphicon-ban-circle"></span> Refuser
                                                </a>
                                            <?php } else { ?>
                                                <span class="text-danger"><em>Frais refusé</em></span>
                                            <?php } ?>
                                        </td>
                                    </form>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>
        </div>

        <!-- 3. Validation finale de la fiche de frais -->
        <div class="panel panel-success">
            <div class="panel-heading">
                <h4 class="panel-title"><span class="glyphicon glyphicon-check"></span> Validation finale</h4>
            </div>
            <div class="panel-body">
                <form method="post" action="index.php?uc=validerFrais&action=validerFiche" class="form-horizontal">
                    <input type="hidden" name="choixVisiteur" value="<?php echo htmlspecialchars($idVisiteurSelectionne) ?>">
                    <input type="hidden" name="listMois" value="<?php echo htmlspecialchars($leMois) ?>">

                    <div class="form-group">
                        <label for="nbJustificatifs" class="col-sm-3 control-label">Nombre de justificatifs pris en compte :</label>
                        <div class="col-sm-2">
                            <input type="number" id="nbJustificatifs" name="nbJustificatifs"
                                   value="<?php echo htmlspecialchars($nbJustificatifs) ?>"
                                   class="form-control" min="0" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-9">
                            <button type="submit" class="btn btn-success"
                                    onclick="return confirm('Confirmez-vous la validation de cette fiche de frais ?');">
                                <span class="glyphicon glyphicon-ok"></span> Valider la fiche de frais
                            </button>
                            <button type="reset" class="btn btn-danger">
                                <span class="glyphicon glyphicon-remove"></span> Réinitialiser
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    <?php } elseif ($idVisiteurSelectionne && $leMois) { ?>
        <div class="alert alert-warning" role="alert">
            <span class="glyphicon glyphicon-info-sign"></span> Aucune fiche de frais trouvée pour ce visiteur pour le mois sélectionné.
        </div>
    <?php } ?>

</div>

<!-- Script de filtrage instantané de la liste déroulante des visiteurs -->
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
