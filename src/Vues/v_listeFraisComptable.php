<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
?>
<div>
    <h2>Renseigner ma fiche de frais du mois 
        <?php echo htmlspecialchars($numMois . '-' . $numAnnee) ?>
    </h2>
    <h3>Eléments forfaitisés</h3>
    <div class="col-md-4">
        <form method="post" 
              action="index.php?uc=gererFrais&action=validerMajFraisForfait">
            <fieldset>       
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
</div>
