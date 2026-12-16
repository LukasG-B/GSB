<?php

/**
 * Classe d'accès aux données.
 *
 * PHP Version 8
 *
 * @category  PPE
 * @package   GSB
 * @author    Cheri Bibi - Réseau CERTA <contact@reseaucerta.org>
 * @author    José GIL <jgil@ac-nice.fr>
 * @copyright 2026 Réseau CERTA
 * @license   Réseau CERTA
 * @version   GIT: <0>
 * @link      http://www.php.net/manual/fr/book.pdo.php PHP Data Objects sur php.net
 */

/**
 * Classe d'accès aux données.
 *
 * Utilise les services de la classe PDO
 * pour l'application GSB
 * Les attributs sont tous statiques,
 * les 4 premiers pour la connexion
 * $connexion de type PDO
 * $instance qui contiendra l'unique instance de la classe
 *
 * PHP Version 8
 *
 * @category  PPE
 * @package   GSB
 * @author    Cheri Bibi - Réseau CERTA <contact@reseaucerta.org>
 * @author    José GIL <jgil@ac-nice.fr>
 * @copyright 2026 Réseau CERTA
 * @license   Réseau CERTA
 * @version   Release: 1.0
 * @link      http://www.php.net/manual/fr/book.pdo.php PHP Data Objects sur php.net
 */

namespace Modeles;

use PDO;
use Outils\Utilitaires;

require '../config/bdd.php';

class PdoGsb
{
    protected $connexion;
    private static $instance = null;

    /**
     * Constructeur privé, crée l'instance de PDO qui sera sollicitée
     * pour toutes les méthodes de la classe
     */
    private function __construct()
    {
        $this->connexion = new PDO(DB_DSN, DB_USER, DB_PWD);
        $this->connexion->query('SET CHARACTER SET utf8');
    }

    /**
     * Méthode destructeur appelée dès qu'il n'y a plus de référence sur un
     * objet donné, ou dans n'importe quel ordre pendant la séquence d'arrêt.
     */
    public function __destruct()
    {
        $this->connexion = null;
    }

    /**
     * Fonction statique qui crée l'unique instance de la classe
     * Appel : $instancePdoGsb = PdoGsb::getPdoGsb();
     *
     * @return l'unique objet de la classe PdoGsb
     */
    public static function getPdoGsb(): PdoGsb
    {
        if (self::$instance == null) {
            self::$instance = new PdoGsb();
        }
        return self::$instance;
    }

