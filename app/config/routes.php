<?php

use app\controllers\DashboardController;
use app\controllers\MessagesController;
use app\controllers\AuthController;
use app\middlewares\AuthMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// Middleware d'authentification global
