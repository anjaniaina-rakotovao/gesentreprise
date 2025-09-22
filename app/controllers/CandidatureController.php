<?php

namespace app\controllers;
use app\models\CandidatureModel;
use app\models\AnnonceModel;
use Flight;

class CandidatureController
{
    public function __construct()
    {

    }

    public function getSexe()
    {
        $sexe = Flight::CandidatureModel()->getSexe();
        return $sexe;
    }
    public function getAllDomaines()
    {
        $allDomaines = Flight::CandidatureModel()->getAllDomaines();
        return $allDomaines;
    }

    public function getAllDegres()
    {
        $allDegres = Flight::CandidatureModel()->getAllDegres();
        return $allDegres;
    }

    public function getAllExperiences()
    {
        $allExperiences = Flight::CandidatureModel()->getAllExperiences();
        return $allExperiences;
    }

    public function getAllLanguages()
    {
        $allLanguages = Flight::CandidatureModel()->getAllLanguages();
        return $allLanguages;
    }

    public function getAnnonceCandidat($idCandidat)
    {
        $idAnnonce = Flight::CandidatureModel()->getAnnonceCandidat($idCandidat);
        return $idAnnonce[0]['idAnnonce'];
    }

    public function createCandidat($nom, $prenom, $dateNaissance, $adresse, $mail, $contact, $idSexe, $idExperience, $imagepath, $dateCandidature, $idAnnonce, $idUser, $diplomas, $langues)
    {
        // Sécuriser langues
        if (!is_array($langues)) {
            $langues = [$langues];
        }

        // Sécuriser diplômes
        if (!is_array($diplomas)) {
            $diplomas = [$diplomas];
        }
        $idCandidat = Flight::CandidatureModel()->createCandidat($nom, $prenom, $dateNaissance, $adresse, $mail, $contact, $idSexe, $idExperience, $imagepath, $dateCandidature, $idAnnonce, $idUser, $diplomas, $langues);
        return $idCandidat;
    }

    public function getAnnonceDetails($idAnnonce)
    {
        $annonceDetails = Flight::annonceModel()->getAnnonceDetails($idAnnonce);
        return $annonceDetails;
    }
    public function boolComparate($idAnnonce, $dateNaissance, $idSexe, $idExperience, $diplomas, $languages)
    {
        // Récupère les infos de l’annonce
        $annonceDetails = Flight::annonceModel()->getAnnonceDetails($idAnnonce);
        $annonce = $annonceDetails['annonce'];
        $annonceDiplomes = $annonceDetails['diplomes'];
        $annonceLangues = $annonceDetails['langues'];

        $result = [
            // "age_ok" => false,
            "sexe_ok" => false,
            "experience_ok" => false,
            "diplomes_ok" => false,
            "langues_ok" => false,
            "global" => false,
        ];

        // Age
        $birthDate = new \DateTime($dateNaissance);
        $today = new \DateTime();
        $age = $today->diff($birthDate)->y;
        $result["age_ok"] = ($age >= $annonce['ageMin'] && $age <= $annonce['ageMax']);

        // Sexe
        $result["sexe_ok"] = ((int) $idSexe === (int) $annonce['idSexe']);

        // Expérience
        $result["experience_ok"] = ((int) $idExperience >= (int) $annonce['idExperience']);

        // Diplômes
        $matchDiplome = false;


        foreach ($diplomas as $candDip) {
            foreach ($annonceDiplomes as $annDip) {
                echo "Candidat: {$candDip['idDomaine']}-{$candDip['idDegre']} | Annonce: {$annDip['idDomaine']}-{$annDip['idDegre']}<br>";
                if (
                    (int) $candDip['idDomaine'] === (int) $annDip['idDomaine'] &&
                    (int) $candDip['idDegre'] === (int) $annDip['idDegre']
                ) {
                    $matchDiplome = true;
                    break 2;
                }
            }
        }

        $result["diplomes_ok"] = $matchDiplome;

        // Langues
        $candLangIds = array_map('intval', $languages);
        $annonceLangs = array_map(fn($l) => (int) $l['idLangue'], $annonceLangues);
        $result["langues_ok"] = count(array_intersect($candLangIds, $annonceLangs)) === count($annonceLangs);

        // Global = toutes les conditions réunies
        $result["global"] = $result["age_ok"] && $result["sexe_ok"] && $result["experience_ok"] && $result["diplomes_ok"] && $result["langues_ok"];




        return $result["global"];
    }


}