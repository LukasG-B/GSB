<?php

/**
 * Vue Liste des frais au forfait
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
<div class="row">    
    <h2>Renseigner ma fiche de frais du mois 
        <?php echo htmlspecialchars($numMois . '-' . $numAnnee) ?>
    </h2>
    <h3>Eléments forfaitisés</h3>
    <div class="col-md-4">
        <form method="post" 
              action="index.php?uc=gererFrais&action=validerMajFraisForfait">
            <fieldset>
                <?php if (!empty($lesVehicules)) { ?>
                    <div class="mb-3">
                        <label for="idVehicule" class="form-label">Type de véhicule</label>
                        <select id="idVehicule" name="idVehicule" class="form-select">
                            <?php foreach ($lesVehicules as $unVehicule) {
                                $idVehicule = $unVehicule['id'];
                                $selected = (is_array($vehiculeVisiteur) && $vehiculeVisiteur['id'] === $idVehicule) ? ' selected' : '';
                            ?>
                                <option value="<?php echo htmlspecialchars($idVehicule) ?>"<?php echo $selected ?>>
                                    <?php echo htmlspecialchars($unVehicule['libelle']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                <?php } ?>
                <?php
                foreach ($lesFraisForfait as $unFrais) {
                    $idFrais = $unFrais['idfrais'];
                    $libelle = htmlspecialchars($unFrais['libelle']);
                    $quantite = $unFrais['quantite']; ?>
                    <div class="mb-3">
                        <label for="idFrais_<?php echo htmlspecialchars($idFrais) ?>" class="form-label"><?php echo $libelle ?></label>
                        <input type="text" id="idFrais_<?php echo htmlspecialchars($idFrais) ?>" 
                               name="lesFrais[<?php echo htmlspecialchars($idFrais) ?>]"
                               size="10" maxlength="5" 
                               value="<?php echo htmlspecialchars($quantite) ?>" 
                               class="form-control">
                    </div>
                    <?php
                }
                ?>
                <button class="btn btn-success" type="submit">Ajouter</button>
                <button class="btn btn-danger" type="reset">Effacer</button>
            </fieldset>
        </form>
    </div>
</div>
