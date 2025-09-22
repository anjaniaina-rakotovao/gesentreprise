<?php
use app\controllers\FiltreController;
use app\controllers\CandidatureController;
use app\controllers\QcmController;
use app\controllers\UserController;
use app\controllers\AnnonceController;
use app\controllers\triEntretienController;
use app\controllers\contratController;
use app\controllers\triController;
use app\controllers\EmployeController;
use app\controllers\PlanningController;
use app\controllers\RechercheController;


use flight\Engine;
use flight\net\Router;
//use Flight;

/** 
 * @var Router $router 
 * @var Engine $app
 */


$filtre_controller = new FiltreController();
$candidature_controller = new CandidatureController();
$qcm_controller = new QcmController();
$annonce_controller = new AnnonceController();
$user_controller = new UserController();
$tri_entretien_Controller = new triEntretienController();
$tri_controller = new triController();
$contrat_controller = new contratController();
$rechercheController = new RechercheController();



$annonceController = new AnnonceController($app);

// $router->get('/', function () use ($filtre_controller) {
//     // $allCandidat = $filtre_controller->getAllCandidat();
//     Flight::render('template');
// });

$router->get('/', function () {
    Flight::render('Login');
});

$router->get('/logout', function () {
    Flight::render('Login');
});

$router->post('/login', function () use ($annonce_controller, $user_controller) {
    $request = Flight::request();


    $username = $request->data->username;
    $motDePasse = $request->data->motDePasse;

    $annonce = $annonce_controller->getAllAnnonce();
    $login = $user_controller->Login($username, $motDePasse);
    session_start();
    $_SESSION['idUser'] = $login;

    if ($login !== false) {
        Flight::render('annonces', [
            'idUser' => $login,
            'annonces' => $annonce
        ]);
    } else {
        echo "Login échoué";
    }


});

$router->post('/homeUser', function () use ($annonce_controller, $user_controller) {
    $request = Flight::request();
    session_start();

    // $idUser = $request->data->idUser;
    $idUser = $_SESSION['idUser'];


    $annonce = $annonce_controller->getAllAnnonce();

    Flight::render('annonces', [
        'idUser' => $idUser,
        'annonces' => $annonce
    ]);
});

$router->get('/listeAnnonce', [$annonceController, 'liste']);


$router->get('/filtre', function () use ($filtre_controller) {
    $allCandidat = $filtre_controller->getAllCandidat();
    Flight::render('Filtre', ['allCandidat' => $allCandidat], 'content');
    Flight::render('layout');

});

$router->post('/candidater', function () use ($candidature_controller) {
    $request = Flight::request();

    $idUser = $request->data->idUser;
    $idAnnonce = $request->data->idAnnonce ?? null;
    $annonceDetails = $candidature_controller->getAnnonceDetails($idAnnonce);
    $gender = $candidature_controller->getSexe();
    $allDomaines = $candidature_controller->getAllDomaines();
    $allDegres = $candidature_controller->getAllDegres();
    $allExperiences = $candidature_controller->getAllExperiences();
    $allLanguages = $candidature_controller->getAllLanguages();


    Flight::render('Form_Candidat', [
        'gender' => $gender,
        'allDomaines' => $allDomaines,
        'allDegres' => $allDegres,
        'allExperiences' => $allExperiences,
        'allLanguages' => $allLanguages,
        'idAnnonce' => $idAnnonce,
        'annonce' => $annonceDetails,
        'idUser' => $idUser
    ]);

});

