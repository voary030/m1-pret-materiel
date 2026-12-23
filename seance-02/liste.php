<?php
require __DIR__ . '/inc/db.php';
$erreur = '';
$succes = '';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();


?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
    <style>
        #navbar,
        #navbar * {
            border: solid 1px;
        }
    </style>
</head>


<body>
    <nav class="navbar navbar-expand-lg bg-info">
        <div class="container">
            <!-- Marque -->
            <h1><a class="navbar-brand" href="#"> Prêt de matériel </a></h1>

            <!-- Bouton hamburger -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarMenu">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="index.php"> Accueil </a>

                    <a class="nav-link active" aria-current="page" href="liste.php">
                        Équipements
                    </a>

                    <a class="nav-link" href="formulaire.php"> Nouveau prêt </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5" >
        <h2 class="mb-4">Équipements</h2>
        <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>État</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
    <?php if(empty($equipements)): ?>
        <tr>
            <td colspan="4" class="text-center">Aucun équipement disponible.</td>
        </tr>
    <?php else: ?>
  <?php foreach ($equipements as $eq): ?>
    <tr>
      <td><?= e($eq['reference']) ?></td>
      <td><?= e($eq['designation']) ?></td>
      <td > <span class="badge text-bg-<?= $eq['etat'] === 'Disponible' ? 'success' : ($eq['etat'] === 'Prêté' ? 'danger' : 'warning') ?>"><?= e($eq['etat']) ?></span></td>
      <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
    </tr>
  <?php endforeach; ?>
    <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

    <div>
        <p>© 2026 ITUniversity</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>