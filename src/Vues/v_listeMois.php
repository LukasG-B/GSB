<?php

/**
 * Vue Liste des mois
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
<h2>Mes fiches de frais</h2>
<div class="row">
    <div class="col-md-4">
        <h3>Sélectionner un mois : </h3>
    </div>
    <div class="col-md-4">
        <form action="index.php?uc=etatFrais&action=voirEtatFrais" 
              method="post">
            <div class="mb-3">
                <label for="lstMois" accesskey="n" class="form-label">Mois : </label>
                <select id="lstMois" name="lstMois" class="form-select">
                    <?php
                    foreach ($lesMois as $unMois) {
                        $mois = $unMois['mois'];
                        $numAnnee = $unMois['numAnnee'];
                        $numMois = $unMois['numMois'];
                        if ($mois == $moisASelectionner) {
                            ?>
                            <option selected value="<?php echo htmlspecialchars($mois) ?>">
                                <?php echo htmlspecialchars($numMois . '/' . $numAnnee) ?> </option>
                            <?php
                        } else {
                            ?>
                            <option value="<?php echo htmlspecialchars($mois) ?>">
                                <?php echo htmlspecialchars($numMois . '/' . $numAnnee) ?> </option>
                            <?php
                        }
                    }
                    ?>    

                </select>
            </div>
            <input id="ok" type="submit" value="Valider" class="btn btn-success">
            <input id="annuler" type="reset" value="Effacer" class="btn btn-danger">
        </form>
    </div>
</div>