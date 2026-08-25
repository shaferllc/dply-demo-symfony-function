<?php

/**
 * Classic front controller — no symfony/runtime, so there is one less moving
 * part between `composer install` and a response.
 *
 * dply does not use this file when deploying to DigitalOcean Functions: it
 * injects its own OpenWhisk adapter as index.php at the repo ROOT, which boots
 * the same Kernel. This is what a local webserver uses.
 */

use App\Kernel;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\HttpFoundation\Request;

require dirname(__DIR__).'/vendor/autoload.php';

(new Dotenv())->bootEnv(dirname(__DIR__).'/.env');

$kernel = new Kernel($_SERVER['APP_ENV'] ?? 'prod', (bool) ($_SERVER['APP_DEBUG'] ?? false));
$request = Request::createFromGlobals();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
