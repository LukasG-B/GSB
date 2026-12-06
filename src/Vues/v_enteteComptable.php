<?php
/**
 * Vue Entête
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
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta charset="UTF-8">
        <title>Intranet du Laboratoire Galaxy-Swiss Bourdin</title> 
        <meta name="description" content="">
        <meta name="author" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="./styles/bootstrap/bootstrap.css" rel="stylesheet">
        <link href="./styles/style.css" rel="stylesheet">
    </head>
<body>
    <?php
    $uc = filter_input(INPUT_GET, 'uc', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($estConnecte) {
        ?>
    <!-- Conteneur flex principal (refermé dans v_pied.php) : étire la barre latérale sur toute la hauteur de la page -->
    <div class="d-flex">
        <!-- min-height = 100vh moins les 60px du footer (margin-bottom du body), évite que la barre s'arrête à 1 écran sur les pages longues -->
        <div class="d-flex flex-column flex-shrink-0 p-3 bg-body-tertiary" style="min-height: calc(100vh - 60px); width: 320px"> 
            <div class="col-md-4">
                <h1>
                    <img src="./images/logobg.png" class="img-fluid" 
                         alt="Laboratoire Galaxy-Swiss Bourdin" 
                         title="Laboratoire Galaxy-Swiss Bourdin">
                </h1>
            </div>
            <hr>
            
                <ul  class="nav nav-pills flex-column mb-auto "> 
                    
                    <li <?php if ($uc  == 'accueilComptable') { ?>class="nav-link active text-white "  style="background-color:#ff8317"<?php } ?>>
                        <a <?php if ($uc  == 'accueilComptable') { ?> class=" nav-link text-white" href="index.php?uc=accueilComptable" <?php } else {?> href="index.php?uc=accueilComptable" class="nav-link"style="color:#ff8317 " <?php } ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-house-door-fill" viewBox="0 0 16 16" style="margin-bottom: 8px;">
                            <path d="M6.5 14.5v-3.505c0-.245.25-.495.5-.495h2c.25 0 .5.25.5.5v3.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5"/>
                            </svg>
                            Accueil
                        </a> 
                    </li> 
                    <li <?php if ($uc == 'validerFrais') { ?>class="nav-link active text-orange " style="background-color:#ff8317"<?php } ?>>
                        <a <?php if ($uc== 'validerFrais') { ?> class="nav-link text-white" <?php } ?> class="nav-link" href="index.php?uc=validerFrais&action=validerFrais"style="color:#ff8317 "> 
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16"style="margin-bottom: 8px;">
                            <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z"/>
                            </svg>
                            Valider les fiches de frais
                        </a> 
                    </li> 
                    <li <?php if ($uc == 'suiviFrais') { ?>class="nav-link active text-white " style="background-color:#ff8317"<?php } ?>>
                        <a <?php if ($uc== 'suiviFrais') { ?> class="nav-link text-white" <?php } ?> class="nav-link" href="index.php?uc=suiviFrais" style="color:#ff8317 " >
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-card-list" viewBox="0 0 16 16"style="margin-bottom: 6px;">
                            <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2z"/>
                            <path d="M5 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 5 8m0-2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m0 5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-1-5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0M4 8a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0m0 2.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0"/>
                            </svg>
                            Suivre le paiement des fiches de frais
                        </a> 
                    </li> 
                    <hr>
                    <li <?php if ($uc == 'deconnexion') { ?>class="active"<?php } ?>>
                        <button>
                        <a href="index.php?uc=deconnexion&action=demandeDeconnexion" class="nav-liv link-body-emphasis text-decoration-none align-items-center bi bi-card-list">   
                            <strong>Déconnexion</strong> 
                        </a>
                        </button> 
                    </li>
                </ul> 

        </div>


        <?php
    }
        ?>   
        
        <div class="container pt-5 pb-4">
        
            
