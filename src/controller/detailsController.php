<?php
class DetailsController
{
    public function show(int $id): void
    {
        // Charger le modèle
        require_once __DIR__ . '/../models/PokemonModel.php';

        $model = new PokemonModel();

        // Récupérer le Pokémon par ID
        $pokemon = $model->getById($id);

        // Si pas trouvé → message d'erreur
        if (!$pokemon) {
            echo "<p class='text-center text-danger mt-5'>Pokémon introuvable.</p>";
            exit;
        }

        // Appeler la vue
        require_once __DIR__ . '/../views/details.php';
    }
}

// --- Récupération de l'ID dans l'URL ---
$id = $_GET['id'] ?? null;

// --- Chargement du fichier JSON ---
$jsonPath = __DIR__ . '/../data/pokemon_gen1.json';
$jsonData = file_get_contents($jsonPath);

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
var_dump($pokemons);
