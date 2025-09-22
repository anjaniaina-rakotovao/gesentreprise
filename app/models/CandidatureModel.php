<?php

namespace app\models;
use Flight;
use PDO;

class CandidatureModel
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getSexe()
    {
        $query = "select * from rh_sexe";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllDomaines()
    {
        $query = "select * from rh_domaine";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllDegres()
    {
        $query = "select * from rh_degre";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllExperiences()
    {
        $query = "select * from rh_experience";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getAllLanguages()
    {
        $query = "select * from rh_langue";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAnnonceCandidat($idCandidat)
    {
        $query = "select idAnnonce from rh_candidat_annonce where idCandidat = $idCandidat";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAnnoncePoste($idAnnonce)
    {
        $query = "select idPoste from rh_annonce where idAnnonce = $idAnnonce";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    


    public function createCandidat($nom, $prenom, $dateNaissance, $adresse, $mail, $contact, $idSexe, $idExperience, $imagepath, $dateCandidature, $idAnnonce, $idUser, array $diplomas = [], array $langues = [])
    {
        try {
            // Début de transaction
            $this->db->beginTransaction();

            // 1. Insertion du candidat
            $stmt = $this->db->prepare("
            INSERT INTO rh_candidat (nom, prenom, dateNaissance, adresse, mail, contact, idSexe, idExperience, imagepath)
            VALUES (:nom, :prenom, :dateNaissance, :adresse, :mail, :contact, :idSexe, :idExperience, :imagepath)
        ");
            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'dateNaissance' => $dateNaissance,
                'adresse' => $adresse,
                'mail' => $mail,
                'contact' => $contact,
                'idSexe' => $idSexe,
                'idExperience' => $idExperience,
                'imagepath' => $imagepath
            ]);

            // $idPoste = $this->getAnnoncePoste($idAnnonce)[0]['idPoste'];
            // Récupérer l'ID du candidat
            $candidatId = $this->db->lastInsertId();

            $stmt2 = $this->db->prepare("
           INSERT INTO rh_status_candidat (idCandidat, idStatus, dateStatus) VALUES ( :idCandidat, 1, :dateStatus)
        ");
            $stmt2->execute([
                'idCandidat' => $candidatId,
                'dateStatus' => $dateCandidature
            ]);

            $stmt3 = $this->db->prepare("
           INSERT INTO rh_candidat_annonce (idCandidat, idAnnonce) VALUES ( :idCandidat, :idAnnonce)
        ");
            $stmt3->execute([
                'idCandidat' => $candidatId,
                'idAnnonce' => $idAnnonce
            ]);

            $stmt4 = $this->db->prepare("
           INSERT INTO rh_user_candidat (idUser, idCandidat) VALUES ( :idUser, :idCandidat)
        ");
            $stmt4->execute([
                'idUser' => $idUser,
                'idCandidat' => $candidatId
            ]);
            $posteResult = $this->getAnnoncePoste($idAnnonce);
            if (!empty($posteResult)) {
                $idPoste = $posteResult[0]['idPoste'];

                $stmt5 = $this->db->prepare("
       INSERT INTO rh_candidat_poste (idCandidat, idPoste) VALUES ( :idCandidat,:idPoste)
    ");
                $stmt5->execute([
                    'idCandidat' => $candidatId,
                    'idPoste' => $idPoste
                ]);
            } else {
                // Optionnel : log ou message d'erreur
                // Par exemple :
                // throw new \Exception("Aucun poste trouvé pour l'annonce $idAnnonce");
            }


            //      $stmt5 = $this->db->prepare("
            //    INSERT INTO rh_candidat_poste (idCandidat, idPoste) VALUES ( :idCandidat,:idPoste)
            // ");
            //     $stmt5->execute([
            //         'idCandidat' => $candidatId,
            //         'idPoste' => $idPoste
            //     ]);

            // 2. Insertion des langues
            if (!empty($langues)) {
                $stmtLangue = $this->db->prepare("
                INSERT INTO rh_candidat_langue (idCandidat, idLangue)
                VALUES (:idCandidat, :idLangue)
            ");
                foreach ($langues as $idLangue) {
                    $stmtLangue->execute([
                        'idCandidat' => $candidatId,
                        'idLangue' => $idLangue
                    ]);
                }
            }

            // 3. Insertion des diplômes
            if (!empty($diplomas)) {
                $stmtDiplome = $this->db->prepare("
                INSERT INTO rh_diplome (idCandidat, idDomaine, idDegre, anneeObtention)
                VALUES (:idCandidat, :idDomaine, :idDegre, :annee)
            ");
                foreach ($diplomas as $d) {
                    $stmtDiplome->execute([
                        'idCandidat' => $candidatId,
                        'idDomaine' => $d['idDomaine'],
                        'idDegre' => $d['idDegre'],
                        'annee' => $d['annee']
                    ]);
                }
            }

            // Valider la transaction
            $this->db->commit();
            return $candidatId;

        } catch (\Exception $e) {
            // Annuler si erreur
            $this->db->rollBack();
            throw $e;
        }
    }


}