<?php


// For filter options
$agesOptions = range(20, 40);
$genderOptions = ['Homme', 'Femme'];
$domaineOptions = ['Général', 'Technique', 'Informatique', 'Gestion', 'Commerce'];
$degreOptions = ['CEPE', 'BEPC', 'Baccalauréat', 'Licence', 'Master', 'Doctorat'];
$langueOptions = ['Français', 'Anglais', 'Malgache'];
$adresseOptions = ['Antananarivo', 'Toamasina', 'Fianarantsoa', 'Antsirabe'];
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Filtrer CV</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/shop-homepage.css" rel="stylesheet">
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>

    </style>

</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <div class="container">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive"
                    aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </nav>
    </header>

    <!-- Navbar de filtres -->
    <div class="filter-navbar">
        <!-- Filtres actifs -->
        <div id="activeFilters"></div>
        
        <!-- Contrôles de filtres -->
        <div class="filter-controls">
            <!-- Age (typed) -->
            <div class="filter-section">
                <label for="age">Âge</label>
                <div class="age-input-group">
                    <input type="number" id="age" class="form-control" placeholder="25">
                    <button type="button" id="addAge" class="btn btn-sm btn-primary">+</button>
                </div>
            </div>

            <!-- Gender (radio) -->
            <div class="filter-section">
                <label>Genre</label>
                <div class="gender-options">
                    <?php foreach ($genderOptions as $gender): ?>
                        <div>
                            <input type="radio" name="gender" value="<?= $gender ?>" class="filter-radio" id="<?= strtolower($gender) ?>">
                            <label for="<?= strtolower($gender) ?>"><?= $gender ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Diplomas (domain + degree) -->
            <div class="filter-section">
                <label>Diplôme</label>
                <div class="diploma-section">
                    <div class="diploma-selects">
                        <select id="domaine" class="form-control">
                            <option value="">Domaine</option>
                            <?php foreach ($domaineOptions as $domaine): ?>
                                <option value="<?= $domaine ?>"><?= $domaine ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select id="degre" class="form-control">
                            <option value="">Degré</option>
                            <?php foreach ($degreOptions as $degre): ?>
                                <option value="<?= $degre ?>"><?= $degre ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="button" id="addDiploma" class="btn btn-sm btn-primary mt-1">+ Diplôme</button>
                </div>
            </div>

            <!-- Languages -->
            <div class="filter-section">
                <label>Langues</label>
                <select id="languages" class="form-control filter-select">
                    <option value="">Choisir</option>
                    <?php foreach ($langueOptions as $langue): ?>
                        <option value="<?= $langue ?>"><?= $langue ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Address -->
            <div class="filter-section">
                <label for="adresses">Adresse</label>
                <div class="address-input-group">
                    <input type="text" id="adresses" class="form-control" placeholder="Ville">
                    <button type="button" id="addAdresse" class="btn btn-sm btn-primary">+</button>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="col-md-12 candidat-list">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>Liste des Candidats</h4>
                <span class="badge badge-info" id="candidatCount">
                    <?= count($allCandidat) ?> candidat(s) trouvé(s)
                </span>
            </div>

            <div id="candidatList">
                <?php Flight::render('Candidat_liste', [
                    'candidats' => $allCandidat,
                    'filtered' => $filtered ?? false
                ]); ?>
            </div>
        </div>
    </div>

    <footer class="py-5 bg-dark">
        <div class="container">
            <!-- <p class="m-0 text-center text-white">Copyright &copy; Your Website 2020</p> -->
        </div>
    </footer>


    <script>
        let activeFilters = {
            ages: [],
            diplomas: [],
            adresses: [],
            languages: [],
            gender: null
        };

        document.addEventListener("DOMContentLoaded", function () {
            const activeFiltersContainer = document.getElementById("activeFilters");

            function addFilter(group, value) {
                if (group === "gender") {
                    activeFilters.gender = value;
                } else if (group === "diplomas") {
                    const [domaine, degre] = value.split("|");
                    activeFilters.diplomas.push({ domaine, degre });
                } else {
                    activeFilters[group].push(value);
                }
            }

            function removeFilter(group, value) {
                switch (group) {
                    case "gender":
                        activeFilters.gender = null;
                        document.querySelectorAll("input[name='gender']").forEach(r => r.checked = false);
                        break;
                    case "ages":
                        activeFilters.ages = activeFilters.ages.filter(v => v !== value);
                        document.getElementById("age").value = "";
                        break;
                    case "diplomas":
                        activeFilters.diplomas = activeFilters.diplomas.filter(d => d.domaine + "|" + d.degre !== value);
                        break;
                    case "languages":
                        activeFilters.languages = activeFilters.languages.filter(v => v !== value);
                        break;
                    case "adresses":
                        activeFilters.adresses = activeFilters.adresses.filter(v => v !== value);
                        break;
                }
            }

            function createBadge(groupKey, value, text) {
                const badgeValue = groupKey + "_" + value;
                if (!document.querySelector(`[data-value='${badgeValue}']`)) {
                    const badge = document.createElement("span");
                    badge.className = "badge badge-primary mr-1 mb-1";
                    badge.setAttribute("data-value", badgeValue);
                    badge.setAttribute("data-group", groupKey);
                    badge.setAttribute("data-raw", value);

                    const closeSpan = document.createElement("span");
                    closeSpan.className = "ml-1 close";
                    closeSpan.style.cursor = "pointer";
                    closeSpan.innerHTML = "&times;";

                    badge.append(text + " ", closeSpan);
                    activeFiltersContainer.appendChild(badge);
                }
            }

            // Délégation des clics sur les badges
            activeFiltersContainer.addEventListener("click", function (e) {
                if (e.target.classList.contains("close")) {
                    const badge = e.target.parentElement;
                    const groupKey = badge.getAttribute("data-group");
                    const rawValue = badge.getAttribute("data-raw");

                    removeFilter(groupKey, rawValue);
                    badge.remove();
                    sendFilters();
                }
            });

            // Age
            document.getElementById("addAge").addEventListener("click", function () {
                const ageInput = document.getElementById("age");
                const value = ageInput.value;
                if (value) {
                    createBadge("ages", value, "Âge: " + value);
                    addFilter("ages", value);
                    ageInput.value = "";
                    sendFilters();
                }
            });

            // Gender radios
            document.querySelectorAll("input[name='gender']").forEach(radio => {
                radio.addEventListener("change", function () {
                    // enlever les anciens badges de genre
                    document.querySelectorAll("[data-group='gender']").forEach(b => b.remove());
                    createBadge("gender", this.value, "Genre: " + this.value);
                    addFilter("gender", this.value);
                    sendFilters();
                });
            });

            // Diplomas
            document.getElementById("addDiploma").addEventListener("click", function () {
                const dom = document.getElementById("domaine").value;
                const deg = document.getElementById("degre").value;
                if (dom && deg) {
                    const value = dom + "|" + deg;
                    createBadge("diplomas", value, "Diplôme: " + dom + " - " + deg);
                    addFilter("diplomas", value);
                    document.getElementById("domaine").value = "";
                    document.getElementById("degre").value = "";
                    sendFilters();
                }
            });

            // Languages & Addresses
            document.querySelectorAll(".filter-select").forEach(select => {
                select.addEventListener("change", function () {
                    const value = this.value;
                    if (value) {
                        createBadge(this.id, value, this.id + ": " + value);
                        addFilter(this.id, value);
                        this.value = "";
                        sendFilters();
                    }
                });
            });

            // Adresse (input texte)
            document.getElementById("addAdresse").addEventListener("click", function () {
                const adresseInput = document.getElementById("adresses");
                const value = adresseInput.value.trim();
                if (value) {
                    createBadge("adresses", value, "Adresse: " + value);
                    addFilter("adresses", value);
                    adresseInput.value = ""; // reset champ
                    sendFilters();
                }
            });

        });

        // Envoi AJAX
        function sendFilters() {
            $.ajax({
                url: "filtreAll",
                method: "POST",
                data: JSON.stringify(activeFilters),
                contentType: "application/json",
                success: function (response) {
                    $("#candidatList").html(response);
                },
                error: function (err) {
                    console.error("Erreur AJAX:", err);
                }
            });
        }
    </script>


    
</body>

</html>