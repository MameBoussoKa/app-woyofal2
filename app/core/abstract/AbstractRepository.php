<?php

namespace App\Core\Abstract;

use PDO;

abstract class AbstractRepository
{
    protected ?PDO $pdo;
    protected string $table;

    public function __construct(?PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    abstract public function insert($entity): ?int;
}
