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
    <div id="imgS">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta charset="UTF-8">
        <title>Intranet du Laboratoire Galaxy-Swiss Bourdin</title> 
        <meta name="description" content="">
        <meta name="author" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="./styles/bootstrap/bootstrap.css" rel="stylesheet">
        <link href="./styles/style.css" rel="stylesheet">
    </div>
</head>
<body>
    <?php
    $uc = filter_input(INPUT_GET, 'uc', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if ($estConnecte) {
        ?>
    <div class="d-flex">
        <div class="d-flex flex-column flex-shrink-0 p-3 bg-body-tertiary" style="width: 280px; height: 300px"> 
            <div class="col-md-4">
                <h1>
                    <img src="./images/logo.jpg" class="img-responsive " 
                         alt="Laboratoire Galaxy-Swiss Bourdin" 
                         title="Laboratoire Galaxy-Swiss Bourdin">
                </h1>
            </div>
            <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none"> 

                <ul class="nav nav-pills flex-column mb-auto"> 

                    <li <?php if (!$uc || $uc == 'accueil') { ?>class="active" <?php } ?>>
                        <a href="index.php" class="nav-liv link-body-emphasis text-decoration-none"> 
                            <svg class="bi pe-none me-2d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" width="16" height="16" aria-hidden="true"><use xlink:href="#table"></use>
                            </svg>
                            Accueil
                        </a> 
                    </li> 
                    <li <?php if ($uc == 'gererFrais') { ?>class="active"<?php } ?>>
                        <a href="index.php?uc=gererFrais&action=saisirFrais" class="nav-liv link-body-emphasis text-decoration-none"> 
                            <svg class="bi pe-none me-2d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" width="16" height="16" aria-hidden="true"><use xlink:href="#grid"></use>
                            </svg>
                            Renseigner la fiche de frais
                        </a> 
                    </li> 
                    <li <?php if ($uc == 'etatFrais') { ?>class="active"<?php } ?>>
                        <a href="index.php?uc=etatFrais&action=selectionnerMois" class="nav-liv link-body-emphasis text-decoration-none">
                            <svg class="bi pe-none me-2d-flex align-items-center text-white text-decoration-none  aria-expanded="false" width="16" height="16" aria-hidden="true"><use xlink:href="#people-circle"></use>
                            </svg>
                            Afficher mes fiches de frais
                        </a> 
                    </li> 
                    <hr>
                    <li <?php if ($uc == 'deconnexion') { ?>class="active"<?php } ?>>
                        <a href="index.php?uc=deconnexion&action=demandeDeconnexion" class="nav-liv link-body-emphasis text-decoration-none d-flex align-items-center  ">   
                            <strong>Déconnexion</strong> 
                        </a>
                    </li>
                </ul> 

        </div>


        <?php
    }
        ?>   
        <div class="container pt-5 pb-4">
        <div class="header">
            <h1>  
                <img src="./images/logo.jpg"
                     class="img-responsive center-block"
                     alt="Laboratoire Galaxy-Swiss Bourdin"
                     title="Laboratoire Galaxy-Swiss Bourdin">
            </h1>
        </div>

