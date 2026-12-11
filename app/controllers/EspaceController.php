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
        require __DIR__ . '/../views/espace/catalogue.php';
    }
}