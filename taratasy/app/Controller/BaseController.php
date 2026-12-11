<?php

declare(strict_types=1);

namespace App\Controller;

use flight\Engine;
use flight\database\SimplePdo;

abstract class BaseController
{
    protected Engine $app;
    protected ?SimplePdo $db;

    public function __construct(Engine $app, ?SimplePdo $db = null)
    {
        $this->app = $app;
        $this->db = $db;
    }
}