<?php

namespace app\controllers;
use app\models\UserModel;
use Flight;

class UserController
{
    public function __construct()
    {

    }

    public function Login($username, $motDePasse)
    {
        $allUsers = Flight::UserModel()->getUser();

        foreach ($allUsers as $user) {
            if ($user['username'] === $username) {
                if ($user['motDePasse'] === $motDePasse) {
                    return $user['idUser'];
                } else {
                    return false;
                }
            }
        }
        return false;
    }

    public function getUserTests($idUser){
        $userTest = Flight::UserModel()->getUserTests($idUser);
        return $userTest;
    }




}