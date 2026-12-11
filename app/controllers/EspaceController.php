<?php

namespace App\Controllers;

use App\Models\EspaceModel;

class EspaceController
{
    private $espaceModel;

    public function __construct() {
        $this->espaceModel = new EspaceModel();
    }

    public function index() {
        $espaces = $this->espaceModel->findAll();

        $capaciteMax = !empty($espaces) ? max(array_column($espaces, 'capacite')) : 50;
        $tarifMax    = !empty($espaces) ? max(array_column($espaces, 'tarif_horaire')) : 60;

        require __DIR__ . '/../views/espace/catalogue.php';
    }
}