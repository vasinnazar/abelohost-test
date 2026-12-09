<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use DomainException;
use PDO;

final class MigrationHistory
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function initialize(): void
    {
        $this->pdo->exec(<<<'SQL'
            CREATE TABLE IF NOT EXISTS schema_migrations (
                name VARCHAR(190) PRIMARY KEY,
                applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                sequence_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT UNIQUE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            SQL);

        $sequence = $this->pdo->query("SHOW COLUMNS FROM schema_migrations WHERE Field = 'sequence_id'")->fetchColumn();
        if ($sequence === false) {
            $this->pdo->exec('ALTER TABLE schema_migrations ADD sequence_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT UNIQUE');
        }
    }

    public function upgradeLegacyNames(array $migrationNames): void
    {
        $applied = array_fill_keys($this->appliedNames(), true);
        $currentNames = array_fill_keys($migrationNames, true);
        $renames = [];

        foreach ($migrationNames as $name) {
            $legacyName = $name . '.sql';
            if (!isset($applied[$legacyName])) {
                continue;
            }

            if (isset($applied[$name]) || isset($currentNames[$legacyName])) {
                throw new DomainException("Conflicting migration history for $name and $legacyName.");
            }

            $renames[$legacyName] = $name;
        }

        if ($renames === []) {
            return;
        }

        $rename = $this->pdo->prepare('UPDATE schema_migrations SET name = ? WHERE name = ?');
        foreach ($renames as $legacyName => $name) {
            $rename->execute([$name, $legacyName]);
        }
    }

    public function appliedNames(): array
    {
        return $this->pdo->query('SELECT name FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN);
    }

    public function lastApplied(): ?string
    {
        $name = $this->pdo->query('SELECT name FROM schema_migrations ORDER BY sequence_id DESC LIMIT 1')->fetchColumn();

        return $name === false ? null : $name;
    }

    public function record(string $name): void
    {
        $this->pdo->prepare('INSERT INTO schema_migrations (name) VALUES (?)')->execute([$name]);
    }

    public function remove(string $name): void
    {
        $this->pdo->prepare('DELETE FROM schema_migrations WHERE name = ?')->execute([$name]);
    }
}
