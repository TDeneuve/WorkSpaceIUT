<?php require __DIR__ . '/../layout/header.php'; ?>

<h1 class="mb-4">Inscription</h1>

<?php if (!empty($erreur)) : ?>
<div class="alert alert-danger"><?php echo htmlspecialchars($erreur); ?></div>
<?php endif; ?>

<form method="post" action="index.php?c=User&a=enregistrer" class="col-md-6">
    <div class="mb-3">
        <label class="form-label" for="nom">Nom</label>
        <input class="form-control" type="text" id="nom" name="nom" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control" type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="password">Mot de passe (6 caractères minimum)</label>
        <input class="form-control" type="password" id="password" name="password" minlength="6" required>
    </div>
    <button class="btn btn-primary" type="submit">Créer mon compte</button>
    <a class="btn btn-link" href="?c=User&a=connexion">J'ai déjà un compte</a>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>
