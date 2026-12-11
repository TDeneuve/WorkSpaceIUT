<?php require __DIR__ . '/../layout/header.php'; ?>

<h1 class="mb-4">Nos espaces</h1>

<!-- filtres en direct (scripts.js) -->
<div class="mb-4 p-3 border rounded bg-body-tertiary">
<div class="row g-4">
    <div class="col-md-5">
        <label class="form-label" for="filtre-capacite">Capacité minimale : <strong><span id="valeur-capacite">1</span> pers.</strong></label>
        <input class="form-range" type="range" id="filtre-capacite" min="1" max="<?= (int) ($capaciteMax ?? 1) ?>" step="1" value="1">
    </div>
    <div class="col-md-5">
        <label class="form-label" for="filtre-budget">Budget horaire max : <strong><span id="valeur-budget"><?= (int) ($tarifMax ?? 0) ?></span> €</strong></label>
        <input class="form-range" type="range" id="filtre-budget" min="0" max="<?= (int) ($tarifMax ?? 0) ?>" step="1" value="<?= (int) ($tarifMax ?? 0) ?>">
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-outline-secondary w-100" type="button" id="reset-filtres">Réinitialiser</button>
    </div>
</div>
</div>

<p class="text-body-secondary" id="compteur-espaces"></p>

<div class="row g-3" id="liste-espaces">
    <?php foreach (($espaces ?? []) as $espace) : ?>
    <div class="col-sm-6 col-lg-4 carte-espace" data-capacite="<?= (int) $espace['capacite'] ?>" data-tarif="<?= htmlspecialchars($espace['tarif_horaire']) ?>">
        <div class="card h-100 carte-bord">
            <div class="card-body">
                <h2 class="card-title h5"><?= htmlspecialchars($espace['nom']) ?></h2>
                <p class="mb-2">
                    <span class="badge text-bg-secondary"><?= (int) $espace['capacite'] ?> pers.</span>
                    <span class="badge text-bg-primary"><?= htmlspecialchars($espace['tarif_horaire']) ?> € / h</span>
                </p>
                <p class="card-text text-body-secondary small"><?= htmlspecialchars($espace['equipements'] ?? '') ?></p>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a class="btn btn-primary btn-sm" href="?c=Reservation&a=formulaire&espace_id=<?= (int) $espace['id'] ?>">Réserver cet espace</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<p class="alert alert-warning d-none" id="aucun-espace">Aucun espace ne correspond à vos critères. Baissez la capacité ou augmentez le budget.</p>

<?php require __DIR__ . '/../layout/footer.php'; ?>
