<?php
require_once '../../vendor/autoload.php';

use TicketApp\Session;
use TicketApp\Auth;

$session = new Session();
$auth = new Auth($session);

$auth->logout();

header('Location: /');
exit;