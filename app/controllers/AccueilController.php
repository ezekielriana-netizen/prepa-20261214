<?php
namespace app\controllers;

use app\models\Database;
use Flight;

class AccueilController
{
    public function index(): void
    {
        Flight::render('accueil', ['titre' => 'Coopérative de livraison à moto']);
    }

    public function testDb(): void
    {
        try {
            $version = Database::get()->query('SELECT version()')->fetchColumn();
            echo "Connexion OK : " . htmlspecialchars($version);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo "Erreur de connexion : " . htmlspecialchars($e->getMessage());
        }
    }
}
