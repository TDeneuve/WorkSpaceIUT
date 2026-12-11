<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSpace IUT</title>
    <!-- theme applique avant l'affichage pour eviter le flash blanc -->
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') === 'dark' ? 'dark' : 'light');</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="styles.css" rel="stylesheet">
    <script src="scripts.js" defer></script>
</head>
<body>
<!-- menu de navigation -->
<nav class="navbar navbar-expand bg-primary px-3" data-bs-theme="dark">
    <a class="navbar-brand fw-bold" href="?c=Espace&a=index">WorkSpace IUT</a>
    <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="?c=Espace&a=index">Catalogue</a></li>
        <?php if (isset($_SESSION['user_id'])) : ?>
        <li class="nav-item"><a class="nav-link" href="?c=Reservation&a=formulaire">Réserver</a></li>
        <li class="nav-item"><a class="nav-link" href="?c=Reservation&a=mesReservations">Mes réservations</a></li>
        <?php endif; ?>
    </ul>

    <ul class="navbar-nav align-items-center gap-2">
        <li class="nav-item">
            <button class="btn btn-light btn-sm" id="theme-toggle" type="button">🌙 Sombre</button>
        </li>
        <?php if (isset($_SESSION['user_id'])) : ?>
        <li class="nav-item navbar-text text-white"><?php echo htmlspecialchars($_SESSION['nom']); ?></li>
        <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="?c=User&a=deconnexion">Déconnexion</a></li>
        <?php else : ?>
        <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="?c=User&a=inscription">Inscription</a></li>
        <li class="nav-item"><a class="btn btn-light btn-sm" href="?c=User&a=connexion">Connexion</a></li>
        <?php endif; ?>
    </ul>
</nav>
<main class="container py-4">
    <?php if (!empty($_SESSION['message'])) : ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['message']); ?></div>
    <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
