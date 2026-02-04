<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\UserController;
use App\Service\MessageService;

$userController = new UserController(new MessageService());
$userController->index();
