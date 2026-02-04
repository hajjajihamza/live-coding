<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Container;
use App\Controller\UserController;
use App\Service\MessageService;

$container = new Container();

$userController = $container->get(UserController::class);
//dd($userController);

//$userController = new UserController(new MessageService());
$userController->index();
