<?php

declare(strict_types=1);

namespace App\Controller;

use flight\Engine;
use flight\database\SimplePdo;

abstract class BaseController
{
    protected Engine $app;
    protected SimplePdo $db;

    public function __construct(Engine $app, ?SimplePdo $db = null)
    {
        if ($db === null) {
            throw new \LogicException('La base de données n’est pas configurée.');
        }

        $this->app = $app;
        $this->db = $db;
    }

    protected function now(): string
{
    return date('Y-m-d H:i:s');
}
}