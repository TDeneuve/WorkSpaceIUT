<?php require __DIR__ . '/../layout/header.php'; ?>

<h1 class="mb-4">Mes réservations</h1>

<p class="alert alert-info d-none" id="info-annulation"></p>

<p class="<?= empty($reservations) ? '' : 'd-none' ?>" id="aucune-reservation">Vous n'avez aucune réservation. <a href="?c=Reservation&a=formulaire">Réserver un espace</a></p>

<?php if (!empty($reservations)) : ?>
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead class="table-primary">
        <tr>
            <th>Espace</th>
            <th>Date</th>
            <th>Durée</th>
            <th>Options</th>
            <th class="text-end">Prix total</th>
            <th></th>
        </tr>
    </thead>
    <tbody id="corps-reservations">
        <?php foreach ($reservations as $reservation) : ?>
        <tr>
            <td><?= htmlspecialchars($reservation['espace_nom']) ?></td>
            <td><?= htmlspecialchars(date('d/m/Y', strtotime($reservation['date_reservation']))) ?></td>
            <td><?= (int) $reservation['duree'] ?> h</td>
            <td><?= htmlspecialchars($reservation['options'] !== '' && $reservation['options'] !== null ? str_replace(['ecran', 'cafe', ','], ['Écran', 'Café', ', '], $reservation['options']) : '—') ?></td>
            <td class="text-end"><?= htmlspecialchars(number_format($reservation['prix_total'], 2, ',', ' ')) ?> €</td>
            <td class="text-end"><button class="btn btn-outline-danger btn-sm bouton-annuler" type="button" data-id="<?= (int) $reservation['id'] ?>">Annuler</button></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>
