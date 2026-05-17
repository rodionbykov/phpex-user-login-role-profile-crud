<?php
namespace PHPEX\Controllers;

use PHPEX\Model\View\View;
use PHPEX\Model\UserService;

class User
{
    private UserService $service;

    public function __construct()
    {
        $this->service = new UserService();
    }

    public function index()
    {
        $users = $this->service->getAllUsers();

        $view = new View('user/index');
        $view->render(['users' => $users]);
    }

    public function show($id)
    {
        $id = (int)$id;
        $user = $this->service->getUserById($id);
        $canEdit = $this->isAdmin();

        $view = new View('user/show');
        $view->render(['user' => $user, 'canEdit' => $canEdit]);
    }

    public function edit($id)
    {
        if (!$this->isAdmin()) {
            header('Location: /');
            exit;
        }

        $id = (int)$id;
        $user = $this->service->getUserById($id);

        if (!$user) {
            header('Location: /users');
            exit;
        }

        $errors = [];
        $successMessage = '';
        $old = [
            'name' => $user['name'] ?? '',
        ];

        $currentUserId = (int)($_SESSION['user']['id'] ?? 0);
        $isEditingSelf = ($currentUserId === $id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            $old['name'] = $name;

            if ($password !== '' && $password !== $confirm) {
                $errors[] = 'Password and confirmation do not match.';
            }

            if (empty($errors)) {
                $result = $this->service->updateUser((int)$user['id'], $name, $password);

                if ($result['success']) {
                    $user = $result['user'];
                    $old['name'] = $result['user']['name'];
                    $successMessage = 'User profile updated successfully.';
                } else {
                    $errors[] = $result['message'];
                }
            }

            // Handle role update only when editing another user
            if (empty($errors) && !$isEditingSelf) {
                $grantAdmin = isset($_POST['role_admin']) && $_POST['role_admin'] === '1';
                $roleResult = $this->service->updateUserRoles((int)$user['id'], $grantAdmin);
                if ($roleResult['success']) {
                    $user = $roleResult['user'];
                }
            }
        }

        $view = new View('user/edit');
        $view->render([
            'user' => $user,
            'errors' => $errors,
            'successMessage' => $successMessage,
            'old' => $old,
            'isEditingSelf' => $isEditingSelf,
        ]);
    }

    public function create()
    {
        if (!$this->isAdmin()) {
            header('Location: /');
            exit;
        }

        $errors = [];
        $successMessage = '';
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
                $result = $this->service->createUserByAdmin($name, $email, $password);

                if ($result['success']) {
                    header('Location: /user/' . $result['user']['id']);
                    exit;
                }

                $errors[] = $result['message'];
            }
        }

        $view = new View('user/create');
        $view->render(['errors' => $errors, 'old' => $old]);
    }

    private function isAdmin(): bool
    {
        if (empty($_SESSION['user'])) {
            return false;
        }

        $roles = $_SESSION['user']['roles'] ?? [];
        return in_array('admin', $roles, true);
    }
}