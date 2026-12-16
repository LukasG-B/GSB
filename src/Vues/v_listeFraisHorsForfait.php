<?php

/**
 * Vue Liste des frais hors forfait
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
<div class="row">
    <div class="col-12">
        <div class="card border-info mb-3">
            <div class="card-header bg-info-subtle">Descriptif des éléments hors forfait</div>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th class="date">Date</th>
                            <th class="libelle">Libellé</th>  
                            <th class="montant">Montant</th>  
                            <th class="action">&nbsp;</th> 
                        </tr>
                    </thead>  
                    <tbody>
                    <?php
                    foreach ($lesFraisHorsForfait as $unFraisHorsForfait) {
                        $libelle = htmlspecialchars($unFraisHorsForfait['libelle']);
                        $date = $unFraisHorsForfait['date'];
                        $montant = $unFraisHorsForfait['montant'];
                        $id = $unFraisHorsForfait['id']; ?>           
                        <tr>
                            <td> <?php echo htmlspecialchars($date) ?></td>
                            <td> <?php echo $libelle ?></td>
                            <td><?php echo htmlspecialchars($montant) ?></td>
                            <td>
                                <a href="index.php?uc=gererFrais&action=supprimerFrais&idFrais=<?php echo htmlspecialchars($id) ?>" 
                                   onclick="return confirm('Voulez-vous vraiment supprimer ce frais?');">
                                    Supprimer ce frais
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>  
                </table>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <h3>Nouvel élément hors forfait</h3>
    <div class="col-md-4">
        <form action="index.php?uc=gererFrais&action=validerCreationFrais" 
              method="post">
            <div class="mb-3">
                <label for="txtDateHF" class="form-label">Date (jj/mm/aaaa): </label>
                <input type="date" id="txtDateHF" name="dateFrais" 
                       class="form-control">
            </div>
            <div class="mb-3">
                <label for="txtLibelleHF" class="form-label">Libellé</label>             
                <input type="text" id="txtLibelleHF" name="libelle" class="form-control">
            </div> 
            <div class="mb-3">
                <label for="txtMontantHF" class="form-label">Montant : </label>
                <div class="input-group">
                    <span class="input-group-text">€</span>
                    <input type="text" id="txtMontantHF" name="montant" class="form-control" value="">
                </div>
            </div>
            <button class="btn btn-success" type="submit">Ajouter</button>
            <button class="btn btn-danger" type="reset">Effacer</button>
        </form>
    </div>
</div>