<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query(
    "SELECT id, reference, designation FROM equipements
     WHERE etat = 'Disponible'
     ORDER BY reference"
)->fetchAll();
$equipementsParId = [];
foreach ($equipements as $equipement) {
    $equipementsParId[(int) $equipement['id']] = $equipement;
}

$valeurs = [
    'emprunteur' => '',
    'email' => '',
    'equipement' => '',
    'date_sortie' => '',
    'date_retour_prevue' => '',
    'remarques' => '',
];
$equipementSelectionne = null;
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $champ = static function (string $nom): string {
        $valeur = $_POST[$nom] ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    };

    foreach (array_keys($valeurs) as $nom) {
        $valeurs[$nom] = $champ($nom);
    }

    $equipementId = filter_var($valeurs['equipement'], FILTER_VALIDATE_INT);
    if ($equipementId !== false && $equipementId > 0 && isset($equipementsParId[$equipementId])) {
        $equipementSelectionne = $equipementId;
    }

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = 'Le nom de l’emprunteur est obligatoire.';
    }
    if (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = 'L’adresse e-mail est invalide.';
    }

    $datesValides = [];
    foreach (['date_sortie' => 'La date de sortie', 'date_retour_prevue' => 'La date de retour prévue'] as $nom => $libelle) {
        $date = $valeurs[$nom];
        $dateFormatee = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $erreursDate = DateTimeImmutable::getLastErrors();
        $dateValide = $date !== ''
            && $dateFormatee !== false
            && $dateFormatee->format('Y-m-d') === $date
            && ($erreursDate === false || ($erreursDate['warning_count'] === 0 && $erreursDate['error_count'] === 0));

        if (!$dateValide) {
            $erreurs[] = $libelle . ' est obligatoire et doit être valide.';
        } else {
            $datesValides[$nom] = $dateFormatee;
        }
    }

    if (isset($datesValides['date_sortie'], $datesValides['date_retour_prevue'])
        && $datesValides['date_retour_prevue'] < $datesValides['date_sortie']) {
        $erreurs[] = 'La date de retour prévue ne peut pas être antérieure à la date de sortie.';
    }
    if ($equipementSelectionne === null) {
        $erreurs[] = 'Veuillez sélectionner un équipement disponible.';
    }

    if ($erreurs === []) {
        $pdo->beginTransaction();
        try {
            $miseAJour = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté'
                 WHERE id = :id AND etat = 'Disponible'"
            );
            $miseAJour->execute(['id' => $equipementSelectionne]);

            if ($miseAJour->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = 'Cet équipement n’est plus disponible. Veuillez en choisir un autre.';
            } else {
                $insertion = $pdo->prepare(
                    'INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques)
                     VALUES (:emprunteur, :email, :equipement_id, :date_sortie, :date_retour_prevue, :remarques)'
                );
                $insertion->execute([
                    'emprunteur' => $valeurs['emprunteur'],
                    'email' => $valeurs['email'],
                    'equipement_id' => $equipementSelectionne,
                    'date_sortie' => $valeurs['date_sortie'],
                    'date_retour_prevue' => $valeurs['date_retour_prevue'],
                    'remarques' => $valeurs['remarques'],
                ]);
                $pdo->commit();
                header('Location: liste.php');
                exit;
            }
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
} elseif (isset($_GET['equipement']) && is_string($_GET['equipement'])) {
    $equipementId = filter_var($_GET['equipement'], FILTER_VALIDATE_INT);
    if ($equipementId !== false && $equipementId > 0 && isset($equipementsParId[$equipementId])) {
        $equipementSelectionne = $equipementId;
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
      <?php if ($erreurs !== []): ?>
        <div class="alert alert-danger" role="alert">
          <p>Le formulaire contient les erreurs suivantes :</p>
          <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
              <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <form action="formulaire.php" method="post">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control mb-3" type="text" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required />

        <label class="form-label" for="email">E-mail</label>
        <input class="form-control mb-3" type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" required />

        <label class="form-label" for="equipement">Équipement</label>
        <select class="form-select mb-3" id="equipement" name="equipement" required>
          <option value="">Choisir un équipement disponible</option>
          <?php foreach ($equipements as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= $equipementSelectionne === (int) $eq['id'] ? 'selected' : '' ?>><?= e($eq['reference']) ?> - <?= e($eq['designation']) ?></option>
          <?php endforeach; ?>
        </select>

        <div class="row mb-3">
        <div class="col-md-6 mb-3">
        <label class="form-label" for="date_sortie">Date de sortie</label>
        <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required />
        </div>

        <div class="col-md-6">
        <label class="form-label" for="date_retour_prevue">Retour prévu</label>
        <input class="form-control" type="date" id="date_retour_prevue" name="date_retour_prevue" value="<?= e($valeurs['date_retour_prevue']) ?>" required />
        </div>

        </div>

        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control mb-3" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>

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

