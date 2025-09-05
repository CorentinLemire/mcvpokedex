<?php
class homeController
{
    public function index()
    {
        require_once __DIR__ . '/../Models/modelpokmeon.php';

        $pokemonModel = new PokemonModel();
        $touslespokemons = $pokemonModel->getAll();
        require_once __DIR__ . '/../views/home.php';
    }
}
