<?php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

require __DIR__ . '/../app/config/routes.php';

Flight::start();
