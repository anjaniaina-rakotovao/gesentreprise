<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/css/styleListe.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinJob - Tests à passer</title>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="main-content">
        <h1 class="page-title">📝 Tests à passer</h1>

        <?php if (!empty($listeTest)): ?>
            <div class="test-list-container">
                <div class="list-header">
                    <span class="header-icon">📋</span>
                    <h2>Vos demandes de test</h2>
                    <span class="test-count"><?= count($listeTest) ?></span>
                </div>

                <?php foreach ($listeTest as $l): ?>
                    <div class="test-item">
                        <form action="passTest" method="post">
                            <input type="hidden" name="idCandidat" value="<?= $l['candidat']['idCandidat'] ?>">
                            <input type="hidden" name="idUser" value="<?= $idUser ?>">
                            
                            <div class="test-info">
                                <h3 class="position-title"><?= htmlspecialchars($l['annonce']['nomPoste']) ?></h3>
                                <div class="test-meta">
                                    <div class="meta-item">
                                        <span class="meta-icon">🏢</span>
                                        <span>Entreprise</span>
                                    </div>
                                    <div class="meta-item">
                                        <span class="meta-icon">⏱️</span>
                                        <span>Test en attente</span>
                                    </div>
                                    <span class="status-badge">Nouveau</span>
                                </div>
                            </div>
                            
                            <button type="submit" class="test-submit-btn">
                                Commencer le test
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-tests-message">
                <span class="no-tests-icon">📝</span>
                <p>Aucune demande de test pour l'instant</p>
                <p style="font-size: 0.9rem; margin-top: 0.5rem; color: #95a5a6;">
                    Les tests apparaîtront ici lorsque les employeurs vous en proposeront.
                </p>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>