    /**
     * Retourne les informations d'un utilisateur (visiteur ou comptable) à partir de son login
     *
     * @param String $login Login de l'utilisateur
     *
     * @return array|bool l'id, le nom, le prénom et le rôle sous la forme d'un tableau associatif, ou false
     */
    public function getInfosRole($login): array | bool
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT visiteur.id AS id, visiteur.nom AS nom, visiteur.prenom AS prenom, "visiteur" AS role '
            . 'FROM visiteur '
            . 'WHERE visiteur.login = :unLogin '
            . 'UNION '
            . 'SELECT comptable.id AS id, comptable.nom AS nom, comptable.prenom AS prenom, "comptable" AS role '
            . 'FROM comptable '
            . 'WHERE comptable.login = :unLogin'
        );
        $requetePrepare->bindParam(':unLogin', $login, PDO::PARAM_STR);

        $requetePrepare->execute();
        return $requetePrepare->fetch();
    }

    /**
     * Retourne le mot de passe haché d'un utilisateur (visiteur ou comptable)
     *
     * @param String $login Login de l'utilisateur
     *
     * @return string|false Le hash stocké en base, ou false si le login est introuvable
     */
    public function getMdpRole($login): string | false
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT visiteur.mdp AS mdp '
            . 'FROM visiteur '
            . 'WHERE visiteur.login = :unLogin '
            . 'UNION '
            . 'SELECT comptable.mdp AS mdp '
            . 'FROM comptable '
            . 'WHERE comptable.login = :unLogin'
        );
        $requetePrepare->bindParam(':unLogin', $login, PDO::PARAM_STR);
        $requetePrepare->execute();
        $ligne = $requetePrepare->fetch(PDO::FETCH_OBJ);
        if (!$ligne || empty($ligne->mdp)) {
            return false;
        }
        return $ligne->mdp;
    }
    
    public function getLaRechercheDenom($recherche)
    {
        $requetePrepare = $this->connexion->prepare(
            "SELECT id, nom, prenom FROM visiteur "
            . "WHERE CONCAT(nom, ' ', prenom) LIKE :unerecherche "
            . "OR CONCAT(prenom, ' ', nom) LIKE :unerecherche "
            . 'ORDER BY nom, prenom'
        );
        $recherche = "%" . $recherche . "%";
        $requetePrepare->bindParam(':unerecherche', $recherche, PDO::PARAM_STR);
        $requetePrepare->execute();
        return $requetePrepare->fetchAll();
    }

    /**
     * Retourne la liste de tous les visiteurs (id, nom, prenom) triés par nom puis prénom
     *
     * @return array
     */
    public function getLesVisiteurs(): array
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT id, nom, prenom FROM visiteur ORDER BY nom, prenom'
        );
        $requetePrepare->execute();
        return $requetePrepare->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Retourne sous forme d'un tableau associatif toutes les lignes de frais
     * hors forfait concernées par les deux arguments.
     * La boucle foreach ne peut être utilisée ici car on procède
     * à une modification de la structure itérée - transformation du champ date-
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $mois       Mois sous la forme aaaamm
     *
     * @return tous les champs des lignes de frais hors forfait sous la forme
     * d'un tableau associatif
     */
    public function getLesFraisHorsForfait($idVisiteur, $mois): array
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT * FROM lignefraishorsforfait '
            . 'WHERE lignefraishorsforfait.idvisiteur = :unIdVisiteur '
            . 'AND lignefraishorsforfait.mois = :unMois'
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        $requetePrepare->execute();
        $lesLignes = $requetePrepare->fetchAll();
        $nbLignes = count($lesLignes);
        for ($i = 0; $i < $nbLignes; $i++) {
            $date = $lesLignes[$i]['date'];
            $lesLignes[$i]['date'] = Utilitaires::dateAnglaisVersFrancais($date);
        }
        return $lesLignes;
    }

    /**
     * Retourne le nombre de justificatif d'un visiteur pour un mois donné
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $mois       Mois sous la forme aaaamm
     *
     * @return le nombre entier de justificatifs
     */
    public function getNbjustificatifs($idVisiteur, $mois): int
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT fichefrais.nbjustificatifs as nb FROM fichefrais '
            . 'WHERE fichefrais.idvisiteur = :unIdVisiteur '
            . 'AND fichefrais.mois = :unMois'
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        $requetePrepare->execute();
        $laLigne = $requetePrepare->fetch();
        return $laLigne['nb'];
    }

    /**
     * Retourne sous forme d'un tableau associatif toutes les lignes de frais
     * au forfait concernées par les deux arguments
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $mois       Mois sous la forme aaaamm
     *
     * @return l'id, le libelle, la quantité et le montant unitaire sous la forme
     * d'un tableau associatif
     */
    public function getLesFraisForfait($idVisiteur, $mois): array
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT fraisforfait.id as idfrais, '
            . 'fraisforfait.libelle as libelle, '
            . "CASE WHEN fraisforfait.id = 'KM' AND vehicule.montant IS NOT NULL "
            . 'THEN vehicule.montant ELSE fraisforfait.montant END as montant, '
            . 'lignefraisforfait.quantite as quantite '
            . 'FROM lignefraisforfait '
            . 'INNER JOIN fraisforfait '
            . 'ON fraisforfait.id = lignefraisforfait.idfraisforfait '
            . 'INNER JOIN visiteur ON visiteur.id = lignefraisforfait.idvisiteur '
            . 'LEFT JOIN vehicule ON vehicule.id = visiteur.idvehicule '
            . 'WHERE lignefraisforfait.idvisiteur = :unIdVisiteur '
            . 'AND lignefraisforfait.mois = :unMois '
            . 'ORDER BY lignefraisforfait.idfraisforfait'
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        $requetePrepare->execute();
        return $requetePrepare->fetchAll();
    }

    /**
     * Retourne tous les types de véhicules disponibles avec leur tarif kilométrique
     *
     * @return array
     */
    public function getLesVehicules(): array
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT id, libelle, montant FROM vehicule ORDER BY montant ASC'
        );
        $requetePrepare->execute();
        return $requetePrepare->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne le véhicule déclaré par un visiteur (et son tarif kilométrique)
     *
     * @param String $idVisiteur ID du visiteur
     *
     * @return array|bool
     */
    public function getVehiculeVisiteur($idVisiteur): array | bool
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT vehicule.id, vehicule.libelle, vehicule.montant '
            . 'FROM visiteur '
            . 'INNER JOIN vehicule ON vehicule.id = visiteur.idvehicule '
            . 'WHERE visiteur.id = :unIdVisiteur'
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->execute();
        return $requetePrepare->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Met à jour le véhicule d'un visiteur
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $idVehicule Code du véhicule
     *
     * @return void
     */
    public function majVehiculeVisiteur($idVisiteur, $idVehicule): void
    {
        $requetePrepare = $this->connexion->prepare(
            'UPDATE visiteur '
            . 'SET idvehicule = :unIdVehicule '
            . 'WHERE id = :unIdVisiteur '
            . 'AND EXISTS (SELECT 1 FROM vehicule WHERE id = :unIdVehicule)'
        );
        $requetePrepare->bindParam(':unIdVehicule', $idVehicule, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->execute();
    }

    /**
     * Retourne tous les id de la table FraisForfait
     *
     * @return un tableau associatif
     */
    public function getLesIdFrais(): array
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT fraisforfait.id as idfrais '
            . 'FROM fraisforfait ORDER BY fraisforfait.id'
        );
        $requetePrepare->execute();
        return $requetePrepare->fetchAll();
    }

    /**
     * Met à jour la table ligneFraisForfait
     * Met à jour la table ligneFraisForfait pour un visiteur et
     * un mois donné en enregistrant les nouveaux montants
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $mois       Mois sous la forme aaaamm
     * @param Array  $lesFrais   tableau associatif de clé idFrais et
     *                           de valeur la quantité pour ce frais
     *
     * @return null
     */
    public function majFraisForfait($idVisiteur, $mois, $lesFrais): void
    {
        $lesCles = array_keys($lesFrais);
        foreach ($lesCles as $unIdFrais) {
            $qte = $lesFrais[$unIdFrais];
            $requetePrepare = $this->connexion->prepare(
                'UPDATE lignefraisforfait '
                . 'SET lignefraisforfait.quantite = :uneQte '
                . 'WHERE lignefraisforfait.idvisiteur = :unIdVisiteur '
                . 'AND lignefraisforfait.mois = :unMois '
                . 'AND lignefraisforfait.idfraisforfait = :idFrais'
            );
            $requetePrepare->bindParam(':uneQte', $qte, PDO::PARAM_INT);
            $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
            $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
            $requetePrepare->bindParam(':idFrais', $unIdFrais, PDO::PARAM_STR);
            $requetePrepare->execute();
        }
    }

    /**
     * Met à jour le nombre de justificatifs de la table ficheFrais
     * pour le mois et le visiteur concerné
     *
     * @param String  $idVisiteur      ID du visiteur
     * @param String  $mois            Mois sous la forme aaaamm
     * @param Integer $nbJustificatifs Nombre de justificatifs
     *
     * @return null
     */
    public function majNbJustificatifs($idVisiteur, $mois, $nbJustificatifs): void
    {
        $requetePrepare = $this->connexion->prepare(
            'UPDATE fichefrais '
            . 'SET nbjustificatifs = :unNbJustificatifs '
            . 'WHERE fichefrais.idvisiteur = :unIdVisiteur '
            . 'AND fichefrais.mois = :unMois'
        );
        $requetePrepare->bindParam(
            ':unNbJustificatifs',
            $nbJustificatifs,
            PDO::PARAM_INT
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        $requetePrepare->execute();
    }

    /**
     * Teste si un visiteur possède une fiche de frais pour le mois passé en argument
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $mois       Mois sous la forme aaaamm
     *
     * @return vrai ou faux
     */
    public function estPremierFraisMois($idVisiteur, $mois): bool
    {
        $boolReturn = false;
        $requetePrepare = $this->connexion->prepare(
            'SELECT fichefrais.mois FROM fichefrais '
            . 'WHERE fichefrais.mois = :unMois '
            . 'AND fichefrais.idvisiteur = :unIdVisiteur'
        );
        $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->execute();
        if (!$requetePrepare->fetch()) {
            $boolReturn = true;
        }
        return $boolReturn;
    }

    /**
     * Retourne le dernier mois en cours d'un visiteur
     *
     * @param String $idVisiteur ID du visiteur
     *
     * @return le mois sous la forme aaaamm
     */
    public function dernierMoisSaisi($idVisiteur): string
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT MAX(mois) as dernierMois '
            . 'FROM fichefrais '
            . 'WHERE fichefrais.idvisiteur = :unIdVisiteur'
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->execute();
        $laLigne = $requetePrepare->fetch();
        $dernierMois = $laLigne['dernierMois'];
        return $dernierMois;
    }

    /**
     * Crée une nouvelle fiche de frais et les lignes de frais au forfait
     * pour un visiteur et un mois donnés
     *
     * Récupère le dernier mois en cours de traitement, met à 'CL' son champs
     * idEtat, crée une nouvelle fiche de frais avec un idEtat à 'CR' et crée
     * les lignes de frais forfait de quantités nulles
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $mois       Mois sous la forme aaaamm
     *
     * @return null
     */
    public function creeNouvellesLignesFrais($idVisiteur, $mois): void
    {
        $dernierMois = $this->dernierMoisSaisi($idVisiteur);
        $laDerniereFiche = $this->getLesInfosFicheFrais($idVisiteur, $dernierMois);
        if ($laDerniereFiche['idEtat'] == 'CR') {
            $this->majEtatFicheFrais($idVisiteur, $dernierMois, 'CL');
        }
        $requetePrepare = $this->connexion->prepare(
            'INSERT INTO fichefrais (idvisiteur,mois,nbjustificatifs,'
            . 'montantvalide,datemodif,idetat) '
            . "VALUES (:unIdVisiteur,:unMois,0,0,now(),'CR')"
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        $requetePrepare->execute();
        $lesIdFrais = $this->getLesIdFrais();
        foreach ($lesIdFrais as $unIdFrais) {
            $requetePrepare = $this->connexion->prepare(
                'INSERT INTO lignefraisforfait (idvisiteur,mois,'
                . 'idfraisforfait,quantite) '
                . 'VALUES(:unIdVisiteur, :unMois, :idFrais, 0)'
            );
            $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
            $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
            $requetePrepare->bindParam(':idFrais', $unIdFrais['idfrais'], PDO::PARAM_STR);
            $requetePrepare->execute();
        }
    }

    /**
     * Crée un nouveau frais hors forfait pour un visiteur un mois donné
     * à partir des informations fournies en paramètre
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $mois       Mois sous la forme aaaamm
     * @param String $libelle    Libellé du frais
     * @param String $date       Date du frais au format français jj//mm/aaaa
     * @param Float  $montant    Montant du frais
     *
     * @return null
     */
    public function creeNouveauFraisHorsForfait($idVisiteur, $mois, $libelle, $date, $montant): void
    {
        $dateFr = Utilitaires::dateFrancaisVersAnglais($date);
        $requetePrepare = $this->connexion->prepare(
            'INSERT INTO lignefraishorsforfait '
            . 'VALUES (null, :unIdVisiteur,:unMois, :unLibelle, :uneDateFr,'
            . ':unMontant) '
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unLibelle', $libelle, PDO::PARAM_STR);
        $requetePrepare->bindParam(':uneDateFr', $dateFr, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMontant', $montant, PDO::PARAM_INT);
        $requetePrepare->execute();
    }

    /**
     * Supprime le frais hors forfait dont l'id est passé en argument
     *
     * @param String $idFrais ID du frais
     *
     * @return null
     */
    public function supprimerFraisHorsForfait($idFrais): void
    {
        $requetePrepare = $this->connexion->prepare(
            'DELETE FROM lignefraishorsforfait '
            . 'WHERE lignefraishorsforfait.id = :unIdFrais'
        );
        $requetePrepare->bindParam(':unIdFrais', $idFrais, PDO::PARAM_STR);
        $requetePrepare->execute();
    }

    /**
     * Retourne les mois pour lesquel un visiteur a une fiche de frais
     *
     * @param String $idVisiteur ID du visiteur
     *
     * @return un tableau associatif de clé un mois -aaaamm- et de valeurs
     *         l'année et le mois correspondant
     */
    public function getLesMoisDisponibles($idVisiteur): array
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT fichefrais.mois AS mois FROM fichefrais '
            . 'WHERE fichefrais.idvisiteur = :unIdVisiteur '
            . 'ORDER BY fichefrais.mois desc'
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->execute();
        $lesMois = array();
        while ($laLigne = $requetePrepare->fetch()) {
            $mois = $laLigne['mois'];
            $numAnnee = substr($mois, 0, 4);
            $numMois = substr($mois, 4, 2);
            $lesMois[] = array(
                'mois' => $mois,
                'numAnnee' => $numAnnee,
                'numMois' => $numMois
            );
        }
        return $lesMois;
    }

    /**
     * Retourne les informations d'une fiche de frais d'un visiteur pour un
     * mois donné
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $mois       Mois sous la forme aaaamm
     *
     * @return un tableau avec des champs de jointure entre une fiche de frais
     *         et la ligne d'état
     */
    public function getLesInfosFicheFrais($idVisiteur, $mois): array
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT fichefrais.idetat as idEtat, '
            . 'fichefrais.datemodif as dateModif,'
            . 'fichefrais.nbjustificatifs as nbJustificatifs, '
            . 'fichefrais.montantvalide as montantValide, '
            . 'etat.libelle as libEtat '
            . 'FROM fichefrais '
            . 'INNER JOIN etat ON fichefrais.idetat = etat.id '
            . 'WHERE fichefrais.idvisiteur = :unIdVisiteur '
            . 'AND fichefrais.mois = :unMois'
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        $requetePrepare->execute();
        $laLigne = $requetePrepare->fetch();
        return $laLigne;
    }

    /**
     * Modifie l'état et la date de modification d'une fiche de frais.
     * Modifie le champ idEtat et met la date de modif à aujourd'hui.
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $mois       Mois sous la forme aaaamm
     * @param String $etat       Nouvel état de la fiche de frais
     *
     * @return null
     */
    public function majEtatFicheFrais($idVisiteur, $mois, $etat): void
    {
        if ($etat === 'MP') {
            $requeteEtat = $this->connexion->prepare(
                "INSERT IGNORE INTO etat (id, libelle) VALUES ('MP', 'Mise en paiement')"
            );
            $requeteEtat->execute();
        }
        $requetePrepare = $this->connexion->prepare(
            'UPDATE fichefrais '
            . 'SET idetat = :unEtat, datemodif = now() '
            . 'WHERE fichefrais.idvisiteur = :unIdVisiteur '
            . 'AND fichefrais.mois = :unMois'
        );
        $requetePrepare->bindParam(':unEtat', $etat, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        $requetePrepare->execute();
    }

    /**
     * Modifie une ligne de frais hors forfait
     *
     * @param int    $idFrais  ID de la ligne hors forfait
     * @param string $libelle  Libellé
     * @param string $date     Date jj/mm/aaaa ou aaaa-mm-jj
     * @param float  $montant  Montant
     * @return void
     */
    public function majFraisHorsForfait($idFrais, $libelle, $date, $montant): void
    {
        if (str_contains($date, '/')) {
            $date = Utilitaires::dateFrancaisVersAnglais($date);
        }
        $requetePrepare = $this->connexion->prepare(
            'UPDATE lignefraishorsforfait '
            . 'SET libelle = :unLibelle, date = :uneDate, montant = :unMontant '
            . 'WHERE id = :unIdFrais'
        );
        $requetePrepare->bindParam(':unLibelle', $libelle, PDO::PARAM_STR);
        $requetePrepare->bindParam(':uneDate', $date, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMontant', $montant, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unIdFrais', $idFrais, PDO::PARAM_INT);
        $requetePrepare->execute();
    }

    /**
     * Refuse une ligne de frais hors forfait en préfixant le libellé par "REFUSE : "
     * sans supprimer la ligne
     *
     * @param int $idFrais ID de la ligne hors forfait
     *
     * @return void
     */
    public function refuserFraisHorsForfait($idFrais): void
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT libelle FROM lignefraishorsforfait WHERE id = :unIdFrais'
        );
        $requetePrepare->bindParam(':unIdFrais', $idFrais, PDO::PARAM_INT);
        $requetePrepare->execute();
        $ligne = $requetePrepare->fetch();
        if ($ligne) {
            $libelle = $ligne['libelle'];
            if (!str_starts_with($libelle, 'REFUSE : ')) {
                $nouveauLibelle = mb_substr('REFUSE : ' . $libelle, 0, 100, 'UTF-8');
                $requetePrepare = $this->connexion->prepare(
                    'UPDATE lignefraishorsforfait SET libelle = :unLibelle WHERE id = :unIdFrais'
                );
                $requetePrepare->bindParam(':unLibelle', $nouveauLibelle, PDO::PARAM_STR);
                $requetePrepare->bindParam(':unIdFrais', $idFrais, PDO::PARAM_INT);
                $requetePrepare->execute();
            }
        }
    }

    /**
     * Reporte une ligne de frais hors forfait sur le mois suivant
     * Crée la fiche du mois suivant à l'état 'CR' avec des forfaits à 0 si elle n'existe pas,
     * ajoute la ligne au mois suivant et la supprime de la fiche courante
     *
     * @param int $idFrais ID de la ligne hors forfait
     *
     * @return string|false Le mois suivant (aaaamm) ou false si la ligne est introuvable
     */
    public function reporterFraisHorsForfait($idFrais): string|false
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT idvisiteur, mois, libelle, date, montant '
            . 'FROM lignefraishorsforfait WHERE id = :unIdFrais'
        );
        $requetePrepare->bindParam(':unIdFrais', $idFrais, PDO::PARAM_INT);
        $requetePrepare->execute();
        $ligne = $requetePrepare->fetch();
        if (!$ligne || str_starts_with($ligne['libelle'], 'REFUSE')) {
            return false;
        }

        $idVisiteur = $ligne['idvisiteur'];
        $mois = $ligne['mois'];
        $annee = (int) substr($mois, 0, 4);
        $numMois = (int) substr($mois, 4, 2);
        if ($numMois === 12) {
            $annee++;
            $numMois = 1;
        } else {
            $numMois++;
        }
        $moisSuivant = sprintf('%04d%02d', $annee, $numMois);

        if ($this->estPremierFraisMois($idVisiteur, $moisSuivant)) {
            $requetePrepare = $this->connexion->prepare(
                'INSERT INTO fichefrais (idvisiteur, mois, nbjustificatifs, montantvalide, datemodif, idetat) '
                . "VALUES (:unIdVisiteur, :unMois, 0, 0, now(), 'CR')"
            );
            $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
            $requetePrepare->bindParam(':unMois', $moisSuivant, PDO::PARAM_STR);
            $requetePrepare->execute();

            $lesIdFrais = $this->getLesIdFrais();
            foreach ($lesIdFrais as $unIdFrais) {
                $requetePrepare = $this->connexion->prepare(
                    'INSERT INTO lignefraisforfait (idvisiteur, mois, idfraisforfait, quantite) '
                    . 'VALUES (:unIdVisiteur, :unMois, :idFrais, 0)'
                );
                $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
                $requetePrepare->bindParam(':unMois', $moisSuivant, PDO::PARAM_STR);
                $requetePrepare->bindParam(':idFrais', $unIdFrais['idfrais'], PDO::PARAM_STR);
                $requetePrepare->execute();
            }
        }

        $requetePrepare = $this->connexion->prepare(
            'INSERT INTO lignefraishorsforfait (idvisiteur, mois, libelle, date, montant) '
            . 'VALUES (:unIdVisiteur, :unMois, :unLibelle, :uneDate, :unMontant)'
        );
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMois', $moisSuivant, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unLibelle', $ligne['libelle'], PDO::PARAM_STR);
        $requetePrepare->bindParam(':uneDate', $ligne['date'], PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMontant', $ligne['montant'], PDO::PARAM_STR);
        $requetePrepare->execute();

        $this->supprimerFraisHorsForfait($idFrais);

        return $moisSuivant;
    }

    /**
     * Calcule le montant total validé d'une fiche de frais
     * (frais forfaitisés + frais hors forfait non refusés)
     *
     * @param String $idVisiteur ID du visiteur
     * @param String $mois       Mois sous la forme aaaamm
     *
     * @return float
     */
    public function calculerMontantTotal($idVisiteur, $mois): float
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT SUM('
            . 'lignefraisforfait.quantite * ('
            . "CASE WHEN fraisforfait.id = 'KM' AND vehicule.montant IS NOT NULL "
            . 'THEN vehicule.montant ELSE fraisforfait.montant END'
            . ')) AS total '
            . 'FROM lignefraisforfait '
            . 'INNER JOIN fraisforfait ON lignefraisforfait.idfraisforfait = fraisforfait.id '
            . 'INNER JOIN visiteur ON visiteur.id = lignefraisforfait.idvisiteur '
            . 'LEFT JOIN vehicule ON vehicule.id = visiteur.idvehicule '
            . 'WHERE lignefraisforfait.idvisiteur = :idVisiteur AND lignefraisforfait.mois = :mois'
        );
        $requetePrepare->bindParam(':idVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':mois', $mois, PDO::PARAM_STR);
        $requetePrepare->execute();
        $totalForfait = (float) $requetePrepare->fetchColumn();

        $requetePrepare = $this->connexion->prepare(
            'SELECT SUM(montant) AS total '
            . 'FROM lignefraishorsforfait '
            . 'WHERE idvisiteur = :idVisiteur AND mois = :mois '
            . 'AND libelle NOT LIKE "REFUSE%"'
        );
        $requetePrepare->bindParam(':idVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':mois', $mois, PDO::PARAM_STR);
        $requetePrepare->execute();
        $totalHorsForfait = (float) $requetePrepare->fetchColumn();

        return round($totalForfait + $totalHorsForfait, 2);
    }

    /**
     * Valide une fiche de frais : passe l'état à 'VA', enregistre le montant validé
     * et met à jour la date de modification à aujourd'hui
     *
     * @param string $idVisiteur     ID du visiteur
     * @param string $mois           Mois sous la forme aaaamm
     * @param float  $montantValide  Montant total validé
     * @return void
     */
    public function validerFicheFrais($idVisiteur, $mois, $montantValide): void
    {
        $requetePrepare = $this->connexion->prepare(
            'UPDATE fichefrais '
            . 'SET idetat = "VA", datemodif = now(), montantvalide = :unMontant '
            . 'WHERE fichefrais.idvisiteur = :unIdVisiteur '
            . 'AND fichefrais.mois = :unMois'
        );
        $requetePrepare->bindParam(':unMontant', $montantValide, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        $requetePrepare->execute();
    }

    /**
     * Retourne les visiteurs ayant au moins une fiche validée ('VA') ou mise en paiement ('MP')
     *
     * @param String $recherche Texte optionnel sur le nom ou prénom
     * @param String $mois      Mois optionnel au format aaaamm
     *
     * @return array
     */
    public function getLesVisiteursSuiviPaiement($recherche = '', $mois = ''): array
    {
        $sql = 'SELECT DISTINCT visiteur.id, visiteur.nom, visiteur.prenom '
            . 'FROM visiteur '
            . 'INNER JOIN fichefrais ON visiteur.id = fichefrais.idvisiteur '
            . "WHERE fichefrais.idetat IN ('VA', 'MP') ";

        if ($recherche !== '') {
            $sql .= "AND (CONCAT(visiteur.nom, ' ', visiteur.prenom) LIKE :uneRecherche "
                . "OR CONCAT(visiteur.prenom, ' ', visiteur.nom) LIKE :uneRecherche) ";
        }
        if ($mois !== '') {
            $sql .= 'AND fichefrais.mois = :unMois ';
        }

        $sql .= 'ORDER BY visiteur.nom, visiteur.prenom';

        $requetePrepare = $this->connexion->prepare($sql);
        if ($recherche !== '') {
            $motCle = '%' . $recherche . '%';
            $requetePrepare->bindParam(':uneRecherche', $motCle, PDO::PARAM_STR);
        }
        if ($mois !== '') {
            $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        }
        $requetePrepare->execute();
        return $requetePrepare->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne la liste des mois qui ont au moins une fiche validée ('VA') ou mise en paiement ('MP')
     *
     * @return array
     */
    public function getLesMoisSuiviPaiement(): array
    {
        $requetePrepare = $this->connexion->prepare(
            'SELECT DISTINCT fichefrais.mois AS mois '
            . 'FROM fichefrais '
            . "WHERE fichefrais.idetat IN ('VA', 'MP') "
            . 'ORDER BY fichefrais.mois DESC'
        );
        $requetePrepare->execute();
        $lesMois = array();
        while ($laLigne = $requetePrepare->fetch()) {
            $mois = $laLigne['mois'];
            $lesMois[] = array(
                'mois' => $mois,
                'numAnnee' => substr($mois, 0, 4),
                'numMois' => substr($mois, 4, 2)
            );
        }
        return $lesMois;
    }

    /**
     * Retourne les fiches de frais validées ('VA') ou mises en paiement ('MP'),
     * filtrées optionnellement par nom, mois, ID visiteur ou état précis
     *
     * @param String $rechercheVisiteur Nom ou prénom à rechercher
     * @param String $mois              Mois au format aaaamm
     * @param String $idVisiteur        ID exact du visiteur
     * @param String $etat              Code état ('VA' ou 'MP') optionnel
     *
     * @return array
     */
    public function getLesFichesEnAttentePaiement($rechercheVisiteur = '', $mois = '', $idVisiteur = '', $etat = ''): array
    {
        $sql = 'SELECT fichefrais.idvisiteur AS idVisiteur, visiteur.nom AS nom, '
            . 'visiteur.prenom AS prenom, fichefrais.mois AS mois, '
            . 'fichefrais.montantvalide AS montantValide, '
            . 'fichefrais.datemodif AS dateModif, '
            . 'fichefrais.idetat AS idEtat, etat.libelle AS libEtat '
            . 'FROM fichefrais '
            . 'INNER JOIN visiteur ON fichefrais.idvisiteur = visiteur.id '
            . 'INNER JOIN etat ON fichefrais.idetat = etat.id ';

        if ($etat !== '') {
            $sql .= 'WHERE fichefrais.idetat = :unEtat ';
        } else {
            $sql .= "WHERE fichefrais.idetat IN ('VA', 'MP') ";
        }

        if ($idVisiteur !== '') {
            $sql .= 'AND fichefrais.idvisiteur = :unIdVisiteur ';
        } elseif ($rechercheVisiteur !== '') {
            $sql .= "AND (CONCAT(visiteur.nom, ' ', visiteur.prenom) LIKE :uneRecherche "
                . "OR CONCAT(visiteur.prenom, ' ', visiteur.nom) LIKE :uneRecherche) ";
        }
        if ($mois !== '') {
            $sql .= 'AND fichefrais.mois = :unMois ';
        }

        $sql .= 'ORDER BY fichefrais.mois DESC, visiteur.nom ASC, visiteur.prenom ASC';

        $requetePrepare = $this->connexion->prepare($sql);
        if ($etat !== '') {
            $requetePrepare->bindParam(':unEtat', $etat, PDO::PARAM_STR);
        }
        if ($idVisiteur !== '') {
            $requetePrepare->bindParam(':unIdVisiteur', $idVisiteur, PDO::PARAM_STR);
        } elseif ($rechercheVisiteur !== '') {
            $motCle = '%' . $rechercheVisiteur . '%';
            $requetePrepare->bindParam(':uneRecherche', $motCle, PDO::PARAM_STR);
        }
        if ($mois !== '') {
            $requetePrepare->bindParam(':unMois', $mois, PDO::PARAM_STR);
        }
        $requetePrepare->execute();
        return $requetePrepare->fetchAll(PDO::FETCH_ASSOC);
    }
}