$router->post('/createCandidat', function () use ($candidature_controller, $annonce_controller) {
    $request = Flight::request();

    $nom = $request->data->nom;
    $prenom = $request->data->prenom;
    $dateNaissance = $request->data->dateNaissance;
    $dateCandidature = $request->data->dateCandidature;
    $adresse = $request->data->adresse;
    $mail = $request->data->mail;
    $contact = $request->data->contact;
    $idSexe = $request->data->idSexe;
    $idExperience = $request->data->idExperience;
    $idAnnonce = $request->data->idAnnonce;
    $idUser = $request->data->idUser;
    $languages = $request->data->langues ?? [];
    $diplomas = $request->data->diplomas ?? [];
    $annonce = $annonce_controller->getAllAnnonce();




    $imagePath = 'assets/images/';
    $file = basename($_FILES['image']['name']);
    $path = null;

    if (isset($_FILES['image'])) {
        $erreur = 0;
        $taille_maxi = 100000; // Taille maximale en octets
        $taille = filesize($_FILES['image']['tmp_name']);
        $extensions = array('.png', '.gif', '.jpg', '.jpeg');
        $extension = strrchr($_FILES['image']['name'], '.');

        // Vérification de l'extension
        if (!in_array($extension, $extensions)) {
            $erreur++;
            echo 'Erreur : extension non autorisée. Seuls les fichiers PNG, GIF, JPG et JPEG sont acceptés.<br>';
        }

        // Vérification de la taille du fichier
        if ($taille > $taille_maxi) {
            $erreur++;
            echo 'Erreur : la taille du fichier dépasse la limite autorisée (100 Ko).<br>';
        }

        // Si aucune erreur, on procède à l'upload
        if ($erreur == 0) {
            $file = strtr(
                $file,
                'ÀÁÂÃÄÅÇÈÉÊËÌÍÎÏÒÓÔÕÖÙÚÛÜÝàáâãäåçèéêëìíîïðòóôõöùúûüýÿ',
                'AAAAAACEEEEIIIIOOOOOUUUUYaaaaaaceeeeiiiioooooouuuuyy'
            );
            $file = preg_replace('/([^.a-z0-9]+)/i', '-', $file);

            // Déplacement du fichier dans le dossier cible
            if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath . $file)) {
                // echo 'Upload effectué avec succès !<br>';
                $path = $imagePath . $file;
            } else {
                echo 'Échec de l\'upload !<br>';
            }
        }
        $idCandidat = $candidature_controller->createCandidat($nom, $prenom, $dateNaissance, $adresse, $mail, $contact, $idSexe, $idExperience, $path, $dateCandidature, $idAnnonce, $idUser, $diplomas, $languages);
        $boolComparison = $candidature_controller->boolComparate($idAnnonce, $dateNaissance, $idSexe, $idExperience, $diplomas, $languages);

        if ($boolComparison === false) {
            Flight::render('annonces', [
                'idUser' => $idUser,
                'annonces' => $annonce
            ]);
        } else {
            $_SESSION['idUser'] = $idUser;
            Flight::redirect('/test-qcm/' . $idCandidat);
            return;
        }
    } else {
        echo 'Aucun fichier uploadé.<br>';
    }
});

$router->post('/passTest', function () use ($candidature_controller) {
    $request = Flight::request();

    $idUser = $request->data->idUser;
    $idCandidat = $request->data->idCandidat;
    session_start();

    $_SESSION['idUser'] = $idUser;
    Flight::redirect('/test-qcm/' . $idCandidat);
    return;
});

$router->get('/test-qcm/@idCandidat', function ($idCandidat) use ($qcm_controller) {
    $idAnnonce = $qcm_controller->getIdAnnonceByCandidat($idCandidat);
    $idDomaine = $qcm_controller->getIdDomaineByAnnonce($idAnnonce);
    $idQcm = $qcm_controller->getQcmByDomaine($idDomaine);
    $allQuestionsQcm = $qcm_controller->getQuestionQcm($idQcm);
    session_start();
    $idUser = $_SESSION['idUser'] ?? null;

    Flight::render('Test_Qcm', [
        'questions' => $allQuestionsQcm,
        'idCandidat' => $idCandidat,
        'idUser' => $idUser
    ]);
});

