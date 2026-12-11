<?php require __DIR__ . '/../layout/header.php'; ?>

<h1 class="mb-4">Réserver un espace</h1>

<?php if (!empty($erreur)) : ?>
<div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<div class="row g-4">
    <form method="post" action="index.php?c=Reservation&a=enregistrer" class="col-md-7" id="form-reservation" novalidate>
        <div class="mb-3">
            <label class="form-label" for="espace_id">Espace</label>
            <select class="form-select" id="espace_id" name="espace_id" required>
                <option value="">-- Choisir un espace --</option>
                <?php $espaces = $espaces ?? []; ?>
                <?php $espaceChoisi = $espaceChoisi ?? null; ?>
                <?php foreach ($espaces as $espace) : ?>
                <option value="<?= (int) $espace['id'] ?>" data-tarif="<?= htmlspecialchars($espace['tarif_horaire']) ?>" <?= $espaceChoisi === (int) $espace['id'] ? 'selected' : '' ?>><?= htmlspecialchars($espace['nom']) ?> (<?= (int) $espace['capacite'] ?> pers. — <?= htmlspecialchars($espace['tarif_horaire']) ?> €/h)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label" for="date_reservation">Date</label>
            <?php $dateMin = $dateMin ?? date('Y-m-d'); ?>
            <?php $dateChoisie = $dateChoisie ?? $dateMin; ?>
            <input class="form-control" type="date" id="date_reservation" name="date_reservation" min="<?= htmlspecialchars($dateMin) ?>" required value="<?= htmlspecialchars($dateChoisie) ?>">
            <!-- disponibilite chargee en Ajax (scripts.js) -->
            <p class="form-text mb-0" id="dispo"></p>
        </div>

        <div class="mb-3">
            <label class="form-label" for="duree">Durée (1 à 8 heures)</label>
            <?php $dureeChoisie = $dureeChoisie ?? 1; ?>
            <input class="form-control" type="number" id="duree" name="duree" min="1" max="8" required value="<?= (int) $dureeChoisie ?>">
        </div>

        <?php $optionsChoisies = $optionsChoisies ?? []; ?>
        <fieldset class="mb-3">
            <legend class="h6">Options</legend>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="opt_ecran" name="options[]" value="ecran" <?= in_array('ecran', $optionsChoisies, true) ? 'checked' : '' ?>>
                <label class="form-check-label" for="opt_ecran">Écran (+5 €)</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="opt_cafe" name="options[]" value="cafe" <?= in_array('cafe', $optionsChoisies, true) ? 'checked' : '' ?>>
                <label class="form-check-label" for="opt_cafe">Café (+3 €/h)</label>
            </div>
        </fieldset>

        <p class="alert alert-danger d-none" id="erreur-js"></p>
        <button class="btn btn-primary" type="submit">Confirmer la réservation</button>
    </form>

    <!-- devis calcule en direct (scripts.js) -->
    <div class="col-md-5">
        <div class="card border-primary devis">
            <div class="card-header bg-primary text-white">Votre devis</div>
            <div class="card-body">
                <p class="mb-1 d-flex justify-content-between">Location <span><span id="devis-location">0.00</span> €</span></p>
                <p class="mb-1 d-flex justify-content-between">Options <span><span id="devis-options">0.00</span> €</span></p>
                <hr>
                <p class="h4 mb-0 d-flex justify-content-between">Total TTC <span><span id="devis-total">0.00</span> €</span></p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
