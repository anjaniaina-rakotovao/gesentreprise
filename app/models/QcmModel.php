<?php

namespace app\models;
use Flight;
use PDO;

class QcmModel
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getIdAnnonceByCandidat($idCandidat)
    {

        $query = "
        select idAnnonce from rh_candidat_annonce where idCandidat = $idCandidat
        ";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getIdDomaineByAnnonce($idAnnonce)
    {

        $query = "
        select poste.idDomaine from rh_annonce as annonce join rh_poste as poste on annonce.idPoste = poste.idPoste where annonce.idAnnonce = $idAnnonce
        ";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getQcmByDomaine($idDomaine)
    {
        $query = "
        SELECT * from rh_qcm where idDomaine = $idDomaine
        ";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getQuestionQcm($idQcm)
    {
        $query = "
        SELECT * from rh_question where idQcm = $idQcm
        ";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReponseQuestion($idQuestion)
    {
        $query = "
        SELECT * from rh_reponse where idQuestion = $idQuestion
        ";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReponsePoints($idReponse)
    {
        $query = "SELECT points FROM rh_reponse WHERE idReponse = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$idReponse]);
        return (int) $stmt->fetchColumn(); // retourne directement un entier
    }


    public function submitTest($idCandidat, $note)
    {
        $db = Flight::db();

        $stmt = $db->prepare("
        INSERT INTO rh_score_test (idCandidat, note)
        VALUES (?, ?)
    ");
        $stmt->execute([$idCandidat, $note]);

        $stmt = $db->prepare("INSERT INTO rh_status_candidat (idCandidat, idStatus, dateStatus) VALUES (?,3,NOW())");
        $stmt->execute([$idCandidat]);
    }


}





