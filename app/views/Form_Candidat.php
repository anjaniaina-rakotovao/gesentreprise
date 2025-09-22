<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styleHome.css">
    <link rel="stylesheet" href="assets/css/styleFormulaire.css">
</head>

<body>
    <?php include 'navbar.php'; ?>

    <!-- Container principal en deux colonnes -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; max-width: 1400px; margin: 2rem auto; padding: 0 2rem;">
        
        <!-- Colonne gauche - Formulaire -->
        <div>
            <form method="post" action="createCandidat" enctype="multipart/form-data" id="candidatForm">
                <h3>Nouvelle Candidature</h3>

                <!-- Nom et Prénom sur la même ligne -->
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" name="nom" required>
                    </div>
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" required>
                    </div>
                </div>

                <label>Date de naissance</label>
                <input type="date" name="dateNaissance" required>

                <label>Adresse</label>
                <input type="text" name="adresse" required>

                <!-- Email et Contact sur la même ligne -->
                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="mail" required>
                    </div>
                    <div class="form-group">
                        <label>Contact</label>
                        <input type="text" name="contact" required>
                    </div>
                </div>

                <div class="gender-options">
                    <label>Sexe:</label>
                    <?php foreach ($gender as $gen): ?>
                        <input type="radio" name="idSexe" value="<?= $gen['idSexe'] ?>"> <?= $gen['genre'] ?>
                    <?php endforeach; ?>
                </div>

                <label>Expérience</label>
                <select name="idExperience">
                    <?php foreach ($allExperiences as $exp): ?>
                        <option value="<?= $exp['idExperience'] ?>"><?= $exp['duree'] ?></option>
                    <?php endforeach; ?>
                </select>

                <!-- Section Langues -->
                <div class="langue-section">
                    <h4>Langues</h4>
                    <div style="display: flex; gap: 1rem; align-items: end; margin-bottom: 1rem;">
                        <div style="flex: 1;">
                            <label>Sélectionner une langue</label>
                            <select id="langue-select">
                                <?php foreach ($allLanguages as $lang): ?>
                                    <option value="<?= $lang['idLangue'] ?>"><?= $lang['langue'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="button" onclick="addLangue()">+ Ajouter</button>
                    </div>
                    <ul id="langues-list"></ul>
                    <div id="langues-hidden"></div>
                </div>

                <!-- Section Diplômes -->
                <div class="diplome-section">
                    <h4>Diplômes</h4>
                    <div class="diplome-controls">
                        <div>
                            <label>Domaine</label>
                            <select id="domaine-select">
                                <?php foreach ($allDomaines as $dom): ?>
                                    <option value="<?= $dom['idDomaine'] ?>"><?= $dom['nomDomaine'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label>Degré</label>
                            <select id="degre-select">
                                <?php foreach ($allDegres as $deg): ?>
                                    <option value="<?= $deg['idDegre'] ?>"><?= $deg['nomDegre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label>Année</label>
                            <input type="number" id="annee-input" placeholder="2023">
                        </div>
                        <button type="button" onclick="addDiplome()">+ Ajouter</button>
                    </div>
                    <ul id="diplomes-list"></ul>
                    <div id="diplomes-hidden"></div>
                </div>

                <label>Photo de profil</label>
                <input type="hidden" name="MAX_FILE_SIZE" value="100000">
                <input type="file" name="image">

                <label>Date de candidature</label>
                <input type="date" name="dateCandidature" required>

                <input type="hidden" name="idAnnonce" value="<?= $idAnnonce ?>">
                <input type="hidden" name="idUser" value="<?= $idUser ?>">

                <button type="submit" name="submit">Enregistrer la candidature</button>
            </form>
        </div>

        <!-- Colonne droite - Résumé de l'annonce -->
        <div style="position: sticky; top: 2rem; height: fit-content;">
            <div style="border: 1px solid #e9ecef; padding: 1.5rem; border-radius: 15px; background: white; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);">
                <h4 style="color: #2c3e50; font-size: 1.2rem; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e9ecef;">Résumé de l'annonce</h4>
                <?php if (!empty($annonce['annonce'])): ?>
                    <div style="font-size: 0.9rem; line-height: 1.5;">
                        <p style="margin-bottom: 0.8rem;"><strong style="color: #667eea;">Poste:</strong> <?= $annonce['annonce']['nomPoste'] ?></p>
                        <p style="margin-bottom: 0.8rem;"><strong style="color: #667eea;">Genre requis:</strong> <?= $annonce['annonce']['genre'] ?></p>
                        <p style="margin-bottom: 0.8rem;"><strong style="color: #667eea;">Expérience:</strong> <?= $annonce['annonce']['duree'] ?></p>

                        <?php if (!empty($annonce['diplomes'])): ?>
                            <p style="margin-bottom: 0.5rem;"><strong style="color: #667eea;">Diplômes requis:</strong></p>
                            <ul style="margin-left: 1rem; margin-bottom: 0.8rem; font-size: 0.85rem;">
                                <?php foreach ($annonce['diplomes'] as $dip): ?>
                                    <li style="margin-bottom: 0.3rem;"><?= $dip['nomDegre'] ?> - <?= $dip['nomDomaine'] ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <?php if (!empty($annonce['langues'])): ?>
                            <p style="margin-bottom: 0.5rem;"><strong style="color: #667eea;">Langues requises:</strong></p>
                            <ul style="margin-left: 1rem; font-size: 0.85rem;">
                                <?php foreach ($annonce['langues'] as $lang): ?>
                                    <li style="margin-bottom: 0.3rem;"><?= $lang['langue'] ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p style="color: #6c757d; font-style: italic; font-size: 0.9rem;">Aucune information disponible pour cette annonce.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- CSS responsive pour mobile -->
    <style>
        @media (max-width: 768px) {
            div[style*="grid-template-columns: 2fr 1fr"] {
                display: block !important;
            }
            
            div[style*="position: sticky"] {
                position: static !important;
                margin-top: 2rem;
            }
        }
    </style>

    <script>
        // ---- Langues ----
        function addLangue() {
            let select = document.getElementById("langue-select");
            let value = select.value;
            let text = select.options[select.selectedIndex].text;

            if (document.getElementById("langue-" + value)) return; // éviter doublon

            // Liste affichée
            let li = document.createElement("li");
            li.id = "langue-" + value;
            li.innerHTML = `${text} <button type="button" onclick="removeLangue('${value}')">❌</button>`;
            document.getElementById("langues-list").appendChild(li);

            // Input caché pour le POST
            let hidden = document.createElement("input");
            hidden.type = "hidden";
            hidden.name = "langues[]";
            hidden.value = value;
            hidden.id = "hidden-langue-" + value;
            document.getElementById("langues-hidden").appendChild(hidden);
        }

        function removeLangue(value) {
            document.getElementById("langue-" + value).remove();
            document.getElementById("hidden-langue-" + value).remove();
        }

        // ---- Diplômes ----
        let diplomeIndex = 0;
        function addDiplome() {
            let domaineSelect = document.getElementById("domaine-select");
            let degreSelect = document.getElementById("degre-select");
            let anneeInput = document.getElementById("annee-input");

            let domaineId = domaineSelect.value;
            let degreId = degreSelect.value;
            let annee = anneeInput.value;

            if (!annee) {
                alert("Veuillez entrer une année");
                return;
            }

            let itemId = "diplome-" + diplomeIndex;

            // Liste affichée
            let li = document.createElement("li");
            li.id = itemId;
            li.innerHTML = `${domaineSelect.options[domaineSelect.selectedIndex].text} - ${degreSelect.options[degreSelect.selectedIndex].text} (${annee}) 
            <button type="button" onclick="removeDiplome('${itemId}')">❌</button>`;
            document.getElementById("diplomes-list").appendChild(li);

            // Inputs cachés pour le POST
            let container = document.createElement("div");
            container.id = "hidden-" + itemId;
            container.innerHTML = `
            <input type="hidden" name="diplomas[${diplomeIndex}][idDomaine]" value="${domaineId}">
            <input type="hidden" name="diplomas[${diplomeIndex}][idDegre]" value="${degreId}">
            <input type="hidden" name="diplomas[${diplomeIndex}][annee]" value="${annee}">
        `;
            document.getElementById("diplomes-hidden").appendChild(container);

            diplomeIndex++;
            anneeInput.value = "";
        }

        function removeDiplome(itemId) {
            document.getElementById(itemId).remove();
            document.getElementById("hidden-" + itemId).remove();
        }
    </script>

</body>

</html>