$router->post('/listeTestUser', function () use ($user_controller, $candidature_controller) {
    $request = Flight::request();

    $idUser = $request->data->idUser;

    $listeTest = $user_controller->getUserTests($idUser);
    $result = [];

    foreach ($listeTest as $liste) {
        $annonceId = $candidature_controller->getAnnonceCandidat($liste['idCandidat']);
        $annonceDetails = $candidature_controller->getAnnonceDetails($annonceId);
        $annonce = $annonceDetails['annonce'];

        // Fusionne chaque test avec son annonce correspondante
        $result[] = [
            "candidat" => $liste,
            "annonce" => $annonce
        ];
    }

    Flight::render('ListeTestUser', ["listeTest" => $result, "idUser" => $idUser]);
});


$router->post('/filtreAll', function () use ($filtre_controller) {
    $request = Flight::request();

    $ages = $request->data->ages ?? [];
    $diplomas = $request->data->diplomas ?? [];
    $adresses = $request->data->adresses ?? [];
    $languages = $request->data->languages ?? [];
    $gender = $request->data->gender ?? null;

    $allCandidat = $filtre_controller->FiltreMultiCharacter(
        $ages,
        $diplomas,
        $adresses,
        $languages,
        $gender
    );

    // soit tu rends une vue
    Flight::render('Candidat_liste', ['candidats' => $allCandidat]);
});


$router->post('/test-qcm/getReponse', function () use ($qcm_controller) {
    $request = Flight::request();
    $idQuestion = $request->data->idQuestion ?? null;

    $reponses = $qcm_controller->getReponseQuestion($idQuestion);

    header('Content-Type: application/json');
    echo json_encode($reponses);
});

$router->post('/test-qcm/submitTest', function () use ($qcm_controller, $annonce_controller) {
    $request = Flight::request();
    $answers = json_decode($request->data->answersJson ?? '[]', true);
    $idCandidat = $request->data->idCandidat ?? null;
    $idUser = $request->data->idUser ?? null;

    $qcm_controller->submitTest($idCandidat, $answers);

    // Redirection avec idUser en GET
    Flight::redirect("/annonces?idUser=$idUser");
});


// $router->post('/test-qcm/submitTest', function () use ($qcm_controller, $annonce_controller) {
//     $request = Flight::request();
//     $answers = json_decode($request->data->answersJson ?? '[]', true);
//     $idCandidat = $request->data->idCandidat ?? null;
//     $idUser = $request->data->idUser ?? null;

//     $annonce = $annonce_controller->getAllAnnonce();
//     $qcm_controller->submitTest($idCandidat, $answers);

//     Flight::render('annonces', [
//         'idUser' => $idUser,
//         'annonces' => $annonce
//     ]);
// });

$router->get('/annonces', function () use ($annonce_controller) {
    $request = Flight::request();
    $idUser = $request->query->idUser ?? null;
    $annonces = $annonce_controller->getAllAnnonce();

    Flight::render('annonces', [
        'idUser' => $idUser,
        'annonces' => $annonces
    ]);
});


$router->get('/home', function () use ($tri_controller) {
    Flight::render('home', [], 'content');
    Flight::render('layout');
});

$router->get('/formtri', function () use ($tri_controller) {
    $status = $tri_controller->getAllStatus();
    $poste = $tri_controller->getAllPoste();
    $domaine = $tri_controller->getAllDomaine();
    Flight::render('formtri', ['status' => $status, 'poste' => $poste, 'domaine' => $domaine], key: 'content');
    Flight::render('layout');

});


$router->post('/tri', function () use ($tri_controller) {
    $request = Flight::request();

    $poste = $request->data->poste;
    $idPoste = $tri_controller->getIdByNomPoste($poste);
    $domaine = $request->data->domaine;
    $statut = $request->data->statut;
    $modeTri = $request->data->modetri;

    $tri = $tri_controller->triercv($domaine, $idPoste, $statut, $modeTri);
    Flight::render('resultattri', ['tri' => $tri], key: 'content');
    Flight::render('layout');

});

