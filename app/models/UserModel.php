<?php

namespace app\models;
use Flight;
use PDO;

class UserModel
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getUser()
    {

        $query = "
        SELECT * from rh_user;
        ";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserTests($idUser)
    {

        $query = "
        SELECT c.idCandidat
        FROM rh_candidat c
        JOIN rh_user_candidat uc ON uc.idCandidat = c.idCandidat
        JOIN rh_liste_attente_test lat ON lat.idCandidat = c.idCandidat
        LEFT JOIN rh_score_test st ON st.idCandidat = c.idCandidat
        WHERE uc.idUser = $idUser
        AND st.idScoreTest IS NULL;
        ";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}





