<?php

namespace app\models;
use Flight;
use PDO;

class FiltreModel
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }


   
    public function getAllCandidat()
    {
        $query = "
        SELECT 
        c.idCandidat,
        c.nom,
        c.prenom,
        c.dateNaissance,
        TIMESTAMPDIFF(YEAR, c.dateNaissance, CURDATE()) AS age,
        c.adresse,
        c.mail,
        c.contact,
        s.genre AS sexe,
        e.duree AS experience,
        GROUP_CONCAT(DISTINCT CONCAT(d.nomDomaine) SEPARATOR ', ') AS domaine,
        GROUP_CONCAT(DISTINCT CONCAT(d.nomDomaine, ' - ', g.nomDegre, ' (', dp.anneeObtention, ')') SEPARATOR '; ') AS diplomas,
        GROUP_CONCAT(DISTINCT l.langue SEPARATOR ', ') AS langues,
        GROUP_CONCAT(DISTINCT p.nomPoste SEPARATOR ', ') AS postes,
        t.note AS score_test,
        en.note AS score_entretien
    FROM rh_candidat c
    LEFT JOIN rh_sexe s ON c.idSexe = s.idSexe
    LEFT JOIN rh_experience e ON c.idExperience = e.idExperience
    LEFT JOIN rh_diplome dp ON dp.idCandidat = c.idCandidat
    LEFT JOIN rh_domaine d ON dp.idDomaine = d.idDomaine
    LEFT JOIN rh_degre g ON dp.idDegre = g.idDegre
    LEFT JOIN rh_candidat_langue cl ON cl.idCandidat = c.idCandidat
    LEFT JOIN rh_langue l ON cl.idLangue = l.idLangue
    LEFT JOIN rh_candidat_poste cp ON cp.idCandidat = c.idCandidat
    LEFT JOIN rh_poste p ON cp.idPoste = p.idPoste
    LEFT JOIN rh_score_test t ON t.idCandidat = c.idCandidat
    LEFT JOIN rh_score_entretien en ON en.idCandidat = c.idCandidat
    GROUP BY c.idCandidat
        ";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function createCandidateQuery(array $ages = [], array $diplomas = [], array $adresses = [], array $languages = [], $gender = null)
    {
        $where = [];

        if (!empty($ages)) {
            $ages = array_map('intval', $ages);
            $where[] = "TIMESTAMPDIFF(YEAR, c.dateNaissance, CURDATE()) IN (" . implode(",", $ages) . ")";
        }

        if (!empty($adresses)) {
            $adresses = array_map(function ($a) {
                return "'" . addslashes($a) . "'";
            }, $adresses);
            $where[] = "c.adresse IN (" . implode(",", $adresses) . ")";
        }

        if (!empty($gender)) {
            $gender = addslashes($gender);
            $where[] = "s.genre = '$gender'";
        }

        if (!empty($diplomas)) {
            $diplomaConditions = [];
            foreach ($diplomas as $d) {
                $domaine = addslashes($d['domaine']);
                $degre = addslashes($d['degre']);
                $diplomaConditions[] = "(d.nomDomaine = '$domaine' AND g.nomDegre = '$degre')";
            }
            $where[] = "(" . implode(" OR ", $diplomaConditions) . ")";
        }

        if (!empty($languages)) {
            $languages = array_map(function ($l) {
                return "'" . addslashes($l) . "'";
            }, $languages);
            $where[] = "l.langue IN (" . implode(",", $languages) . ")";
        }

        $whereSql = "";
        if (!empty($where)) {
            $whereSql = "WHERE " . implode(" AND ", $where);
        }

        $query = "
        SELECT 
            c.*, 
            s.genre AS sexe,
            e.duree AS experience,
            TIMESTAMPDIFF(YEAR, c.dateNaissance, CURDATE()) AS age,
            GROUP_CONCAT(DISTINCT CONCAT(d.nomDomaine, ' - ', g.nomDegre) SEPARATOR '; ') AS diplomas,
            GROUP_CONCAT(DISTINCT l.langue) AS langues
        FROM rh_candidat c
        LEFT JOIN rh_sexe s ON c.idSexe = s.idSexe
        LEFT JOIN rh_experience e ON c.idExperience = e.idExperience
        LEFT JOIN rh_diplome dp ON c.idCandidat = dp.idCandidat
        LEFT JOIN rh_domaine d ON dp.idDomaine = d.idDomaine
        LEFT JOIN rh_degre g ON dp.idDegre = g.idDegre
        LEFT JOIN rh_candidat_langue cl ON c.idCandidat = cl.idCandidat
        LEFT JOIN rh_langue l ON cl.idLangue = l.idLangue
        $whereSql
        GROUP BY c.idCandidat
    ";

        return $query;
    }

    public function getAllCandidatFiltered(array $ages = [], array $diplomas = [], array $adresses = [], array $languages = [], $gender = null)
    {
        $query = $this->createCandidateQuery($ages, $diplomas, $adresses, $languages, $gender);
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}