$router->get('/formEntretien', function () use ($tri_controller) {
    $tri = $tri_controller->getAllStatus();
    Flight::render('formTriEntretien', ['tri' => $tri], key: 'content');
    Flight::render('layout');
});

$router->get('/entretien', function () use ($tri_entretien_Controller) {
    $request = Flight::request();
    $statut = $request->query->statutEntretien;
    $modeTri = $request->query->modeTri;

    $result = $tri_entretien_Controller->getAllCandidats($statut, $modeTri);

    Flight::render('resultatTriEntretien', ['result' => $result], key: 'content');
    Flight::render('layout');

});

$router->get('/detail', function () use ($tri_entretien_Controller) {
    $request = Flight::request();
    $idCandidat = $request->query->idCandidat;
    $statut = $request->query->idStatut;

    Flight::triEntretienModel()->changeStatutLu($statut, $idCandidat);
    $candidat = Flight::triEntretienModel()->getDetailCandidats($idCandidat);
    Flight::render('detailCandidat', ['candidat' => $candidat], key: 'content');
    Flight::render('layout');

});

$router->get('/changeStatut', function () use ($tri_entretien_Controller) {
    $request = Flight::request();
    $statut = $request->query->statut;
    $idCandidat = $request->query->idCandidat;

    if ($statut == 0) {
        Flight::triEntretienModel()->changeStatutRejet($statut, $idCandidat);
        Flight::redirect("/entretien");
    } else {

        $test = Flight::triEntretienModel()->isAlreadyTeste($idCandidat);
        $entretenu = Flight::triEntretienModel()->isAlreadyEntretenu($idCandidat);

        if ($test == 1 && $entretenu == 0) {
            Flight::render('formScoreEntretien', ['candidat' => $idCandidat], key: 'content');
            Flight::render('layout');

        } else if ($test == 0) {
            Flight::redirect("/test-qcm");

        } else if ($entretenu == 1) {

        }
    };

});


$router->get('/insertScore', function () use ($tri_entretien_Controller) {
    $request = Flight::request();
    $idCandidat = $request->query->idCandidat;
    $scoreEntretien = $request->query->scoreEntretien;

    Flight::triEntretienModel()->insertScore($idCandidat, $scoreEntretien);
    Flight::redirect("/formEntretien");
});


$router->get('/restaurer', function () use ($tri_entretien_Controller) {
    $request = Flight::request();
    $idCandidat = $request->query->idCandidat;

    Flight::triEntretienModel()->changeStatutLuRejet($idCandidat);
    Flight::redirect("/entretien");
});

$router->get('/listOui', function () use ($contrat_controller) {
    $list = Flight::contratModel()->getEntretienOui();
    Flight::render('listEmbauche', ['list' => $list], key: 'content');
    Flight::render('layout');

});

$router->get('/embaucher', function () use ($contrat_controller) {
    $request = Flight::request();
    $idCandidat = $request->query->idCandidat;
    $idPoste = $request->query->idPoste;

    $candidat = Flight::contratModel()->getCandidatById($idCandidat);
    Flight::contratModel()->genererContratEssaiPDF($candidat);
    Flight::contratModel()->embaucher($idCandidat, $idPoste);
});

$router->get('/listTest', function () use ($tri_entretien_Controller) {
    $request = Flight::request();
    $idCandidat = $request->query->idCandidat;

    Flight::triEntretienModel()->ListAttenteTest($idCandidat);
    Flight::redirect("/entretien");
});

$router->get('/recherche', [$rechercheController, 'index']);
$router->get('/recherche/general', [$rechercheController, 'indexTwo']);
$router->get('/annonce/create', [$annonceController, 'creer']);
$router->post('/annonce/ajouter', [$annonceController, 'ajouter']);
$router->get('/annonce/liste', [$annonceController, 'liste']);

