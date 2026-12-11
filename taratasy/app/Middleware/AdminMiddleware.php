<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Session;

class AdminMiddleware
{
    private Session $session;

    public function __construct(Session $session)
    {
        $this->session = $session;
    }

    public function before(array $params): bool
    {
        if ($this->session->get('user_role') !== 'administrateur') {
            return false;
        }

        return true;
    }
}
