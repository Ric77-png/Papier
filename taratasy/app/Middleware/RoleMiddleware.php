<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Session;

class RoleMiddleware
{
    private Session $session;

    public function __construct(Session $session)
    {
        $this->session = $session;
    }

    public function before(array $params): bool
    {
        $role = $this->session->get('user_role');

        $rolesAutorises = [
            'gestionnaire',
            'administrateur'
        ];

        if (!in_array($role, $rolesAutorises, true)) {
            return false;
        }

        return true;
    }
}
