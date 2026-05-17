<?php

namespace PHPEX\Model;

class UserService
{
    private string $dataFile;
    private array $users;

    public function __construct()
    {
        $dataDir = __DIR__ . '/../../storage';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }

        $this->dataFile = $dataDir . '/users.json';

        if (!file_exists($this->dataFile)) {
            file_put_contents($this->dataFile, json_encode([]));
        }

        $this->users = json_decode(file_get_contents($this->dataFile), true) ?? [];
    }

    public function getAllUsers(): array
    {
        return $this->users;
    }

    public function getUserById(int $id): ?array
    {
        foreach ($this->users as $user) {
            if ((int)$user['id'] === $id) {
                return $user;
            }
        }

        return null;
    }

    public function getUserByEmail(string $email): ?array
    {
        foreach ($this->users as $user) {
            if (strtolower($user['email']) === strtolower($email)) {
                return $user;
            }
        }

        return null;
    }

    public function createUser(string $name, string $email, string $password): array
    {
        $email = trim($email);
        $name = trim($name);

        $newId = 1;
        if (!empty($this->users)) {
            $last = end($this->users);
            $newId = ((int)$last['id']) + 1;
        }

        $user = [
            'id' => $newId,
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'roles' => ['user'],
            'created_at' => date('c'),
        ];

        $this->users[] = $user;
        file_put_contents($this->dataFile, json_encode($this->users, JSON_PRETTY_PRINT));

        return $user;
    }

    private function getUserIndexById(int $id): ?int
    {
        foreach ($this->users as $index => $user) {
            if ((int)$user['id'] === $id) {
                return $index;
            }
        }

        return null;
    }

    public function updateUser(int $userId, string $name, string $password = ''): array
    {
        $index = $this->getUserIndexById($userId);
        if ($index === null) {
            return ['success' => false, 'message' => 'User account was not found.'];
        }

        $name = trim($name);

        if (strlen($name) < 2) {
            return ['success' => false, 'message' => 'Name must be at least 2 characters long.'];
        }

        $password = trim($password);
        if ($password !== '' && strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters long.'];
        }

        $this->users[$index]['name'] = $name;
        if ($password !== '') {
            $this->users[$index]['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->users[$index]['updated_at'] = date('c');
        file_put_contents($this->dataFile, json_encode($this->users, JSON_PRETTY_PRINT));

        return ['success' => true, 'user' => $this->users[$index]];
    }

    public function createUserByAdmin(string $name, string $email, string $password): array
    {
        $email = trim($email);
        $name = trim($name);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Please provide a valid email address.'];
        }

        if (strlen($name) < 2) {
            return ['success' => false, 'message' => 'Name must be at least 2 characters long.'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters long.'];
        }

        if ($this->getUserByEmail($email)) {
            return ['success' => false, 'message' => 'This email is already registered.'];
        }

        $newId = 1;
        if (!empty($this->users)) {
            $ids = array_column($this->users, 'id');
            $newId = max($ids) + 1;
        }

        $user = [
            'id' => $newId,
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'roles' => ['user'],
            'created_at' => date('c'),
        ];

        $this->users[] = $user;
        file_put_contents($this->dataFile, json_encode($this->users, JSON_PRETTY_PRINT));

        return ['success' => true, 'user' => $user];
    }

    public function updateUserRoles(int $userId, bool $isAdmin): array
    {
        $index = $this->getUserIndexById($userId);
        if ($index === null) {
            return ['success' => false, 'message' => 'User account was not found.'];
        }

        $roles = ['user'];
        if ($isAdmin) {
            $roles[] = 'admin';
        }

        $this->users[$index]['roles'] = $roles;
        $this->users[$index]['updated_at'] = date('c');
        file_put_contents($this->dataFile, json_encode($this->users, JSON_PRETTY_PRINT));

        return ['success' => true, 'user' => $this->users[$index]];
    }
}
