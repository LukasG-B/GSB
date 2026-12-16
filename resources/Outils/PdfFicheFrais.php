<?php

/**
 * Génération des fiches de frais au format PDF (FPDF) avec cache Green-IT
 *
 * PHP Version 8
 *
 * @category  PPE
 * @package   GSB
 * @author    Lukas Godayol-Bonay
 * @copyright 2026 Réseau CERTA
 * @license   Réseau CERTA
 * @version   GIT: <0>
 * @link      http://www.reseaucerta.org Contexte « Laboratoire GSB »
 */

namespace Outils;

require_once __DIR__ . '/../PDF/fpdf.php';

class PdfFicheFrais
{
    private const CACHE_DIR = __DIR__ . '/../PDF/cache/';
    private const LOGO_PATH = __DIR__ . '/../../public/images/logo.jpg';

    /**
     * Retourne le chemin absolu du PDF en cache pour un visiteur et un mois donnés
     *
     * @param string $idVisiteur ID du visiteur
     * @param string $mois       Mois au format aaaamm
     *
     * @return string
     */
    public static function getCheminCache(string $idVisiteur, string $mois): string
    {
        $idPropre = preg_replace('/[^a-zA-Z0-9_-]/', '', $idVisiteur);
        $moisPropre = preg_replace('/[^0-9]/', '', $mois);
        return self::CACHE_DIR . 'fiche_' . $idPropre . '_' . $moisPropre . '.pdf';
    }

    /**
     * Supprime le PDF en cache lorsqu'une fiche est modifiée afin d'éviter un PDF périmé
     *
     * @param string $idVisiteur ID du visiteur
     * @param string $mois       Mois au format aaaamm
     *
     * @return void
     */
    public static function invaliderCache(string $idVisiteur, string $mois): void
    {
        $chemin = self::getCheminCache($idVisiteur, $mois);
        if (is_file($chemin)) {
            @unlink($chemin);
        }
    }

