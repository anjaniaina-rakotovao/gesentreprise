select * from rh_candidat where TIMESTAMPDIFF(YEAR, dateNaissance, CURDATE()) = 24 OR TIMESTAMPDIFF(YEAR, dateNaissance, CURDATE()) = 27;
SELECT * FROM rh_candidat WHERE TIMESTAMPDIFF(YEAR, dateNaissance, CURDATE()) IN (24,27,30);

select * from rh_candidat where TIMESTAMPDIFF(YEAR, dateNaissance, CURDATE()) BETWEEN 10 AND 50;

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
    
    -- Diplomas
    GROUP_CONCAT(DISTINCT CONCAT(d.nomDomaine, ' - ', g.nomDegre, ' (', dp.anneeObtention, ')') SEPARATOR '; ') AS diplomas,
    
    -- Languages
    GROUP_CONCAT(DISTINCT l.langue SEPARATOR ', ') AS langues,

    -- Posts applied
    GROUP_CONCAT(DISTINCT p.nomPoste SEPARATOR ', ') AS postes,

    -- Test scores
    t.note AS score_test,
    
    -- Interview scores
    en.note AS score_entretien

FROM rh_candidat c

-- Gender & Experience
LEFT JOIN rh_sexe s ON c.idSexe = s.idSexe
LEFT JOIN rh_experience e ON c.idExperience = e.idExperience

-- Diplomas
LEFT JOIN rh_diplome dp ON dp.idCandidat = c.idCandidat
LEFT JOIN rh_domaine d ON dp.idDomaine = d.idDomaine
LEFT JOIN rh_degre g ON dp.idDegre = g.idDegre

-- Languages
LEFT JOIN rh_candidat_langue cl ON cl.idCandidat = c.idCandidat
LEFT JOIN rh_langue l ON cl.idLangue = l.idLangue

-- Posts
LEFT JOIN rh_candidat_poste cp ON cp.idCandidat = c.idCandidat
LEFT JOIN rh_poste p ON cp.idPoste = p.idPoste

-- Scores
LEFT JOIN rh_score_test t ON t.idCandidat = c.idCandidat
LEFT JOIN rh_score_entretien en ON en.idCandidat = c.idCandidat

WHERE TIMESTAMPDIFF(YEAR, c.dateNaissance, CURDATE()) IN (24,27,30)

GROUP BY c.idCandidat;



