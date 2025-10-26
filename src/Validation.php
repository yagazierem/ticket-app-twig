<?php

namespace TicketApp;

class Validation
{
    public static function validateEmail($email)
    {
        if (empty($email)) {
            return 'Email is required';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Please enter a valid email address';
        }

        return null;
    }

    public static function validatePassword($password)
    {
        if (empty($password)) {
            return 'Password is required';
        }

        if (strlen($password) < 6) {
            return 'Password must be at least 6 characters';
        }

        return null;
    }

    public static function validateName($name)
    {
        if (empty(trim($name))) {
            return 'Name is required';
        }

        return null;
    }

    public static function validateTicket($data)
    {
        $errors = [];

        if (empty(trim($data['title'] ?? ''))) {
            $errors['title'] = 'Title is required';
        } elseif (strlen(trim($data['title'])) < 3) {
            $errors['title'] = 'Title must be at least 3 characters';
        }

        if (empty($data['status'])) {
            $errors['status'] = 'Status is required';
        } elseif (!in_array($data['status'], ['open', 'in_progress', 'closed'])) {
            $errors['status'] = 'Status must be open, in_progress, or closed';
        }

        if (!empty($data['description']) && strlen($data['description']) > 500) {
            $errors['description'] = 'Description must be less than 500 characters';
        }

        return [
            'isValid' => empty($errors),
            'errors' => $errors
        ];
    }
}