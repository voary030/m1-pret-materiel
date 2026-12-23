<?php 
include __DIR__ . '/inc/db.php';
$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();


$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement_id = (int) ($_POST['equipement'] ?? 0);
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour_prevue = $_POST['date_retour_prevue'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

    if (empty($emprunteur) || empty($email) || empty($equipement_id) || empty($date_sortie) || empty($date_retour_prevue)) {
        $erreur = 'Tous les champs sont obligatoires.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
        if ($stmt->execute([$emprunteur, $email, $equipement_id, $date_sortie, $date_retour_prevue, $remarques])) {
            $succes = 'Le prêt a été enregistré avec succès.';
        } else {
            $erreur = 'Une erreur est survenue lors de l\'enregistrement du prêt.';
        }
    }
}

?>

<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Équipements | Prêt de matériel</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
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
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarMenu"
          aria-controls="navbarMenu"
          aria-expanded="false"
          aria-label="Ouvrir le menu"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarMenu">
          <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php"> Accueil </a>

            <a class="nav-link" aria-current="page" href="liste.php">
              Équipements
            </a>

            <a class="nav-link active" href="formulaire.php"> Nouveau prêt </a>
          </div>
        </div>
      </div>
    </nav>

    <div class="container-fluid">
      <h2>Nouveau prêt</h2>
      <?php if ($erreur !== ''): ?>
  <div class="alert alert-danger"><?= e($erreur) ?></div>
<?php endif; ?>

<?php if ($succes !== ''): ?>
  <div class="alert alert-success"><?= e($succes) ?></div>
<?php endif; ?>
      <form action="" method="post">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control mb-3" type="text" id="emprunteur" name="emprunteur" required />

        <label class="form-label" for="email">E-mail</label>
        <input class="form-control mb-3" type="email" id="email" name="email" required />

        <label class="form-label" for="equipement">Équipement</label>
        <select class="form-select  mb-3" id="equipement" name="equipement">
          <?php foreach ($equipements as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>"><?= e($eq['reference']) ?> - <?= e($eq['designation']) ?></option>
          <?php endforeach; ?>
        </select>

        <div class="row  mb-3" >
        <div class="col-md-6  mb-3" >
        <label class="form-label" for="date_sortie">Date de sortie</label>
        <input class="form-control" type="date" id="date_sortie" name="date_sortie" required />
        </div>

        <div class="col-md-6 ">
        <label class="form-label" for="date_retour_prevue">Retour prévu</label>
        <input class="form-control" type="date" id="date_retour_prevue" name="date_retour_prevue" required />
        </div>

        </div>

        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control  mb-3" id="remarques" name="remarques" rows="3"></textarea>

        <button class="btn btn-success bg-primary" type="submit">Enregistrer le prêt</button>
      </form>
    </div>

    <footer class="mt-5">
    <div>
        <p>© 2026 ITUniversity</p>
    </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

