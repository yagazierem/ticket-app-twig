<?php
require_once '../vendor/autoload.php';

use TicketApp\Session;
use TicketApp\Auth;

$session = new Session();
$auth = new Auth($session);

// Redirect if already logged in
$auth->requireGuest();

$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader);

$context = [
    'errors' => $session->get('errors', []),
    'old' => $session->get('old', []),
    'flash' => $session->get('flash', [])
];

// Clear flash data after displaying
$session->remove('errors');
$session->remove('old');
$session->remove('flash');

echo $twig->render('login.html.twig', $context);