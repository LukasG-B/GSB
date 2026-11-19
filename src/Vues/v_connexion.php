<?php

/**
 * Vue Connexion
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
 * @link      https://getbootstrap.com/docs/3.3/ Documentation Bootstrap v3
 */

?>
<div id="row" >
    <div class="col-md-6 col-md-offset-3 ">
          <h1 style= "justify-self:center; margin:10px;">
                    <img src="./images/logobg.png" class="img-responsive " 
                         alt="Laboratoire Galaxy-Swiss Bourdin" 
                         title="Laboratoire Galaxy-Swiss Bourdin">
                </h1>
        <div class="card" name="Bulle">
       
          
            <div class="card-header ">
                
                <h3 class="card-title" style= "justify-self:center;" >Identification utilisateur</h3>
            </div>
            <div class="card-body">
                <fieldset>

                <form role="form" method="post" 
                      action="index.php?uc=connexion&action=valideConnexion">
                    <fieldset>
                        <div class="form-group row">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="glyphicon glyphicon-user"></i>
                                </span>
                                <input class="form-control" placeholder="Login"
                                       name="login" type="text" maxlength="45">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <i class="glyphicon glyphicon-lock"></i>
                                </span>
                                <input class="form-control"
                                       placeholder="Mot de passe" name="mdp"
                                       type="password" maxlength="45">
                            </div>
                        </div>
                        <input class="btn btn-lg btn-success  "
                               name="btn-submit_connexion" type="submit" value="Se connecter" style="display: block; margin : auto; margin-top:15px">
                    </fieldset>
                </form>
            

            </div>
                             
                
        </div>
    </div>
</div>