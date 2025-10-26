<?php
require_once '../vendor/autoload.php';

use TicketApp\Session;
use TicketApp\Auth;
use TicketApp\TicketManager;

$session = new Session();
$auth = new Auth($session);
$ticketManager = new TicketManager();

// Require authentication
$auth->requireAuth();

$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader);

$context = [
    'user' => $auth->getUser(),
    'tickets' => $ticketManager->getAllTickets(),
    'flash' => $session->get('flash', [])
];

// Clear flash data
$session->remove('flash');

echo $twig->render('tickets.html.twig', $context);