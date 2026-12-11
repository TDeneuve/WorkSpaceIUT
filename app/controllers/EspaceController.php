<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\EspaceModel;

class EspaceController
{
    public function index(): void
    {
        $espaceModel = new EspaceModel();
        $espaces = $espaceModel->findAll(); // À adapter selon le nom de ta méthode dans EspaceModel

        require __DIR__ . '/../views/espaces/index.php';
    }
}