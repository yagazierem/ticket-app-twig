<?php

namespace TicketApp;

class Auth
{
    private $session;
    private $usersFile = __DIR__ . '/../data/users.json';

    public function __construct(Session $session)
    {
        $this->session = $session;
    }

    public function login($email, $password)
    {
        // Demo user - in real app, this would query a database
        $demoUser = [
            'id' => 1,
            'email' => 'demo@example.com',
            'name' => 'Demo User',
            'password' => 'password' // In real app, this would be hashed
        ];

        if ($email === $demoUser['email'] && $password === $demoUser['password']) {
            $this->session->set('user', [
                'id' => $demoUser['id'],
                'email' => $demoUser['email'],
                'name' => $demoUser['name'],
                'logged_in' => true
            ]);
            return true;
        }

        return false;
    }

    public function signup($name, $email, $password)
    {
        // For demo purposes, auto-login after signup
        $this->session->set('user', [
            'id' => time(),
            'email' => $email,
            'name' => $name,
            'logged_in' => true
        ]);
        return true;
    }

    public function logout()
    {
        $this->session->remove('user');
        $this->session->destroy();
    }

    public function isLoggedIn()
    {
        $user = $this->session->get('user');
        return !empty($user) && $user['logged_in'] === true;
    }

    public function getUser()
    {
        return $this->session->get('user');
    }

    public function requireAuth()
    {
        if (!$this->isLoggedIn()) {
            header('Location: /login.php');
            exit;
        }
    }

    public function requireGuest()
    {
        if ($this->isLoggedIn()) {
            header('Location: /dashboard.php');
            exit;
        }
    }
}