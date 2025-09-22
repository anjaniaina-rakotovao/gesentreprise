<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>FinJob - Liste des annonces</title>
    <link rel="stylesheet" href="assets/css/styleHome.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="main-content">
        <h1>📢 Liste des annonces</h1>

        <?php if (empty($annonces)): ?>
            <div class="no-jobs-message">
                <p>Aucune annonce disponible pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="annonce-container">
                <?php foreach ($annonces as $a): ?>
                    <div class="annonce-card">
                        <h2><?= htmlspecialchars($a['nomPoste']) ?></h2>
                        <p class="note"><?= htmlspecialchars($a['descriPoste']) ?></p>
                        
                        <p><strong>Âge :</strong>
                            <?php if ($a['ageMax'] != null) {
                                echo $a['ageMin'] . " - " . $a['ageMax'] . " ans";
                            } else {
                                echo "au moins " . $a['ageMin'] . " ans";
                            } ?>
                        </p>
                        
                        <p><strong>Sexe :</strong> <?= htmlspecialchars($a['sexe'] ?? 'Indifférent') ?></p>
                        <p><strong>Expérience :</strong> <?= $a['experience'] ?? 'Non précisé' ?> an(s)</p>

                        <?php if (!empty($a['diplomes'])): ?>
                            <p><strong>Diplômes requis :</strong></p>
                            <ul>
                                <?php foreach ($a['diplomes'] as $d): ?>
                                    <li><?= htmlspecialchars($d['nomDegre'] . ' en ' . $d['nomDomaine']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <?php if (!empty($a['langues'])): ?>
                            <p><strong>Langues requises :</strong></p>
                            <ul>
                                <?php foreach ($a['langues'] as $l): ?>
                                    <li><?= htmlspecialchars($l['langue']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <form action="candidater" method="post">
                            <input type="hidden" name="idAnnonce" value="<?= htmlspecialchars($a['idAnnonce']) ?>">
                            <input type="hidden" name="idUser" value="<?= htmlspecialchars($idUser) ?>">
                            <input type="submit" value="Candidater">
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>