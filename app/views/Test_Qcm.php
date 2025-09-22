<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/css/styleQcm.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test QCM</title>
</head>
<body>
    <?= $idUser?>
    <div class="test-container">
        <!-- Colonne gauche - Questions -->
        <div class="questions-panel">
            <h2 class="questions-title">📋 Questions</h2>
            <ul class="questions-list">
                <?php foreach ($questions as $index => $question): ?>
                    <li class="question-item">
                        <button type="button" class="question-btn" onclick="showResponse(<?= $question['idQuestion'] ?>)" id="question-<?= $question['idQuestion'] ?>">
                            <strong>Q<?= $index + 1 ?>:</strong> <?= htmlspecialchars($question['question']) ?>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Colonne droite - Réponses -->
        <div class="answers-panel">
            <h2 class="answers-title">✅ Réponses</h2>
            <div class="answers-content" id="defaultMessage">
                <p>👈 Sélectionnez une question pour voir les réponses</p>
            </div>
            
            <!-- Zone où apparaîtront les réponses -->
            <?php foreach ($questions as $question): ?>
                <div class="response-container" id="listeReponse-<?= $question['idQuestion'] ?>" style="display: none;"></div>
            <?php endforeach; ?>
        </div>

        <!-- Footer avec bouton terminer -->
        <div class="test-footer">
            <form method="post" action="submitTest" id="testForm">
                <input type="hidden" name="idCandidat" value="<?= $idCandidat ?>">
                <input type="hidden" name="idUser" value="<?= $idUser ?>">
                <input type="hidden" name="answersJson" id="answersJson">
                <button type="submit" class="finish-btn">🏁 Terminer le test</button>
            </form>
        </div>
    </div>

    <script>
        let answers = [];
        let currentQuestionId = null;

        function showResponse(idQuestion) {
            // Masquer le message par défaut
            document.getElementById('defaultMessage').style.display = 'none';
            
            // Masquer toutes les zones de réponses
            document.querySelectorAll('.response-container').forEach(container => {
                container.style.display = 'none';
            });
            
            // Retirer la classe active de tous les boutons
            document.querySelectorAll('.question-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Ajouter la classe active au bouton cliqué
            document.getElementById('question-' + idQuestion).classList.add('active');
            
            // Afficher la zone de réponse correspondante
            let container = document.getElementById("listeReponse-" + idQuestion);
            container.style.display = 'block';
            currentQuestionId = idQuestion;

            // Si les réponses sont déjà chargées, ne pas refaire l'appel
            if (container.innerHTML.trim() !== '') {
                return;
            }

            fetch('./getReponse', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'idQuestion=' + encodeURIComponent(idQuestion)
            })
            .then(response => response.json())
            .then(reponses => {
                if (reponses.length === 0) {
                    container.innerHTML = "<div class='status-message'>❌ Aucune réponse trouvée</div>";
                    return;
                }

                let form = document.createElement("form");
                form.className = "response-form";
                form.id = "form-" + idQuestion;

                reponses.forEach(rep => {
                    let option = document.createElement("div");
                    option.className = "response-option";
                    option.innerHTML = `
                        <input type="radio" name="question_${idQuestion}" value="${rep.idReponse}" id="rep_${rep.idReponse}">
                        <label for="rep_${rep.idReponse}">${rep.reponse}</label>
                    `;
                    form.appendChild(option);
                });

                let btn = document.createElement("button");
                btn.type = "button";
                btn.className = "approve-btn";
                btn.textContent = "✅ Approuver cette réponse";
                btn.onclick = function () { approveAnswer(idQuestion); };
                form.appendChild(btn);

                container.appendChild(form);
            })
            .catch(error => {
                console.error("Erreur :", error);
                container.innerHTML = "<div class='status-message'>❌ Erreur lors du chargement des réponses</div>";
            });
        }

        function approveAnswer(idQuestion) {
            let radios = document.getElementsByName("question_" + idQuestion);
            let selected = null;
            radios.forEach(r => { if (r.checked) selected = r.value; });

            if (!selected) {
                alert("⚠️ Veuillez choisir une réponse avant d'approuver !");
                return;
            }

            let existing = answers.findIndex(a => a.idQuestion == idQuestion);
            if (existing >= 0) {
                answers[existing].idReponse = selected;
            } else {
                answers.push({ idQuestion: idQuestion, idReponse: selected });
            }

            // Marquer visuellement la question comme répondue
            let questionBtn = document.getElementById('question-' + idQuestion);
            questionBtn.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
            
            alert("✅ Réponse enregistrée avec succès !");
            console.log(answers);
        }

        document.getElementById('testForm').addEventListener('submit', function(e){
            document.getElementById('answersJson').value = JSON.stringify(answers);
        });
    </script>
</body>
</html>
