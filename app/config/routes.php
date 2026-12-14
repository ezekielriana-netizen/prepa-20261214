<?php
use app\controllers\AccueilController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /test-db', [AccueilController::class, 'testDb']);
