<?php

namespace App\Controllers;

use PDO;

class ReservationController
{
    private $reservationModel;
    private $espaceModel;

public function __construct() {
    $this->reservationModel = new \App\Models\ReservationModel();
    $this->espaceModel = new \App\Models\EspaceModel();
}

    private function exigerConnexion() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ?c=User&a=connexion');
            exit;
        }
    }

    private function dateValide($date) {
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    public function formulaire() {
       $this->exigerConnexion();

        $espaces = $this->espaceModel->findAll();
        $espaceChoisi = (int) ($_GET['espace_id'] ?? 0);
        $dateMin = date('Y-m-d', strtotime('+1 day'));
        $dateChoisie = '';
        $dureeChoisie = 1;
        $optionsChoisies = [];

        require_once __DIR__ . '/../views/reservation/formulaire.php';
    }

    private function erreurFormulaire($message, $espaceId) {
        $erreur = $message;
        $espaces = $this->espaceModel->findAll();
        $espaceChoisi = (int) $espaceId;
        $dateMin = date('Y-m-d', strtotime('+1 day'));
        $dateChoisie = trim($_POST['date_reservation'] ?? '');
        $dureeChoisie = (int) ($_POST['duree'] ?? 1);
        $optionsChoisies = $_POST['options'] ?? [];

        require_once __DIR__ . '/../views/reservation/formulaire.php';
    }

    public function enregistrer() {
        $this->exigerConnexion();

        $espaceId = (int) ($_POST['espace_id'] ?? 0);
        $date = trim($_POST['date_reservation'] ?? '');
        $duree = (int) ($_POST['duree'] ?? 0);
        $options = array_unique(array_intersect($_POST['options'] ?? [], ['ecran', 'cafe']));

        $espace = $this->espaceModel->findById($espaceId);

        if (!$espace) {
            $this->erreurFormulaire('L\'espace sélectionné n\'existe pas.', $espaceId);
            return;
        }

        if ($duree < 1 || $duree > 8) {
            $this->erreurFormulaire('La durée doit être comprise entre 1 et 8 heures.', $espaceId);
            return;
        }

        if (!$this->dateValide($date)) {
            $this->erreurFormulaire('La date est invalide.', $espaceId);
            return;
        }

        if ($date <= date('Y-m-d')) {
            $this->erreurFormulaire('La date de réservation doit être postérieure à aujourd\'hui.', $espaceId);
            return;
        }

        if (!$this->reservationModel->isAvailable($espaceId, $date)) {
            $this->erreurFormulaire('Cet espace est déjà réservé à cette date.', $espaceId);
            return;
        }

        $prixTotal = $this->reservationModel->calculerPrix($espace['tarif_horaire'], $duree, $options);

        try {
$ajoutOk = $this->reservationModel->create($espaceId, $_SESSION['user_id'], $date, $duree, $options, $prixTotal) !== null;        } catch (\PDOException $e) {
            $ajoutOk = false;
        }

        if (!$ajoutOk) {
            $this->erreurFormulaire('Impossible d\'enregistrer la réservation : le créneau vient peut-être d\'être pris.', $espaceId);
            return;
        }

        $_SESSION['message'] = 'Réservation confirmée pour ' . $prixTotal . ' € TTC.';
        header('Location: ?c=Reservation&a=mesReservations');
        exit;
    }

    public function mesReservations() {
        $this->exigerConnexion();
        $reservations = $this->reservationModel->findByUser($_SESSION['user_id']);
        require_once __DIR__ . '/../views/reservation/mes_reservations.php';
    }

    public function verifierDisponibilite() {
        header('Content-Type: application/json');

        $espaceId = (int) ($_GET['espace_id'] ?? 0);
        $date = trim($_GET['date_reservation'] ?? '');

        if (!$this->espaceModel->findById($espaceId) || !$this->dateValide($date)) {
            echo json_encode(['erreur' => 'Paramètres invalides.']);
            exit;
        }

        echo json_encode(['disponible' => $this->reservationModel->isAvailable($espaceId, $date)]);
        exit;
    }

    public function annuler() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['succes' => false, 'erreur' => 'Vous devez être connecté.']);
            exit;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $id = (int) ($data['id'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id < 1) {
            echo json_encode(['succes' => false, 'erreur' => 'Requête invalide.']);
            exit;
        }

        if ($this->reservationModel->delete($id, $_SESSION['user_id'])) {
            echo json_encode(['succes' => true]);
        } else {
            echo json_encode(['succes' => false, 'erreur' => 'Réservation introuvable.']);
        }
        exit;
    }
}