    /**
     * Retourne le PDF en cache s'il existe déjà, sinon le génère une seule et unique fois
     *
     * @param string $idVisiteur       ID du visiteur
     * @param string $nom              Nom du visiteur
     * @param string $prenom           Prénom du visiteur
     * @param string $mois             Mois au format aaaamm
     * @param array  $infosFiche       Informations générales de la fiche
     * @param array  $fraisForfait     Lignes de frais forfaitisés
     * @param array  $fraisHorsForfait Lignes de frais hors forfait
     * @param float  $montantTotal     Montant total calculé (hors lignes refusées)
     *
     * @return string Chemin vers le fichier PDF prêt à être envoyé
     */
    public static function genererOuRecuperer(
        string $idVisiteur,
        string $nom,
        string $prenom,
        string $mois,
        array $infosFiche,
        array $fraisForfait,
        array $fraisHorsForfait,
        float $montantTotal
    ): string {
        $chemin = self::getCheminCache($idVisiteur, $mois);
        if (is_file($chemin)) {
            return $chemin;
        }

        if (!is_dir(self::CACHE_DIR)) {
            mkdir(self::CACHE_DIR, 0775, true);
        }

        $pdf = new \FPDF('P', 'mm', 'A4');
        $pdf->SetMargins(15, 10, 15);
        $pdf->SetAutoPageBreak(false);
        $pdf->AddPage();

        if (is_file(self::LOGO_PATH)) {
            $pdf->Image(self::LOGO_PATH, 89, 8, 32);
        }

        $xCadre = 15;
        $yCadre = 32;
        $wCadre = 180;

        // En-tête encadré du document
        $pdf->SetDrawColor(80, 80, 80);
        $pdf->SetLineWidth(0.3);
        $pdf->Rect($xCadre, $yCadre, $wCadre, 17);

        $pdf->SetXY($xCadre, $yCadre + 2.5);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetTextColor(31, 78, 121);
        $pdf->Cell($wCadre, 6, self::encode('ETAT DE FRAIS ENGAGES'), 0, 1, 'C');

        $pdf->SetX($xCadre);
        $pdf->SetFont('Arial', 'I', 8.5);
        $pdf->SetTextColor(47, 85, 151);
        $pdf->Cell(
            $wCadre,
            5,
            self::encode("A retourner accompagné des justificatifs au plus tard le 10 du mois qui suit l'engagement des frais"),
            0,
            1,
            'C'
        );

        // Bloc Visiteur / Mois
        $yInfo = 53;
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(47, 85, 151);
        $pdf->SetXY(22, $yInfo);
        $pdf->Cell(28, 6, self::encode('Visiteur'), 0, 0, 'L');

        $pdf->SetFont('Times', '', 10);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(52, $yInfo);
        $pdf->Cell(22, 6, self::encode('Matricule'), 0, 0, 'L');
        $pdf->SetXY(75, $yInfo);
        $pdf->Cell(110, 6, self::encode($idVisiteur), 0, 0, 'L');
        $pdf->Line(75, $yInfo + 5.5, 187, $yInfo + 5.5);

        $yNom = $yInfo + 8;
        $pdf->SetXY(52, $yNom);
        $pdf->Cell(22, 6, self::encode('Nom'), 0, 0, 'L');
        $nomComplet = trim(mb_strtoupper($nom, 'UTF-8') . ' ' . $prenom);
        $pdf->SetXY(75, $yNom);
        $pdf->Cell(110, 6, self::encode($nomComplet), 0, 0, 'L');
        $pdf->Line(75, $yNom + 5.5, 187, $yNom + 5.5);

        $yMois = $yNom + 9;
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(47, 85, 151);
        $pdf->SetXY(22, $yMois);
        $pdf->Cell(28, 6, self::encode('Mois'), 0, 0, 'L');

        $numAnnee = substr($mois, 0, 4);
        $numMois = substr($mois, 4, 2);
        $libMois = self::formaterMois($numMois, $numAnnee);
        $pdf->SetFont('Times', '', 10);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(52, $yMois);
        $pdf->Cell(48, 6, self::encode($libMois), 0, 0, 'L');
        $pdf->Line(52, $yMois + 5.5, 102, $yMois + 5.5);

        $dateModif = Utilitaires::dateAnglaisVersFrancais((string) $infosFiche['dateModif']);
        $etatTexte = 'Etat : ' . $infosFiche['libEtat'] . ' (' . $dateModif . ')';
        $pdf->SetXY(108, $yMois);
        $pdf->Cell(79, 6, self::encode($etatTexte), 0, 0, 'R');

        // Tableau 1 : Frais forfaitaires
        $xTable = 22;
        $yCur = $yMois + 11;
        $wColsForfait = array(54, 28, 44, 40);
        $hRow = 7;

        $pdf->SetDrawColor(47, 85, 151);
        $pdf->SetFont('Times', 'BI', 10);
        $pdf->SetTextColor(47, 85, 151);

        $pdf->SetXY($xTable, $yCur);
        $pdf->Cell($wColsForfait[0], $hRow, '', 1, 0, 'L');
        self::ecrireAvecExposant($pdf, $xTable + 2, $yCur + 1.5, 'Frais', '1', ' Forfaitaires', 10);

        $pdf->SetXY($xTable + $wColsForfait[0], $yCur);
        $pdf->Cell($wColsForfait[1], $hRow, self::encode('Quantité'), 1, 0, 'C');

        $xColUnit = $xTable + $wColsForfait[0] + $wColsForfait[1];
        $pdf->SetXY($xColUnit, $yCur);
        $pdf->Cell($wColsForfait[2], $hRow, '', 1, 0, 'C');
        self::ecrireAvecExposant($pdf, $xColUnit + 6, $yCur + 1.5, 'Montant unitaire', '2', '', 10);

        $pdf->SetXY($xColUnit + $wColsForfait[2], $yCur);
        $pdf->Cell($wColsForfait[3], $hRow, self::encode('Total'), 1, 1, 'C');

        $yCur += $hRow;
        $pdf->SetFont('Times', '', 10);
        $pdf->SetTextColor(0, 0, 0);

        foreach ($fraisForfait as $unFrais) {
            $quantite = (int) $unFrais['quantite'];
            $prixUnitaire = (float) $unFrais['montant'];
            $totalLigne = $quantite * $prixUnitaire;

            $pdf->SetXY($xTable, $yCur);
            $pdf->Cell($wColsForfait[0], $hRow, '', 1, 0, 'L');
            if ($unFrais['idfrais'] === 'KM') {
                self::ecrireAvecExposant($pdf, $xTable + 2, $yCur + 1.5, $unFrais['libelle'], '3', '', 10);
            } else {
                $pdf->SetXY($xTable + 1.5, $yCur);
                $pdf->Cell($wColsForfait[0] - 2, $hRow, self::encode($unFrais['libelle']), 0, 0, 'L');
            }

            $nbDecimales = ($unFrais['idfrais'] === 'KM') ? 3 : 2;
            $pdf->SetXY($xTable + $wColsForfait[0], $yCur);
            $pdf->Cell($wColsForfait[1], $hRow, (string) $quantite, 1, 0, 'R');
            $pdf->Cell(
                $wColsForfait[2],
                $hRow,
                number_format($prixUnitaire, $nbDecimales, '.', ' '),
                1,
                0,
                'R'
            );
            $pdf->Cell(
                $wColsForfait[3],
                $hRow,
                number_format($totalLigne, 2, '.', ' ') . ' ' . chr(128),
                1,
                1,
                'R'
            );
            $yCur += $hRow;
        }

        // Sous-titre Autres Frais
        $yCur += 2;
        $pdf->SetFont('Times', 'BI', 10);
        $pdf->SetTextColor(47, 85, 151);
        $xAutres = $xCadre + ($wCadre - $pdf->GetStringWidth('Autres Frais')) / 2 - 1;
        self::ecrireAvecExposant($pdf, $xAutres, $yCur, 'Autres Frais', '4', '', 10);
        $yCur += 6;

        // Tableau 2 : Frais hors forfait
        $wColsHf = array(28, 98, 40);
        $pdf->SetXY($xTable, $yCur);
        $pdf->Cell($wColsHf[0], $hRow, self::encode('Date'), 1, 0, 'C');
        $pdf->Cell($wColsHf[1], $hRow, self::encode('Libellé'), 1, 0, 'C');
        $pdf->Cell($wColsHf[2], $hRow, self::encode('Montant'), 1, 1, 'C');
        $yCur += $hRow;

        $pdf->SetFont('Times', '', 10);
        $pdf->SetTextColor(0, 0, 0);

        $nbLignesAffichees = 0;
        foreach ($fraisHorsForfait as $unHf) {
            // Saut de page propre si beaucoup de lignes hors forfait
            if ($yCur > 260) {
                $pdf->SetDrawColor(80, 80, 80);
                $pdf->Rect($xCadre, $yCadre, $wCadre, ($yCur + 4) - $yCadre);
                $pdf->AddPage();
                $yCadre = 15;
                $yCur = 20;
                $pdf->SetDrawColor(47, 85, 151);
                $pdf->SetFont('Times', 'BI', 10);
                $pdf->SetTextColor(47, 85, 151);
                $pdf->SetXY($xTable, $yCur);
                $pdf->Cell($wColsHf[0], $hRow, self::encode('Date'), 1, 0, 'C');
                $pdf->Cell($wColsHf[1], $hRow, self::encode('Libellé'), 1, 0, 'C');
                $pdf->Cell($wColsHf[2], $hRow, self::encode('Montant'), 1, 1, 'C');
                $yCur += $hRow;
                $pdf->SetFont('Times', '', 10);
                $pdf->SetTextColor(0, 0, 0);
            }

            $libelleHf = mb_strimwidth((string) $unHf['libelle'], 0, 58, '...', 'UTF-8');
            $montantHf = number_format((float) $unHf['montant'], 2, '.', ' ') . ' ' . chr(128);

            $pdf->SetXY($xTable, $yCur);
            $pdf->Cell($wColsHf[0], $hRow, self::encode((string) $unHf['date']), 1, 0, 'C');
            $pdf->Cell($wColsHf[1], $hRow, self::encode($libelleHf), 1, 0, 'L');
            $pdf->Cell($wColsHf[2], $hRow, $montantHf, 1, 1, 'R');
            $yCur += $hRow;
            $nbLignesAffichees++;
        }

        while ($nbLignesAffichees < 4) {
            $pdf->SetXY($xTable, $yCur);
            $pdf->Cell($wColsHf[0], $hRow, '', 1, 0, 'C');
            $pdf->Cell($wColsHf[1], $hRow, '', 1, 0, 'L');
            $pdf->Cell($wColsHf[2], $hRow, '', 1, 1, 'R');
            $yCur += $hRow;
            $nbLignesAffichees++;
        }

        // Ligne Total général + justificatifs
        $pdf->SetFont('Times', 'B', 10);
        $pdf->SetTextColor(47, 85, 151);
        $nbJustif = (int) $infosFiche['nbJustificatifs'];
        $resumeTotal = 'TOTAL (' . $nbJustif . ' justificatif' . ($nbJustif > 1 ? 's' : '') . ')';
        $pdf->SetXY($xTable, $yCur);
        $pdf->Cell($wColsHf[0] + $wColsHf[1], $hRow, self::encode($resumeTotal), 1, 0, 'R');
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(
            $wColsHf[2],
            $hRow,
            number_format($montantTotal, 2, '.', ' ') . ' ' . chr(128),
            1,
            1,
            'R'
        );
        $yCur += $hRow;

        // Fermeture du cadre principal
        $yFinCadre = $yCur + 5;
        $pdf->SetDrawColor(80, 80, 80);
        $pdf->Rect($xCadre, $yCadre, $wCadre, $yFinCadre - $yCadre);

        // Signature sous le cadre à droite
        $pdf->SetFont('Times', 'BI', 10);
        $pdf->SetTextColor(47, 85, 151);
        $pdf->SetXY(150, $yFinCadre + 4);
        $pdf->Cell(40, 6, self::encode('Signature'), 0, 1, 'R');

        // Notes de bas de page (nouvelle page si le tableau était très long)
        $yNotes = $yFinCadre + 20;
        if ($yNotes > 234) {
            $pdf->AddPage();
            $yNotes = 225;
        } elseif ($yNotes < 230) {
            $yNotes = 230;
        }

        self::dessinerNotesBasDePage($pdf, $yNotes);

        $pdf->Output('F', $chemin);
        return $chemin;
    }

