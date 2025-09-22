-- Sexe
insert into rh_sexe (genre) values ('Homme'), ('Femme');

insert into rh_user(username,motDePasse) values ('Anja','anja');
-- Expérience
insert into rh_experience (duree) values (0), (1), (3), (5), (10);

-- Langues
insert into rh_langue (langue) values ('Français'), ('Anglais'), ('Malgache');

-- Domaines
insert into rh_domaine (nomDomaine) values
('Général'),
('Technique'),
('Informatique'),
('Gestion'),
('Commerce'),
('Ressources Humaines'),
('Management'),
('Finance');


-- Degrés
insert into rh_degre (nomDegre) values 
('CEPE'),
('BEPC'),
('Baccalauréat'),
('Licence'),
('Master'),
('Doctorat');

-- Postes
insert into rh_poste (nomPoste) values 
('Développeur Web'),
('Comptable'),
('Responsable Commercial'),
('Technicien Réseau'),
('Assistant Ressources Humaines'),
('Chef de Projet');


-- Statuts de candidature
insert into rh_status (nomStatus) values 
('non-lue'),
('lue'),
('entretien-non'),
('entretien-oui'),
('accepté'),
('rejetté');

-- Libellés de test/entretien (optionnel si tu veux rattacher ailleurs)
insert into rh_libelle (nom) values ('Test'), ('Entretien');


-- QCM pour Informatique
insert into rh_qcm (idDomaine) values (3);

-- Questions Informatique (idQcm = 1 supposons)
insert into rh_question (question, idQcm) values
('Que signifie HTML ?', 1),
('Quel protocole est utilisé pour envoyer des emails ?', 1),
('Quelle commande Linux permet de lister les fichiers ?', 1),
('Quelle est la complexité de la recherche binaire ?', 1),
('Quel est le port par défaut de HTTP ?', 1),
('Quelle extension est utilisée pour les fichiers Python ?', 1),
('Qui a créé Linux ?', 1),
('Quelle commande Git permet de créer une nouvelle branche ?', 1),
('Quel langage est utilisé pour Android ?', 1),
('Quelle base de données utilise le port 3306 ?', 1);

-- Réponses
insert into rh_reponse (reponse, idQuestion, points) values
-- Q1
('HyperText Markup Language', 1, 1),
('HighText Machine Language', 1, 0),
('Hyper Transfer Mark Language', 1, 0),
('Home Tool Markup Language', 1, 0),

-- Q2
('SMTP', 2, 1),
('FTP', 2, 0),
('HTTP', 2, 0),
('SSH', 2, 0),

-- Q3
('ls', 3, 1),
('cd', 3, 0),
('rm', 3, 0),
('pwd', 3, 0),

-- Q4
('O(log n)', 4, 1),
('O(n)', 4, 0),
('O(n^2)', 4, 0),
('O(1)', 4, 0),

-- Q5
('80', 5, 1),
('21', 5, 0),
('22', 5, 0),
('25', 5, 0),

-- Q6
('.py', 6, 1),
('.java', 6, 0),
('.exe', 6, 0),
('.txt', 6, 0),

-- Q7
('Linus Torvalds', 7, 1),
('Bill Gates', 7, 0),
('Steve Jobs', 7, 0),
('Richard Stallman', 7, 0),

-- Q8
('git branch', 8, 1),
('git init', 8, 0),
('git commit', 8, 0),
('git merge', 8, 0),

-- Q9
('Java', 9, 1),
('C#', 9, 0),
('PHP', 9, 0),
('C++', 9, 0),

-- Q10
('MySQL', 10, 1),
('Oracle', 10, 0),
('PostgreSQL', 10, 0),
('SQL Server', 10, 0);


-- QCM pour Finance
insert into rh_qcm (idDomaine) values (8);

