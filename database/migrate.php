<?php

declare(strict_types=1);

use App\Database\Migrations\MigrationRunner;
use App\Providers\DatabaseProvider;

require dirname(__DIR__) . '/vendor/autoload.php';

$command = $argv[1] ?? 'up';
if ($argc > 2 || !in_array($command, ['up', 'rollback'], true)) {
    fwrite(STDERR, "Usage: php database/migrate.php [up|rollback]\n");
    exit(1);
}

$runner = new MigrationRunner(DatabaseProvider::connect(), __DIR__ . '/migrations');

try {
    $runner->run($command, static function (string $message): void {
        fwrite(STDOUT, $message . PHP_EOL);
    });
} catch (DomainException $exception) {
    fwrite(STDERR, $exception->getMessage() . PHP_EOL);
    exit(1);
}