    /**
     * Envoie le fichier PDF au navigateur pour téléchargement
     *
     * @param string $cheminFichier Chemin du PDF sur le disque
     * @param string $mois          Mois aaaamm
     * @param string $nom           Nom du visiteur
     *
     * @return void
     */
    public static function envoyerPdfAuNavigateur(string $cheminFichier, string $mois, string $nom): void
    {
        $nomFichier = 'REMBOURSEMENT_FRAIS_' . $mois . '-' . self::nettoyerNomFichier($nom) . '.pdf';

        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $nomFichier . '"');
        header('Content-Length: ' . filesize($cheminFichier));
        header('Cache-Control: private, max-age=0, must-revalidate');
        readfile($cheminFichier);
    }

    /**
     * Dessine les 4 notes de bas de page du modèle GSB
     *
     * @param \FPDF $pdf    Instance FPDF
     * @param float $yStart Position verticale de départ
     *
     * @return void
     */
    private static function dessinerNotesBasDePage(\FPDF $pdf, float $yStart): void
    {
        $pdf->SetDrawColor(80, 80, 80);
        $pdf->Line(15, $yStart, 195, $yStart);

        $y = $yStart + 2;
        $x = 18;
        $w = 174;
        $hLine = 3.8;

        $pdf->SetTextColor(20, 20, 20);
        self::ecrireNoteNumerotee(
            $pdf,
            $x,
            $y,
            $w,
            $hLine,
            '1',
            "Les frais forfaitaires doivent être justifiés par une facture acquittée faisant apparaître le montant de TVA. "
            . "Ces documents ne sont pas à joindre à l'état de frais mais doivent être conservés pendant trois années. "
            . 'Ils peuvent être contrôlés par le délégué régional ou le service comptable'
        );

        $y = $pdf->GetY();
        self::ecrireNoteNumerotee($pdf, $x, $y, $w, $hLine, '2', 'Tarifs en vigueur au 01/09/2026');

        $y = $pdf->GetY();
        self::ecrireNoteNumerotee(
            $pdf,
            $x,
            $y,
            $w,
            $hLine,
            '3',
            'Prix au kilomètre selon la puissance du véhicule déclaré auprès des services comptables'
        );

        $y = $pdf->GetY();
        $baremes = array(
            array('(Véhicule 4CV Diesel)', '0.529 ' . chr(128) . ' / Km'),
            array('(Véhicule 5/6CV Diesel)', '0.606 ' . chr(128) . ' / Km'),
            array('(Véhicule 4CV Essence)', '0.636 ' . chr(128) . ' / Km'),
            array('(Véhicule 5/6CV Essence)', '0.665 ' . chr(128) . ' / Km'),
        );
        $pdf->SetFont('Times', '', 8);
        foreach ($baremes as $ligne) {
            $pdf->SetXY($x + 12, $y);
            $pdf->Cell(42, $hLine, chr(149) . '  ' . self::encode($ligne[0]), 0, 0, 'L');
            $pdf->Cell(30, $hLine, $ligne[1], 0, 1, 'L');
            $y += $hLine;
        }

        self::ecrireNoteNumerotee(
            $pdf,
            $x,
            $y,
            $w,
            $hLine,
            '4',
            'Tout frais « hors forfait » doit être dûment justifié par l\'envoi d\'une facture acquittée faisant apparaître le montant de TVA'
        );
    }

    /**
     * Ecrit un texte suivi d'un exposant numérique puis d'une suite éventuelle
     *
     * @param \FPDF  $pdf      Instance FPDF
     * @param float  $x        Position X
     * @param float  $y        Position Y
     * @param string $avant    Texte avant l'exposant
     * @param string $exposant Numéro en exposant
     * @param string $apres    Texte après l'exposant
     *
     * @return void
     */
    private static function ecrireAvecExposant(
        \FPDF $pdf,
        float $x,
        float $y,
        string $avant,
        string $exposant,
        string $apres,
        float $fontSize = 10
    ): void {
        $avantEnc = self::encode($avant);
        $apresEnc = self::encode($apres);
        $pdf->SetXY($x, $y);
        $pdf->Write(4, $avantEnc);

        $xExp = $pdf->GetX();
        $yExp = $pdf->GetY();

        $pdf->SetFontSize(max(6, $fontSize - 3));
        $pdf->SetXY($xExp, $yExp - 1.2);
        $pdf->Write(4, $exposant);

        $xSuite = $pdf->GetX();
        $pdf->SetFontSize($fontSize);
        $pdf->SetXY($xSuite, $yExp);
        if ($apresEnc !== '') {
            $pdf->Write(4, $apresEnc);
        }
    }

    /**
     * Ecrit une note de bas de page précédée de son numéro en exposant
     *
     * @param \FPDF  $pdf    Instance FPDF
     * @param float  $x      Position X
     * @param float  $y      Position Y
     * @param float  $w      Largeur disponible
     * @param float  $h      Hauteur de ligne
     * @param string $numero Numéro de note
     * @param string $texte  Texte de la note
     *
     * @return void
     */
    private static function ecrireNoteNumerotee(
        \FPDF $pdf,
        float $x,
        float $y,
        float $w,
        float $h,
        string $numero,
        string $texte
    ): void {
        $pdf->SetFont('Times', '', 6);
        $pdf->SetXY($x, $y - 0.8);
        $pdf->Write($h, $numero);
        $pdf->SetFont('Times', '', 8);
        $pdf->SetXY($x + 2.5, $y);
        $pdf->MultiCell($w - 2.5, $h, self::encode($texte), 0, 'L');
    }

    /**
     * Formate un mois aaaamm en libellé lisible (ex: 07/2026 - Juillet 2026)
     *
     * @param string $numMois  Mois sur 2 chiffres
     * @param string $numAnnee Année sur 4 chiffres
     *
     * @return string
     */
    private static function formaterMois(string $numMois, string $numAnnee): string
    {
        $nomsMois = array(
            '01' => 'Janvier',
            '02' => 'Février',
            '03' => 'Mars',
            '04' => 'Avril',
            '05' => 'Mai',
            '06' => 'Juin',
            '07' => 'Juillet',
            '08' => 'Août',
            '09' => 'Septembre',
            '10' => 'Octobre',
            '11' => 'Novembre',
            '12' => 'Décembre',
        );
        if (isset($nomsMois[$numMois])) {
            return $nomsMois[$numMois] . ' ' . $numAnnee;
        }
        return $numMois . '/' . $numAnnee;
    }

    /**
     * Convertit une chaîne UTF-8 vers Windows-1252 pour FPDF
     *
     * @param string $texte Texte UTF-8
     *
     * @return string
     */
    private static function encode(string $texte): string
    {
        $converti = @iconv('UTF-8', 'windows-1252//TRANSLIT', $texte);
        if ($converti === false) {
            return mb_convert_encoding($texte, 'Windows-1252', 'UTF-8');
        }
        return $converti;
    }

    /**
     * Nettoie un nom pour l'utiliser dans le nom du fichier téléchargé
     *
     * @param string $nom Nom du visiteur
     *
     * @return string
     */
    private static function nettoyerNomFichier(string $nom): string
    {
        $propre = preg_replace('/[^A-Za-z0-9_-]/', '_', trim($nom));
        return strtoupper($propre !== '' ? $propre : 'VISITEUR');
    }
}
