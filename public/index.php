<?php
require_once '../vendor/autoload.php';

use TicketApp\Session;
use TicketApp\Auth;

$session = new Session();
$auth = new Auth($session);

// If user is logged in, redirect to dashboard
if ($auth->isLoggedIn()) {
    header('Location: /dashboard.php');
    exit;
}

// Render landing page
$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader);

echo $twig->render('landing.html.twig');