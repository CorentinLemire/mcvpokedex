<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokedex Simple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">

</head>

<body>
    <h1 class="text-center my-3">POKEKE</h1>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <form class="d-flex " role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
        </div>
        </div>
    </nav>

    <div class="container-cards">
        <?php foreach ($touslespokemons as $pokemons) { ?>
            <div class="card">
                <img src="<?= $pokemons['image'] ?>" class="card-img-top" alt="<?= $pokemons['name'] ?>">
                <div class="card-body">
                    <h5 class="card-title">#<?= str_pad($pokemons['id'], 3, '0', STR_PAD_LEFT) ?> - <?= $pokemons['name'] ?></h5>

                    <p class="card-text">
                        <?php

                        foreach ($pokemons['types'] as $type) {
                            echo "<span class='badge type-$type'>$type</span> ";
                        }
                        ?>
                    </p>
                    <a href="index.php?url=details/<?= $pokemons['id'] ?>" class="btn btn-primary">Voir les détails</a>
                </div>
            </div>
        <?php } ?>
    </div>





</body>

</html>


































<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>