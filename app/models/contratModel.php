<?php


namespace app\models;
use PDO;

require_once __DIR__ . '/../libs/fpdf.php';

class contratModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getEntretienOui(){
        $stmt = $this->db->query("
            select 
                c.idCandidat,
                c.nom,
                c.prenom,
                p.nomPoste,
                p.idPoste,
                COALESCE(MAX(st.note), 0) + COALESCE(MAX(se.note), 0) AS totalScore
            from rh_candidat as c 
            join rh_status_candidat as sc on c.idCandidat = sc.idCandidat 
            join rh_candidat_poste as cp on c.idCandidat = cp.idCandidat 
            join rh_poste as p on p.idPoste = cp.idPoste
            join rh_score_entretien se on c.idCandidat = se.idCandidat
            join rh_score_test st ON c.idCandidat = st.idCandidat 
            where sc.idStatus = 4;
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function embaucher($idCandidat, $idPoste)
    {
        $sql= "
            insert into rh_employe (idCandidat, idPoste) 
            values (:idCandidat, :idPoste)
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':idCandidat' => $idCandidat,
            ':idPoste' => $idPoste
        ]);

        $sqlStatus = "
            INSERT INTO rh_status_candidat (idCandidat, idStatus, dateStatus)
            VALUES (:idCandidat, 5, NOW())
        ";
        $stmtStatus = $this->db->prepare($sqlStatus);
        $stmtStatus->execute([
            ':idCandidat' => $idCandidat
        ]);

        return $this->db->lastInsertId();
    }

    // function genererContratEssaiPDF($candidat) {
    
    //     $pdf = new \FPDF();
    //     $pdf->AddPage();
    //     $pdf->SetFont('Arial', 'B', 16);
    
    //     $pdf->Cell(0, 10, 'CONTRAT D’ESSAI', 1, 1, 'C');
    //     $pdf->Ln(10);
    //     $pdf->SetFont('Arial', 'B', 12);
    //     $pdf->Cell(0, 10, "Entre l’employeur :", 0, 1);
    //     $pdf->SetFont('Arial', '', 11);
    //     $pdf->MultiCell(0, 7, utf8_decode("Dénomination : COMPETENCES PRINT, représentée par son Gérant\nMonsieur AFFOLABY Sunday James, Chef d’Entreprise et Domicilié à Abidjan, Cocody."));
    //     $pdf->Ln(3);
    //     $pdf->Cell(0, 7, utf8_decode("Siège social : Abidjan Cocody Riviera Attoban, Cité Les Balcons 2, Villa 178A."), 0, 1);
    
    //     $pdf->Ln(5);
    
    //     $pdf->SetFont('Arial', 'B', 12);
    //     $pdf->Cell(0, 10, utf8_decode("Et le salarié :"), 0, 1);
    //     $pdf->SetFont('Arial', '', 11);
    
    //     $pdf->Cell(60, 7, utf8_decode("Nom et Prénoms :"), 0);
    //     $pdf->Cell(0, 7, utf8_decode($candidat['nom']." ".$candidat['prenom']), 0, 1);
    
    //     $pdf->Cell(60, 7, "Date de naissance :", 0);
    //     $pdf->Cell(0, 7, utf8_decode($candidat['dateNaissance']), 0, 1);
    
    //     $pdf->Cell(60, 7, utf8_decode("Résidence habituelle :"), 0);
    //     $pdf->Cell(0, 7, utf8_decode($candidat['adresse']), 0, 1);
    
    //     $pdf->Cell(60, 7, utf8_decode("Attestation d’Identité N° :"), 0);
    //     $pdf->Cell(0, 7, "N° 0000046024838", 0, 1);
    
    //     $pdf->Cell(60, 7, "Contacts :", 0);
    //     $pdf->Cell(0, 7, $candidat['contact'], 0, 1);
    
    //     $filename = "contrat_essai_".$candidat['idCandidat'].".pdf";
    //     $pdf->Output('D', $filename); 
    // }

    function genererContratEssaiPDF($candidat) {

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
    
        $pdf->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'CONTRAT D’ESSAI'), 1, 1, 'C');
        $pdf->Ln(10);
    
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Entre l’employeur :"), 0, 1);
    
        $pdf->SetFont('Arial', '', 11);
        $pdf->MultiCell(0, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Dénomination : COMPETENCES PRINT, représentée par son Gérant\nMonsieur AFFOLABY Sunday James, Chef d’Entreprise et Domicilié à Abidjan, Cocody."));
        $pdf->Ln(3);
        $pdf->Cell(0, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Siège social : Abidjan Cocody Riviera Attoban, Cité Les Balcons 2, Villa 178A."), 0, 1);
    
        $pdf->Ln(5);
    
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Et le salarié :"), 0, 1);
    
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(60, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Nom et Prénoms :"), 0);
        $pdf->Cell(0, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $candidat['nom']." ".$candidat['prenom']), 0, 1);
    
        $pdf->Cell(60, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Date de naissance :"), 0);
        $pdf->Cell(0, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $candidat['dateNaissance']), 0, 1);
    
        $pdf->Cell(60, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Résidence habituelle :"), 0);
        $pdf->Cell(0, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $candidat['adresse']), 0, 1);
    
        $pdf->Cell(60, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Attestation d’Identité N° :"), 0);
        $pdf->Cell(0, 7, "N° 0000046024838", 0, 1);
    
        $pdf->Cell(60, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', "Contacts :"), 0);
        $pdf->Cell(0, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $candidat['contact']), 0, 1);
    
        $filename = "contrat_essai_".$candidat['idCandidat'].".pdf";
        $pdf->Output('D', $filename); 
    }
    

    public function getCandidatById($idCandidat){
        $sql = "SELECT * FROM rh_candidat WHERE idCandidat = :idCandidat";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':idCandidat' => $idCandidat]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}