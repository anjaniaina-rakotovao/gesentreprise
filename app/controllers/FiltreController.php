<?php

namespace app\controllers;
use app\models\FiltreModel;
use Flight;

class FiltreController
{
    public function __construct()
    {

    }

     public function getAllCandidat()
    {
        $allCandidat = Flight::FiltreModel()->getAllCandidat();
        return $allCandidat;
    }
    public function FiltreMultiCharacter($ages, $diplomas, $adresses, $languages, $gender)
    {
        $cvFilterred = Flight::FiltreModel()->getAllCandidatFiltered($ages, $diplomas, $adresses, $languages, $gender);
        return $cvFilterred;
    }

}