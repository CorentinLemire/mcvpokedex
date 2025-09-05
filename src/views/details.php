<?php
// --- Récupération de l'ID dans l'URL ---
$id = $_GET['id'] ?? null;

// --- Chargement du fichier JSON ---
$jsonData = file_get_contents('../data/pokemon_gen1.json'); // adapte le chemin
$touslespokemons = json_decode($jsonData, true);

// --- Recherche du Pokémon correspondant ---
$pokemons = null;
if ($id !== null) {
    foreach ($touslespokemons as $p) {
        if ($p['id'] == $id) {
            $pokemons = $p;
            break;
        }
    }
}

// --- Si le Pokémon n'est pas trouvé ---
if (!$pokemons) {
    echo "<p class='text-center text-danger mt-5'>Pokémon introuvable.</p>";
    exit;
}
var_dump($touslespokemons);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails - <?= htmlspecialchars($pokemons['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <h1 class="text-center my-4">Détails du Pokémon</h1>

    <div class="container-details">
        <div class="card detail-card">
            <img src="<?= $pokemons['image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($pokemons['name']) ?>">
            <div class="card-body">
                <h2 class="card-title">
                    #<?= str_pad($pokemons['id'], 3, '0', STR_PAD_LEFT) ?> - <?= htmlspecialchars($pokemons['name']) ?>
                </h2>

                <p class="card-text">
                    <?php foreach ($pokemons['types'] as $type) { ?>
                        <span class="badge rounded-pill type-<?= $type ?>"><?= $type ?></span>
                    <?php } ?>
                </p>

                <p class="card-description">
                    <?= htmlspecialchars($pokemons['description']) ?>
                </p>

                <a href="index.php" class="btn btn-danger">Retour</a>
            </div>
        </div>
    </div>
    <?php
    var_dump($touslespokemons); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>