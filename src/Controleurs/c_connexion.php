<?php

/**
 * Gestion de la connexion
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
 */

use Outils\Utilitaires;

$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
if (!$uc) {
    $uc = 'demandeconnexion';
}

switch ($action) {
    case 'demandeConnexion':
        include PATH_VIEWS . 'v_connexion.php';
        break;
    
    case 'valideConnexion':
        $login = filter_input(INPUT_POST, 'login', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $mdp = (string) filter_input(INPUT_POST, 'mdp', FILTER_UNSAFE_RAW);
        $hashMdp = $pdo->getMdpRole($login);
        $utilisateur = $pdo->getInfosRole($login);
        if (!$hashMdp || !password_verify($mdp, $hashMdp) || !is_array($utilisateur)) {
            Utilitaires::ajouterErreur('Login ou mot de passe incorrect');
            include PATH_VIEWS . 'v_erreurs.php';
            include PATH_VIEWS . 'v_connexion.php';
        } else {
            $id = $utilisateur['id'];
            $nom = $utilisateur['nom'];
            $prenom = $utilisateur['prenom'];
            $role = $utilisateur['role'];
            Utilitaires::connecter($id, $nom, $prenom, $role);
           if ($utilisateur['role'] == 'visiteur') {
               header('Location: index.php?uc=accueil');
          
           }
           else{
               header('Location: index.php?uc=accueilComptable');
      
           }
        }
        break;
    default:
        include PATH_VIEWS . 'v_connexion.php';
        break;
}