-- Questions Finance (idQcm = 2)
insert into rh_question (question, idQcm) values
('Quel est le rôle principal d''un comptable ?', 2),
('Quel document comptable résume les actifs et passifs ?', 2),
('Quelle est la différence entre un débit et un crédit ?', 2),
('Que signifie TVA ?', 2),
('Quel est l''objectif d''un audit comptable ?', 2),
('Quelle méthode est utilisée pour amortir un bien ?', 2),
('Quel document sert à enregistrer les ventes ?', 2),
('Quel compte représente les dettes de l''entreprise ?', 2),
('Qu''est-ce qu''un bilan fonctionnel ?', 2),
('Quel logiciel est le plus utilisé pour la comptabilité ?', 2);

-- Réponses Finance
insert into rh_reponse (reponse, idQuestion, points) values
-- Q1
('Préparer les repas de l''entreprise', 11, 0),
('Gérer les comptes et les écritures financières', 11, 1),
('Diriger les ressources humaines', 11, 0),
('Programmer des applications web', 11, 0),

-- Q2
('Le bilan', 12, 1),
('Le budget prévisionnel', 12, 0),
('Le relevé bancaire', 12, 0),
('La facture fournisseur', 12, 0),

-- Q3
('Le débit augmente l''actif, le crédit l''augmente aussi', 13, 0),
('Le débit augmente l''actif, le crédit augmente le passif', 13, 1),
('Le débit sert uniquement aux salaires', 13, 0),
('Aucune différence', 13, 0),

-- Q4
('Taxe sur la Valeur Ajoutée', 14, 1),
('Taxe sur la Vente Annuelle', 14, 0),
('Taxe Variable d''Administration', 14, 0),
('Tarif de Valeur Associée', 14, 0),

-- Q5
('Vérifier la conformité et la sincérité des comptes', 15, 1),
('Augmenter les ventes', 15, 0),
('Recruter du personnel', 15, 0),
('Gérer la logistique', 15, 0),

-- Q6
('Linéaire ou dégressif', 16, 1),
('Progressif ou aléatoire', 16, 0),
('Automatique uniquement', 16, 0),
('Aucune méthode', 16, 0),

-- Q7
('Journal comptable', 17, 1),
('Facture de fournisseur', 17, 0),
('Bilan financier', 17, 0),
('Lettre de mission', 17, 0),

-- Q8
('Passif', 18, 1),
('Actif', 18, 0),
('Capitaux propres', 18, 0),
('Charges', 18, 0),

-- Q9
('Document qui analyse le fonctionnement et la structure financière', 19, 1),
('Document de suivi du personnel', 19, 0),
('Document marketing', 19, 0),
('Document logistique', 19, 0),

-- Q10
('Sage', 20, 1),
('Photoshop', 20, 0),
('Excel uniquement', 20, 0),
('AutoCAD', 20, 0);

-- QCM pour Gestion
insert into rh_qcm (idDomaine) values (4);

-- Questions Gestion (idQcm = 3)
insert into rh_question (question, idQcm) values
('Qu''est-ce que la planification stratégique ?', 3),
('Quelle est la fonction principale du contrôle de gestion ?', 3),
('Qu''est-ce qu''un indicateur de performance (KPI) ?', 3),
('Quelle est la différence entre management et gestion ?', 3),
('Qu''est-ce que la gestion des ressources ?', 3),
('Quel est l''objectif d''un budget prévisionnel ?', 3),
('Qu''est-ce qu''une analyse SWOT ?', 3),
('Quel outil est utilisé pour suivre les coûts ?', 3),
('Qu''est-ce qu''un reporting ?', 3),
('Quel document résume les objectifs annuels ?', 3);

-- Réponses Gestion
insert into rh_reponse (reponse, idQuestion, points) values
-- Q21
('Fixer des objectifs à long terme pour l''entreprise', 21, 1),
('Suivre les emails du personnel', 21, 0),
('Contrôler la comptabilité uniquement', 21, 0),
('Organiser les pauses du personnel', 21, 0),

-- Q22
('Analyser et contrôler les coûts et performances', 22, 1),
('Gérer uniquement les ressources humaines', 22, 0),
('Rédiger les contrats fournisseurs', 22, 0),
('Planifier les vacances', 22, 0),

-- Q23
('Indicateur mesurant la performance d''une activité', 23, 1),
('Document marketing', 23, 0),
('Liste des employés', 23, 0),
('Rapport logistique', 23, 0),

