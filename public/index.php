<?php

require __DIR__ . '/../vendor/autoload.php';

use JiJiHoHoCoCo\PHPENV\ENV;
use App\Kernel;

$envFilePath = __DIR__ . '/../.env';

if (!file_exists($envFilePath)) {
    throw new Exception("Please create .env file under your project folder", 1);
}

ENV::set($envFilePath);

$sessionName = gete('SESSION_NAME') ?: 'PHPSESSID';

session_name($sessionName);
session_start();
generateCSRFToken();
$kernel = new Kernel();
$kernel->run();
