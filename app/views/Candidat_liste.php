<?php if (!empty($candidats)): ?>
<div class="row">
    <?php foreach ($candidats as $c): ?>
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex">
                <!-- Image du candidat -->
                <div class="mr-3">
                    <img src="<?= htmlspecialchars($c['photo'] ?? 'assets/img/default-user.png') ?>" 
                         class="rounded-circle" style="width:70px;height:70px;object-fit:cover;" alt="Photo">
                </div>
                <div class="flex-grow-1">
                    <!-- Nom et âge -->
                    <h5 class="mb-1 d-flex justify-content-between align-items-center">
                        <span><?= htmlspecialchars($c['nom'] ?? '') ?> <?= htmlspecialchars($c['prenom'] ?? '') ?></span>
                        <small class="text-muted"><?= htmlspecialchars($c['age'] ?? '') ?> ans</small>
                    </h5>
                    
                    <!-- Domaines et diplômes en badges -->
                    <div class="mb-2">
                        <?php if (!empty($c['domaine'])): ?>
                            <span class="badge badge-info mr-1"><?= htmlspecialchars($c['domaine']) ?></span>
                        <?php endif; ?>
                       
                    </div>

                    <p class="mb-1"><strong>Diplomes:</strong> <?= htmlspecialchars($c['diplomas'] ?? 0) ?></p>

                    <!-- Expérience -->
                    <p class="mb-1"><strong>Expérience:</strong> <?= htmlspecialchars($c['experience'] ?? 0) ?> an(s)</p>

                    <!-- Langues et adresse -->
                    <p class="mb-0">
                        <?php if (!empty($c['langues'])): ?>
                            <strong>Langues:</strong> <?= htmlspecialchars($c['langues']) ?><br>
                        <?php endif; ?>
                        <?php if (!empty($c['adresse'])): ?>
                            <strong>Adresse:</strong> <?= htmlspecialchars($c['adresse']) ?>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="alert alert-info">Aucun candidat trouvé avec les critères sélectionnés.</div>
<?php endif; ?>
