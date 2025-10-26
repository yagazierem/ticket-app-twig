<?php
require_once '../../vendor/autoload.php';

use TicketApp\Session;
use TicketApp\Auth;
use TicketApp\Validation;

$session = new Session();
$auth = new Auth($session);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $errors = [];
    
    // Validate input
    $emailError = Validation::validateEmail($email);
    $passwordError = Validation::validatePassword($password);
    
    if ($emailError) $errors['email'] = $emailError;
    if ($passwordError) $errors['password'] = $passwordError;
    
    if (empty($errors)) {
        if ($auth->login($email, $password)) {
            $session->set('flash', [
                'message' => 'Login successful!',
                'type' => 'success'
            ]);
            header('Location: /dashboard.php');
            exit;
        } else {
            $errors['general'] = 'Invalid email or password';
        }
    }
    
    // Store errors and old input for redisplay
    $session->set('errors', $errors);
    $session->set('old', ['email' => $email]);
    header('Location: /login.php');
    exit;
}

header('Location: /login.php');
exit;