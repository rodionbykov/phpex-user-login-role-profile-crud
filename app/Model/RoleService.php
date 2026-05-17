<?php

namespace PHPEX\Model;

class RoleService
{
    public const ROLE_USER  = 'user';
    public const ROLE_ADMIN = 'admin';

    public const VALID_ROLES = [self::ROLE_USER, self::ROLE_ADMIN];

    private string $dataFile;
    private array $users;

    public function __construct()
    {
        $dataDir = __DIR__ . '/../../storage';
        $this->dataFile = $dataDir . '/users.json';
        $this->users = json_decode(file_get_contents($this->dataFile), true) ?? [];
    }

    private function save(): void
    {
        file_put_contents($this->dataFile, json_encode($this->users, JSON_PRETTY_PRINT));
    }

    /**
     * Returns the roles assigned to a user array.
     */
    public function getRoles(array $user): array
    {
        return $user['roles'] ?? [self::ROLE_USER];
    }

    /**
     * Checks whether a user array has the given role.
     */
    public function hasRole(array $user, string $role): bool
    {
        return in_array($role, $this->getRoles($user), true);
    }

    /**
     * Assigns a role to a user (persisted to storage).
     * Returns false if the role is invalid or the user is not found.
     */
    public function assignRole(int $userId, string $role): bool
    {
        if (!in_array($role, self::VALID_ROLES, true)) {
            return false;
        }

        foreach ($this->users as &$user) {
            if ((int)$user['id'] === $userId) {
                $roles = $user['roles'] ?? [self::ROLE_USER];
                if (!in_array($role, $roles, true)) {
                    $roles[] = $role;
                    $user['roles'] = $roles;
                    $this->save();
                }
                return true;
            }
        }

        return false;
    }

    /**
     * Removes a role from a user (persisted to storage).
     * The "user" role cannot be removed.
     * Returns false if the role is invalid or the user is not found.
     */
    public function removeRole(int $userId, string $role): bool
    {
        if ($role === self::ROLE_USER || !in_array($role, self::VALID_ROLES, true)) {
            return false;
        }

        foreach ($this->users as &$user) {
            if ((int)$user['id'] === $userId) {
                $user['roles'] = array_values(
                    array_filter($user['roles'] ?? [self::ROLE_USER], fn($r) => $r !== $role)
                );
                $this->save();
                return true;
            }
        }

        return false;
    }
}
