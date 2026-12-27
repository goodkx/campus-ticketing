<?php
declare(strict_types=1);

namespace App\Core;

class Model
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::instance();
    }
}
