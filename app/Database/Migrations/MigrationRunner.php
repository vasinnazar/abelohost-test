<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use DomainException;
use PDO;
use RuntimeException;

final class MigrationRunner
{
    private const LOCK_NAME = "SHA2(CONCAT(DATABASE(), ':schema_migrations'), 256)";

    private readonly MigrationHistory $history;

    public function __construct(
        private readonly PDO $pdo,
        private readonly string $directory,
    ) {
        $this->history = new MigrationHistory($pdo);
    }

    public function run(string $command, callable $report): void
    {
        $files = glob($this->directory . '/*.up.sql');
        if ($files === false || $files === []) {
            throw new RuntimeException('No migration files found.');
        }

        $names = array_map(static fn (string $file): string => basename($file, '.up.sql'), $files);

        $lock = self::LOCK_NAME;
        if ((int) $this->pdo->query("SELECT GET_LOCK($lock, 15)")->fetchColumn() !== 1) {
            throw new RuntimeException('Could not acquire the migration lock.');
        }

        try {
            $this->history->initialize();
            $this->history->upgradeLegacyNames($names);

            match ($command) {
                'up' => $this->applyPending($files, $report),
                'rollback' => $this->rollbackLast($report),
            };
        } finally {
            $this->pdo->query("SELECT RELEASE_LOCK($lock)");
        }
    }

    private function applyPending(array $files, callable $report): void
    {
        $applied = array_fill_keys($this->history->appliedNames(), true);
        foreach ($files as $file) {
            $name = basename($file, '.up.sql');
            if (isset($applied[$name])) {
                continue;
            }

            $this->execute($file);
            $this->history->record($name);
            $report("Applied migration $name");
        }
    }

    private function rollbackLast(callable $report): void
    {
        $name = $this->history->lastApplied();
        if ($name === null) {
            $report('No migrations have been applied.');

            return;
        }

        $file = $this->directory . '/' . $name . '.down.sql';
        if (!is_file($file)) {
            throw new DomainException("No rollback is available for migration $name.");
        }

        $this->execute($file);
        $this->history->remove($name);
        $report("Rolled back migration $name");
    }

    private function execute(string $file): void
    {
        $sql = file_get_contents($file);
        if ($sql === false || trim($sql) === '') {
            throw new RuntimeException("Could not read migration $file.");
        }

        $this->pdo->exec($sql);
    }
}