public function createCandidateQuery(array $ages = [], array $diplomas = [], array $adresses = [], array $languages = [], $gender = null) {
    $where = [];

    if (!empty($ages)) {
        $ages = array_map('intval', $ages);
        $where[] = "TIMESTAMPDIFF(YEAR, c.dateNaissance, CURDATE()) IN (" . implode(",", $ages) . ")";
    }

    if (!empty($adresses)) {
        $adresses = array_map(function($a){ return "'" . addslashes($a) . "'"; }, $adresses);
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
        $languages = array_map(function($l){ return "'" . addslashes($l) . "'"; }, $languages);
        $where[] = "l.langue IN (" . implode(",", $languages) . ")";
    }

    // Combine all filters
    $whereSql = "";
    if (!empty($where)) {
        $whereSql = "WHERE " . implode(" AND ", $where);
    }

    // Build main query with JOINs to get diplomas, languages, and gender
    $query = "
        SELECT 
            c.*, 
            s.genre AS sexe,
            e.duree AS experience,
            d.nomDomaine AS domaine,
            g.nomDegre AS degre,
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






START TRANSACTION;


INSERT INTO rh_candidat (nom, prenom, dateNaissance, adresse, mail, contact, idSexe, idExperience)
VALUES ('RAVAO','Harivony','2000-09-17', 'Antananarivo','harivony@gmail.com','205630',1,3);

SET @CandidatId = LAST_INSERT_ID();

INSERT INTO rh_candidat_langue (idCandidat, idLangue)
VALUES (@CandidatId, 2);

INSERT INTO rh_candidat_langue (idCandidat, idLangue)
VALUES (@CandidatId, 3);

INSERT INTO rh_diplome (idCandidat, idDomaine, idDegre, anneeObtention)
VALUES (@CandidatId,3,5,2019);

INSERT INTO rh_diplome (idCandidat, idDomaine, idDegre, anneeObtention)
VALUES (@CandidatId,1,3,2017);

COMMIT;


INSERT INTO rh_status_candidat (idCandidat, idStatus, dateStatus) VALUES ( :idCandidat, 1, :dateSates);


SELECT question.question, reponse.reponse FROM rh_question as question INNER JOIN rh_reponse as reponse on question.idQuestion = reponse.idQuestion;

INSERT INTO rh_candidat_reponse(idCandidat,idReponse) VALUES ()
-- QCM pour chaque domaine
INSERT INTO rh_qcm (idDomaine) VALUES
(1), -- Général
(2), -- Technique
(3), -- Informatique
(4), -- Gestion
(5); -- Commerce

-- QUESTIONS
-- Domaine Général (idQcm = 1)
INSERT INTO rh_question (question, idQcm) VALUES
('Quelle est la capitale de la France ?', 1),
('Combien de continents existe-t-il ?', 1),
('Quelle est la langue officielle du Brésil ?', 1);

-- Domaine Technique (idQcm = 2)
INSERT INTO rh_question (question, idQcm) VALUES
('Quel outil est utilisé pour mesurer la tension ?', 2),
('Quelle unité mesure la puissance électrique ?', 2),
('Quel matériau est conducteur électrique ?', 2);

-- Domaine Informatique (idQcm = 3)
INSERT INTO rh_question (question, idQcm) VALUES
('Que signifie HTML ?', 3),
('Que fait un compilateur ?', 3),
('Quel est le langage de programmation le plus utilisé pour le web ?', 3);

-- Domaine Gestion (idQcm = 4)
INSERT INTO rh_question (question, idQcm) VALUES
('Qu''est-ce qu''un bilan comptable ?', 4),
('Qu''est-ce que la trésorerie ?', 4),
('Que signifie ROI ?', 4);

-- Domaine Commerce (idQcm = 5)
INSERT INTO rh_question (question, idQcm) VALUES
('Quel est l''objectif du marketing ?', 5),
('Qu''est-ce qu''un plan de vente ?', 5),
('Que signifie CRM ?', 5);

-- REPONSES
-- Questions Générales
INSERT INTO rh_reponse (reponse, idQuestion, points) VALUES
('Paris', 1, 1),
('Lyon', 1, 0),
('Marseille', 1, 0),
('7', 2, 1),
('5', 2, 0),
('10', 2, 0),
('Portugais', 3, 1),
('Espagnol', 3, 0),
('Anglais', 3, 0);

-- Questions Techniques
INSERT INTO rh_reponse (reponse, idQuestion, points) VALUES
('Voltmètre', 4, 1),
('Règle', 4, 0),
('Ampèremètre', 4, 0),
('Watt', 5, 1),
('Volt', 5, 0),
('Ampère', 5, 0),
('Cuivre', 6, 1),
('Plastique', 6, 0),
('Verre', 6, 0);

-- Questions Informatique
INSERT INTO rh_reponse (reponse, idQuestion, points) VALUES
('HyperText Markup Language', 7, 1),
('High Technical Machine Language', 7, 0),
('Il traduit le code source en langage machine', 8, 1),
('Il imprime des documents', 8, 0),
('Python', 9, 1),
('C++', 9, 0);

-- Questions Gestion
INSERT INTO rh_reponse (reponse, idQuestion, points) VALUES
('Document financier qui récapitule les actifs et passifs', 10, 1),
('Une facture client', 10, 0),
('Argent disponible pour payer les dettes', 11, 1),
('Les salaires des employés', 11, 0),
('Return on Investment', 12, 1),
('Revenue of Income', 12, 0);

-- Questions Commerce
INSERT INTO rh_reponse (reponse, idQuestion, points) VALUES
('Vendre et satisfaire le client', 13, 1),
('Augmenter les coûts', 13, 0),
('Document qui détaille les objectifs et actions commerciales', 14, 1),
('Une publicité', 14, 0),
('Customer Relationship Management', 15, 1),
('Cost Revenue Margin', 15, 0);




UPDATE rh_poste SET idDomaine = 3 WHERE idPoste = 1; -- Développeur Web -> Informatique
UPDATE rh_poste SET idDomaine = 4 WHERE idPoste = 2; -- Comptable -> Gestion
UPDATE rh_poste SET idDomaine = 5 WHERE idPoste = 3; -- Responsable Commercial -> Commerce
UPDATE rh_poste SET idDomaine = 2 WHERE idPoste = 4; -- Technicien Réseau -> Technique


SELECT c.idCandidat
FROM rh_candidat c
JOIN rh_user_candidat uc ON uc.idCandidat = c.idCandidat
JOIN rh_liste_attente_test lat ON lat.idCandidat = c.idCandidat
LEFT JOIN rh_score_test st ON st.idCandidat = c.idCandidat
WHERE uc.idUser = ?
  AND st.idScoreTest IS NULL;


SELECT ca.idAnnonce
FROM rh_candidat_annonce ca
WHERE ca.idCandidat = ?;


SELECT a.idAnnonce,
       p.nomPoste,
       CASE 
           WHEN ca.idCandidatAnnonce IS NULL THEN 'Non postulé'
           ELSE 'Déjà postulé'
       END AS statutCandidature
FROM rh_annonce a
JOIN rh_poste p ON a.idPoste = p.idPoste
JOIN rh_user_candidat uc ON uc.idUser = 1
JOIN rh_candidat c ON uc.idCandidat = c.idCandidat
LEFT JOIN rh_candidat_annonce ca 
       ON ca.idAnnonce = a.idAnnonce 
      AND ca.idCandidat = c.idCandidat
ORDER BY a.idAnnonce DESC;


SELECT a.idAnnonce,
       p.nomPoste
FROM rh_annonce a
JOIN rh_poste p ON a.idPoste = p.idPoste
JOIN rh_user_candidat uc ON uc.idUser = 1
JOIN rh_candidat c ON uc.idCandidat = c.idCandidat
LEFT JOIN rh_candidat_annonce ca 
       ON ca.idAnnonce = a.idAnnonce 
      AND ca.idCandidat = c.idCandidat
WHERE ca.idCandidatAnnonce IS NULL
ORDER BY a.idAnnonce DESC;




SELECT a.idAnnonce,
       p.nomPoste
FROM rh_annonce a
JOIN rh_poste p ON a.idPoste = p.idPoste
JOIN rh_user_candidat uc ON uc.idUser = 1
JOIN rh_candidat c ON uc.idCandidat = c.idCandidat
JOIN rh_candidat_annonce ca 
       ON ca.idAnnonce = a.idAnnonce 
      AND ca.idCandidat = c.idCandidat
ORDER BY a.idAnnonce DESC;
