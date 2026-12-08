<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;
use PDOStatement;

final class PdoQuery
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function execute(string $sql, int|string ...$parameters): PDOStatement
    {
        $statement = $this->pdo->prepare($sql);
        foreach ($parameters as $index => $value) {
            $statement->bindValue($index + 1, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->execute();

        return $statement;
    }
}
