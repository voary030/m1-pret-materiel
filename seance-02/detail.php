<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Détail de l'équipement | Prêt de matériel</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link href="css/style.css" rel="stylesheet" />
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-info" aria-label="Navigation principale">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>

        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarMenu"
          aria-controls="navbarMenu"
          aria-expanded="false"
          aria-label="Afficher ou masquer la navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
          <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Accueil</a>
            <a class="nav-link active" aria-current="location" href="liste.php">
              Équipements
            </a>
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>

    <main class="container my-4">
      <a class="btn btn-link px-0 mb-3" href="liste.php">
        &larr; Retour à la liste
      </a>

      <section class="card" aria-labelledby="equipment-title">
        <div class="card-body">
          <div
            class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-2 mb-3"
          >
            <div>
              <p class="text-body-secondary mb-1">VP-001</p>
              <h1 class="h3 mb-0" id="equipment-title">Vidéoprojecteur</h1>
            </div>
            <span class="badge text-bg-success">Disponible</span>
          </div>

          <dl class="row">
            <dt class="col-sm-4">Emplacement</dt>
            <dd class="col-sm-8">Salle B12</dd>

            <dt class="col-sm-4">Année d'achat</dt>
            <dd class="col-sm-8">2023</dd>
          </dl>

          <a class="btn btn-primary" href="formulaire.php">Emprunter</a>
        </div>
      </section>

      <section class="mt-4" aria-labelledby="loan-history-title">
        <h2 class="h4 mb-3" id="loan-history-title">Historique des prêts</h2>
        <ul class="list-group">
          <li
            class="list-group-item d-flex flex-column flex-sm-row justify-content-between gap-1"
          >
            <span>Rakoto</span>
            <span>
              <time datetime="2023-11-12">12/11</time>
              &rarr;
              <time datetime="2023-11-14">14/11</time>
            </span>
          </li>
          <li
            class="list-group-item d-flex flex-column flex-sm-row justify-content-between gap-1"
          >
            <span>Rasoa</span>
            <span>
              <time datetime="2023-11-03">03/11</time>
              &rarr;
              <time datetime="2023-11-05">05/11</time>
            </span>
          </li>
        </ul>
      </section>
    </main>

    <footer class="border-top py-3">
      <div class="container">
        <p class="mb-0">© 2026 ITUniversity</p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>