-- Q24
('Le management est l''art de diriger, la gestion organise les ressources', 24, 1),
('Il n''y a aucune différence', 24, 0),
('La gestion est plus importante que le management', 24, 0),
('Le management est seulement RH', 24, 0),

-- Q25
('Optimiser l''utilisation des ressources disponibles', 25, 1),
('Contrôler la sécurité informatique', 25, 0),
('Programmer le site web', 25, 0),
('Créer des comptes bancaires', 25, 0),

-- Q26
('Planifier les dépenses et revenus pour atteindre les objectifs', 26, 1),
('Créer un site web', 26, 0),
('Recruter du personnel uniquement', 26, 0),
('Gérer les stocks physiques', 26, 0),

-- Q27
('Analyse des forces, faiblesses, opportunités et menaces', 27, 1),
('Document juridique', 27, 0),
('Rapport RH', 27, 0),
('Feuille de calcul comptable', 27, 0),

-- Q28
('Tableau de suivi des coûts et budgets', 28, 1),
('Logiciel de messagerie', 28, 0),
('Agenda du personnel', 28, 0),
('Document marketing', 28, 0),

-- Q29
('Document qui synthétise les résultats et actions', 29, 1),
('Contrat fournisseur', 29, 0),
('Planning vacances', 29, 0),
('Rapport comptable uniquement', 29, 0),

-- Q30
('Plan d''action annuel ou budget annuel', 30, 1),
('Liste des employés', 30, 0),
('Manuel de procédures', 30, 0),
('Plan de communication', 30, 0);


-- QCM pour Commerce
insert into rh_qcm (idDomaine) values (5);

-- Questions Commerce (idQcm = 4)
insert into rh_question (question, idQcm) values
('Qu''est-ce qu''une stratégie commerciale ?', 4),
('Qu''est-ce que le marketing mix ?', 4),
('Quelle est la différence entre B2B et B2C ?', 4),
('Quel indicateur mesure le chiffre d''affaires ?', 4),
('Qu''est-ce qu''un plan de vente ?', 4),
('Quel outil est utilisé pour gérer la relation client ?', 4),
('Qu''est-ce qu''une étude de marché ?', 4),
('Qu''est-ce qu''une marge brute ?', 4),
('Comment fidéliser un client ?', 4),
('Quel est l''objectif principal du commerce ?', 4);

-- Réponses Commerce
insert into rh_reponse (reponse, idQuestion, points) values
-- Q31
('Plan d''action pour atteindre les objectifs commerciaux', 31, 1),
('Liste des employés', 31, 0),
('Budget RH', 31, 0),
('Document juridique', 31, 0),

-- Q32
('Produit, prix, place, promotion', 32, 1),
('Marketing digital seulement', 32, 0),
('Analyse SWOT', 32, 0),
('Planification RH', 32, 0),

-- Q33
('B2B = entreprise à entreprise, B2C = entreprise à client', 33, 1),
('Il n''y a aucune différence', 33, 0),
('B2C = entreprise à entreprise', 33, 0),
('B2B = entreprise à client', 33, 0),

-- Q34
('Chiffre d''affaires total', 34, 1),
('Nombre d''employés', 34, 0),
('Nombre de clients', 34, 0),
('Bilan annuel', 34, 0),

-- Q35
('Document décrivant les actions de vente à réaliser', 35, 1),
('Plan RH', 35, 0),
('Agenda des réunions', 35, 0),
('Rapport marketing', 35, 0),

-- Q36
('CRM (Customer Relationship Management)', 36, 1),
('ERP', 36, 0),
('Logiciel comptable', 36, 0),
('Excel uniquement', 36, 0),

-- Q37
('Analyse des besoins et comportements des clients', 37, 1),
('Rapport RH', 37, 0),
('Plan financier', 37, 0),
('Document marketing interne', 37, 0),

-- Q38
('Revenu après déduction des coûts directs', 38, 1),
('Chiffre d''affaires total', 38, 0),
('Budget annuel', 38, 0),
('Nombre de clients', 38, 0),

