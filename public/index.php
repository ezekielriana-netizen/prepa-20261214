<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../models/Tournee.php';
require __DIR__ . '/../controllers/TourneeController.php';

Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::route('GET /', function () {
    afficher('');
});
Flight::route('POST /tournee', function () {
    enregistrer();
});

Flight::start();