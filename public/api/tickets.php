<?php
require_once '../../vendor/autoload.php';

use TicketApp\Session;
use TicketApp\Auth;
use TicketApp\TicketManager;
use TicketApp\Validation;

$session = new Session();
$auth = new Auth($session);
$ticketManager = new TicketManager();

// Require authentication
if (!$auth->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'create':
            $validation = Validation::validateTicket($_POST);
            
            if (!$validation['isValid']) {
                echo json_encode(['success' => false, 'error' => implode(', ', $validation['errors'])]);
                exit;
            }
            
            $ticket = $ticketManager->createTicket($_POST);
            echo json_encode(['success' => true, 'message' => 'Ticket created successfully!']);
            break;
            
        case 'update':
            $id = $_POST['id'] ?? '';
            $validation = Validation::validateTicket($_POST);
            
            if (!$validation['isValid']) {
                echo json_encode(['success' => false, 'error' => implode(', ', $validation['errors'])]);
                exit;
            }
            
            if ($ticketManager->updateTicket($id, $_POST)) {
                echo json_encode(['success' => true, 'message' => 'Ticket updated successfully!']);
            } else {
                echo json_encode(['success' => false, 'error' => 'Ticket not found']);
            }
            break;
            
        case 'delete':
            $id = $_POST['id'] ?? '';
            
            if ($ticketManager->deleteTicket($id)) {
                echo json_encode(['success' => true, 'message' => 'Ticket deleted successfully!']);
            } else {
                echo json_encode(['success' => false, 'error' => 'Ticket not found']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'error' => 'Invalid action']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request method']);