$employeController = new EmployeController();
$router->get('/employes', [$employeController,'index']);
$planningController = new PlanningController();
$router->get('/planning', [$planningController,'index']);
$router->get('/planning/events', [$planningController,'events']);
$router->post('/planning/store', function()use($planningController){
    $data=Flight::request()->data->getData();
    $id = $data['candidat'];
    $date = $data['dateEntretien'];
    $planningController->saveEntretien($id,$date);
});


// =====================
$tri_entretien_Controller = new triEntretienController();
$tri_controller = new triController();
//$candidature_controller = new candidatureController();

$router->get('/formtri', function() use ($tri_controller) {
    $status = $tri_controller->getAllStatus();
    $poste = $tri_controller->getAllPoste();
    $domaine = $tri_controller->getAllDomaine();
    Flight::render('formtri', ['status' => $status, 'poste' => $poste, 'domaine' => $domaine ]);
});


$router->post('/tri', function() use ($tri_controller) {
    $request = Flight::request();

    $poste = $request->data->poste;
    $idPoste = $tri_controller->getIdByNomPoste($poste);
    $domaine = $request->data->domaine;
    $statut = $request->data->statut;   
    $modeTri = $request->data->modetri;
    
    $tri = $tri_controller-> triercv($domaine,  $idPoste, $statut, $modeTri);
    Flight::render('resultattri', ['tri' => $tri]);
});

$router->get('/formEntretien', function() use ($tri_controller) {
    $tri = $tri_controller-> getAllStatus();
    Flight::render('formTriEntretien', ['tri' => $tri]);
});

$router->get('/entretien', function() use ($tri_entretien_Controller) {
    $request = Flight::request();
    $statut = $request->query->statutEntretien;
    $modeTri = $request->query->modeTri;

    $result = $tri_entretien_Controller->getAllCandidats($statut, $modeTri);

    Flight::render('resultatTriEntretien', ['result' => $result]);
});

$router->get('/detail', function() use ($tri_entretien_Controller) {
    $request = Flight::request();
    $idCandidat = $request->query->idCandidat;
    $statut = $request->query->idStatut;

    Flight::triEntretienModel()->changeStatutLu($statut, $idCandidat);
    $candidat = Flight::triEntretienModel()->getDetailCandidats($idCandidat);
    Flight::render('detailCandidat', ['candidat' => $candidat]);

});

$router->get('/changeStatut', function() use ($tri_entretien_Controller) {
    $request = Flight::request();       
    $statut = $request->query->statut;
    $idCandidat = $request->query->idCandidat;

    if( $statut==0){
        Flight::triEntretienModel()->changeStatutRejet($statut, $idCandidat) ;
        Flight::redirect("/formEntretien");
    } else {
        
        $test = Flight::triEntretienModel()->isAlreadyTeste($idCandidat);
        $entretenu= Flight::triEntretienModel()->isAlreadyEntretenu($idCandidat);

        if($test==1 && $entretenu==0){
            Flight::render('formScoreEntretien', ['candidat' => $idCandidat]);
        } else if($test==0){
            Flight::redirect("/test-qcm");

            // passer faire une teste
        }else if($entretenu==1){
            // detail du score avec message déjà entretenu
        }
    };
    
});


$router->get('/insertScore', function() use ($tri_entretien_Controller) {
    $request = Flight::request();       
    $idCandidat = $request->query->idCandidat;
    $scoreEntretien = $request->query->scoreEntretien;

    Flight::triEntretienModel()->insertScore($idCandidat, $scoreEntretien) ;
    Flight::redirect("../../formEntretien");
});


$router->get('/restaurer', function() use ($tri_entretien_Controller) {
    $request = Flight::request();       
    $idCandidat = $request->query->idCandidat;

    Flight::triEntretienModel()->changeStatutLuRejet($idCandidat) ;
    Flight::redirect("../../entretien");
});








