<?php require __DIR__ . '/../layout/header.php'; ?>

<h1 class="mb-4">Connexion</h1>

<?php if (isset($_GET['inscrit'])) : ?>
<div class="alert alert-success">Compte créé, vous pouvez vous connecter.</div>
<?php endif; ?>

<?php if (!empty($erreur)): ?>
<div class="alert alert-danger"><?php echo htmlspecialchars($erreur); ?></div>
<?php endif; ?>

<form method="post" action="index.php?c=User&a=verifieConnexion" class="col-md-6">
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control" type="email" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label" for="password">Mot de passe</label>
        <input class="form-control" type="password" id="password" name="password" required>
    </div>
    <button class="btn btn-primary" type="submit">Se connecter</button>
    <a class="btn btn-link" href="?c=User&a=inscription">Créer un compte</a>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>
