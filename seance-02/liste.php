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
                <tr>
                    <td>VP-001</td>
                    <td>Vidéoprojecteur</td>
                    <td ><span class="badge text-bg-success">Disponible</span></td>
                    <td ><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
                </tr>
                <tr>
                    <td>VP-002</td>
                    <td>Stabilisateur</td>
                    <td ><span class="badge text-bg-danger">Prêté</span></td>
                    <td ><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
                </tr>
                <tr>
                    <td>VP-003</td>
                    <td>Ecran</td>
                    <td ><span class="badge text-bg-warning">En panne</span></td>
                    <td ><a class="btn btn-outline-primary btn-sm" href="detail.php">Voir</a></td>
                </tr>
                <!-- à ajouter : 3 autres équipements -->
            </tbody>
        </table>
        </div>
    </div>


<!-- 
<div class="container my-4">
    <div class="row bg-black text-white">
        <div class=" col-3 col-md-4 col-lg-8">Colonne 1</div>
        <div class=" col-3 col-md-4 col-lg-2">Colonne 2</div>
        <div class=" col-3 col-md-4 col-lg-2">Colonne 3</div>
    </div>
</div>

<div class="d-flex flex-column w-10 justify-content-between">
    <div>Col 1</div>
    <div>Col 2</div>
    <div>Col 3</div>
</div>

<div class="d-flex align-items-center gap-5">
    <span>Vidéoprojecteur</span>
    <span class="badge text-bg-success">Disponible</span>
</div> -->

    <div>
        <p>© 2026 ITUniversity</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>