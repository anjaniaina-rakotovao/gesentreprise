<?php

namespace app\controllers;
use app\models\contratModel;
use Flight;

class contratController
{
    public function __construct()
    {

    }

    public function getEntretienOui()
    {
        $status = Flight::contratModel()-> getEntretienOui();
        return $status;
    }

    public function embaucher($idCandidat,$idPoste)
    {
        Flight::contratModel()-> embaucher($idCandidat,$idPoste);
    }

    public function getCandidatById($idCandidat){
        Flight::contratModel()->getCandidatById($idCandidat);
    }

}