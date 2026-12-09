<?php

declare(strict_types=1);

return static function (PDO $pdo): array {
    $articles = [
        ['php-routing', 'Routing in PHP', 'How to map URLs to application pages.', 'A single entry point receives the request and hands it off to a controller. For a small blog, matching the path against a few known routes is enough.', '/assets/php.jpg', 12],
        ['pdo', 'Working with PDO', 'How to pass parameters to SQL queries.', 'A prepared statement separates SQL from parameter values. Parameter types are especially important when binding the limit and offset.', '/assets/php.jpg', 105],
        ['smarty', 'Smarty Templates', 'How to separate HTML from application logic.', 'The controller passes view data to Smarty. A shared layout defines the page structure, and partial templates let you reuse article cards.', '/assets/php.jpg', 24],
        ['mysql-indexes', 'Indexes in MySQL', 'How to read a query plan and choose an index.', 'Start with EXPLAIN to see how MySQL reads the tables. The order of columns in a composite index affects which conditions can use it.', '/assets/mysql.jpg', 42],
        ['docker-compose', 'Running the Project with Compose', 'How to connect the application and database.', 'Compose creates a network for its services. PHP connects to MySQL by service name, and a named volume preserves data when containers are recreated.', '/assets/docker.jpg', 61],
        ['php-errors', 'Error Handling in PHP', 'What to tell readers and what to log.', 'A brief message and the appropriate HTTP status are enough for the reader. Developers can use details in the application log to diagnose the failure.', '/assets/php.jpg', 13],
        ['pagination', 'Stable Ordering for Pagination', 'Why you need a second sort key.', 'Several articles may share a publication date. Add a unique identifier to ORDER BY so MySQL sorts those rows consistently.', '/assets/php.jpg', 37],
        ['php-composer', 'Application Dependencies', 'How Composer makes builds reproducible.', 'The composer.json file lists the project requirements. The composer.lock file pins the exact versions used by the install command.', '/assets/php.jpg', 8],
        ['php-mvc', 'MVC in a Small Blog', 'How to divide responsibilities within the application.', 'The controller reads request parameters, the model works with data, and the view produces HTML. This separation lets you change a template without changing database queries.', '/assets/php.jpg', 5],
        ['article-views', 'Article View Counts', 'How to increment the counter during concurrent requests.', 'MySQL adds one to the current value in a single UPDATE statement. This allows both concurrent requests to increment the counter.', '/assets/php.jpg', 2],
        [
            'docker-volumes',
            'Docker Volumes',
            'How to preserve MySQL data when containers are recreated.',
            'A named volume stores database files separately from the container. When the '
                . 'service is recreated, Compose mounts the same volume and MySQL uses the existing data.',
            '/assets/docker.jpg',
            7,
        ],
    ];

    $insert = $pdo->prepare(
        'INSERT INTO articles (slug, title, description, body, image_path, published_at, views)
         VALUES (?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)',
    );

    $ids = [];
    foreach ($articles as $index => [$slug, $title, $description, $body, $image, $views]) {
        $date = sprintf('2026-01-%02d 12:00:00', $index + 1);
        $insert->execute([$slug, $title, $description, $body, $image, $date, $views]);
        $ids[$slug] = $pdo->lastInsertId();
    }

    return $ids;
};
