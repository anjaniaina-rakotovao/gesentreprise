<?php

namespace app\controllers;
use app\models\QcmModel;
use Flight;

class QcmController
{
    public function __construct()
    {

    }

    public function getIdAnnonceByCandidat($idCandidat)
    {
        $annonce = Flight::QcmModel()->getIdAnnonceByCandidat($idCandidat);
        $annonce2 = $annonce[0]['idAnnonce'];
        return $annonce2;
    }

    public function getIdDomaineByAnnonce($idAnnonce)
    {
        $domaine = Flight::QcmModel()->getIdDomaineByAnnonce($idAnnonce);
        $domaine2 = $domaine[0]['idDomaine'];
        return $domaine2;
    }

    public function getQcmByDomaine($idDomaine)
    {
        $qcm = Flight::QcmModel()->getQcmByDomaine($idDomaine);
        $qcm2 = $qcm[0]['idQcm'];
        return $qcm2;
    }

    public function getQuestionQcm($idQcm)
    {
        $questions = Flight::QcmModel()->getQuestionQcm($idQcm);
        return $questions;
    }

    public function getReponseQuestion($idQuestion)
    {
        $reponses = Flight::QcmModel()->getReponseQuestion($idQuestion);
        return $reponses;
    }

    public function getScoreReponses($reponses)
    {
        $idsReponses = array_map(fn($r) => $r['idReponse'], $reponses);

        $score = 0;
        foreach ($idsReponses as $idReponse) {
            $score += Flight::QcmModel()->getReponsePoints($idReponse);
        }

        return $score;
    }

    public function submitTest($idCandidat, $reponses)
    {
        $score = $this->getScoreReponses($reponses);
        Flight::QcmModel()->submitTest($idCandidat, $score);
    }


}