<?php

namespace PHPEX\Controllers;

use PHPEX\Model\View\View;
use PHPEX\Model\AccountService;

class Account
{
    private AccountService $service;

    public function __construct()
    {
        $this->service = new AccountService();
    }

    public function signup(): void
    {
        $errors = [];
        $old = ['name' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            $old['name'] = $name;
            $old['email'] = $email;

            if ($password !== $confirm) {
                $errors[] = 'Password and confirmation do not match.';
            }

            if (empty($errors)) {
                $result = $this->service->register($name, $email, $password);

                if ($result['success']) {
                    $_SESSION['user'] = $result['user'];
                    header('Location: /account');
                    exit;
                }

                $errors[] = $result['message'];
            }
        }

        $view = new View('account/signup');
        $view->render(['errors' => $errors, 'old' => $old]);
    }

    public function signin(): void
    {
        $errors = [];
        $old = ['email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $old['email'] = $email;

            $result = $this->service->authenticate($email, $password);
            if ($result['success']) {
                $_SESSION['user'] = $result['user'];
                header('Location: /account');
                exit;
            }

            $errors[] = $result['message'];
        }

        $view = new View('account/signin');
        $view->render(['errors' => $errors, 'old' => $old]);
    }

    public function signout(): void
    {
        unset($_SESSION['user']);
        session_destroy();

        header('Location: /');
        exit;
    }

    public function index(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /signin');
            exit;
        }

        $view = new View('account/dashboard');
        $view->render(['user' => $_SESSION['user']]);
    }

    public function edit(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: /signin');
            exit;
        }

        $errors = [];
        $successMessage = '';
        $currentUser = $_SESSION['user'];

        $old = [
            'name' => $currentUser['name'] ?? '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            $old['name'] = $name;

            if ($password !== '' && $password !== $confirm) {
                $errors[] = 'Password and confirmation do not match.';
            }

            if (empty($errors)) {
                $result = $this->service->updateProfile((int)$currentUser['id'], $name, $password);

                if ($result['success']) {
                    $_SESSION['user'] = $result['user'];
                    $old['name'] = $result['user']['name'];
                    $successMessage = 'Profile updated successfully.';
                } else {
                    $errors[] = $result['message'];
                }
            }
        }

        $view = new View('account/edit');
        $view->render([
            'errors' => $errors,
            'successMessage' => $successMessage,
            'old' => $old,
        ]);
    }
}