-- Q39
('Proposer des offres et services adaptés', 39, 1),
('Réduire les coûts uniquement', 39, 0),
('Augmenter le nombre d''employés', 39, 0),
('Faire un bilan annuel', 39, 0),

-- Q40
('Vendre et satisfaire les clients', 40, 1),
('Réduire les coûts RH', 40, 0),
('Créer un site web', 40, 0),
('Planifier les vacances', 40, 0);

-- QCM pour Ressources Humaines
insert into rh_qcm (idDomaine) values (6);

-- Questions RH (idQcm = 5)
insert into rh_question (question, idQcm) values
('Qu''est-ce que le recrutement ?', 5),
('Qu''est-ce que la gestion des talents ?', 5),
('Qu''est-ce que la formation professionnelle ?', 5),
('Quel document décrit les missions d''un poste ?', 5),
('Qu''est-ce qu''une évaluation annuelle ?', 5),
('Qu''est-ce que la politique RH ?', 5),
('Comment motiver les employés ?', 5),
('Qu''est-ce qu''un entretien individuel ?', 5),
('Qu''est-ce qu''un plan de carrière ?', 5),
('Quel outil suit les congés des employés ?', 5);

-- Réponses RH
insert into rh_reponse (reponse, idQuestion, points) values
-- Q41
('Processus d''embauche de nouveaux collaborateurs', 41, 1),
('Plan marketing', 41, 0),
('Gestion financière', 41, 0),
('Création de site web', 41, 0),

-- Q42
('Identifier et développer les compétences des employés', 42, 1),
('Planifier les ventes', 42, 0),
('Contrôler les coûts uniquement', 42, 0),
('Créer un rapport RH', 42, 0),

-- Q43
('Programme visant à améliorer les compétences des employés', 43, 1),
('Plan de vente', 43, 0),
('Audit financier', 43, 0),
('Création de site web', 43, 0),

-- Q44
('Fiche de poste', 44, 1),
('Rapport commercial', 44, 0),
('Budget annuel', 44, 0),
('Planning vacances', 44, 0),

-- Q45
('Bilan des performances d''un employé sur l''année', 45, 1),
('Plan de vente', 45, 0),
('Rapport informatique', 45, 0),
('Document marketing', 45, 0),

-- Q46
('Règles et orientations pour la gestion du personnel', 46, 1),
('Planification commerciale', 46, 0),
('Analyse de marché', 46, 0),
('Budget marketing', 46, 0),

-- Q47
('Reconnaissance, récompense et encouragement', 47, 1),
('Créer un site web', 47, 0),
('Contrôler les stocks', 47, 0),
('Planifier les ventes', 47, 0),

-- Q48
('Discussion individuelle pour évaluer ou orienter l''employé', 48, 1),
('Réunion de gestion commerciale', 48, 0),
('Rapport financier', 48, 0),
('Plan marketing', 48, 0),

-- Q49
('Plan pour progresser dans sa carrière', 49, 1),
('Contrôler les coûts uniquement', 49, 0),
('Créer un site web', 49, 0),
('Planifier les vacances', 49, 0),

-- Q50
('Logiciel de gestion des congés et absences', 50, 1),
('Excel uniquement', 50, 0),
('CRM', 50, 0),
('Plan marketing', 50, 0);

-- QCM pour Management
insert into rh_qcm (idDomaine) values (7);

-- Questions Management (idQcm = 6)
insert into rh_question (question, idQcm) values
('Qu''est-ce que le leadership ?', 6),
('Quel est le rôle d''un manager ?', 6),
('Qu''est-ce que la délégation ?', 6),
('Qu''est-ce que la motivation au travail ?', 6),
('Qu''est-ce qu''une équipe performante ?', 6),
('Qu''est-ce que le management de projet ?', 6),
('Quel est l''objectif d''un tableau de bord ?', 6),
('Qu''est-ce que la communication interne ?', 6),
('Qu''est-ce qu''une prise de décision ?', 6),
('Quel est le rôle de la planification stratégique ?', 6);

-- Réponses Management
insert into rh_reponse (reponse, idQuestion, points) values
-- Q51
('Capacité à influencer et guider une équipe', 51, 1),
('Créer un site web', 51, 0),
('Gérer uniquement la comptabilité', 51, 0),
('Planifier les vacances', 51, 0),

-- Q52
('Organiser, diriger et superviser les équipes', 52, 1),
('Recruter uniquement', 52, 0),
('Envoyer des emails', 52, 0),
('Créer un rapport marketing', 52, 0),

-- Q53
('Confier des responsabilités à un collaborateur', 53, 1),
('Contrôler uniquement les coûts', 53, 0),
('Planifier les congés', 53, 0),
('Créer un document juridique', 53, 0),

-- Q54
('Encourager et stimuler les employés', 54, 1),
('Créer un site web', 54, 0),
('Analyser les comptes uniquement', 54, 0),
('Planifier les vacances', 54, 0),

-- Q55
('Groupe atteignant ses objectifs efficacement', 55, 1),
('Liste des employés', 55, 0),
('Budget annuel', 55, 0),
('Plan marketing', 55, 0),

-- Q56
('Planification, organisation et suivi d''un projet', 56, 1),
('Créer un site web', 56, 0),
('Analyser la comptabilité uniquement', 56, 0),
('Planifier les vacances', 56, 0),

-- Q57
('Suivre les indicateurs pour piloter l''activité', 57, 1),
('Créer un site web', 57, 0),
('Analyser les comptes uniquement', 57, 0),
('Planifier les vacances', 57, 0),

-- Q58
('Communication interne à l''entreprise', 58, 1),
('Créer un site web', 58, 0),
('Analyser les comptes uniquement', 58, 0),
('Planifier les vacances', 58, 0),

-- Q59
('Choix entre plusieurs options pour atteindre un objectif', 59, 1),
('Créer un site web', 59, 0),
('Analyser les comptes uniquement', 59, 0),
('Planifier les vacances', 59, 0),

-- Q60
('Définir la direction et les objectifs à long terme', 60, 1),
('Créer un site web', 60, 0),
('Analyser les comptes uniquement', 60, 0),
('Planifier les vacances', 60, 0);

-- Mise à jour des domaines pour chaque poste
UPDATE rh_poste SET idDomaine = 3 WHERE idPoste = 1; -- Développeur Web -> Informatique
UPDATE rh_poste SET idDomaine = 8 WHERE idPoste = 2; -- Comptable -> Finance
UPDATE rh_poste SET idDomaine = 5 WHERE idPoste = 3; -- Responsable Commercial -> Commerce
UPDATE rh_poste SET idDomaine = 3 WHERE idPoste = 4; -- Technicien Réseau -> Informatique
UPDATE rh_poste SET idDomaine = 6 WHERE idPoste = 5; -- Assistant RH -> Ressources Humaines
UPDATE rh_poste SET idDomaine = 7 WHERE idPoste = 6; -- Chef de Projet -> Management

-- Mise à jour des descriptions
UPDATE rh_poste 
SET descriPoste = 'Développe et maintient des sites web, maîtrise HTML, CSS, JavaScript et PHP'
WHERE idPoste = 1;

UPDATE rh_poste 
SET descriPoste = 'Gère la comptabilité de l''entreprise : bilans, factures, fiscalité et paie'
WHERE idPoste = 2;

UPDATE rh_poste 
SET descriPoste = 'Développe la stratégie commerciale, prospecte de nouveaux clients et assure le suivi des ventes'
WHERE idPoste = 3;

UPDATE rh_poste 
SET descriPoste = 'Assure l''installation, la maintenance et le dépannage du réseau informatique'
WHERE idPoste = 4;

UPDATE rh_poste 
SET descriPoste = 'Assiste la gestion du personnel, prépare les documents RH et suit les dossiers des employés'
WHERE idPoste = 5;

UPDATE rh_poste 
SET descriPoste = 'Planifie, coordonne et supervise les projets pour atteindre les objectifs fixés'
WHERE idPoste = 6;
