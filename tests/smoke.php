<?php

declare(strict_types=1);

use App\Providers\DatabaseProvider;

require dirname(__DIR__) . '/vendor/autoload.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }

    echo "OK $message\n";
}

function request(string $path, string $method = 'GET', int $status = 200): string
{
    $context = stream_context_create(['http' => [
        'method' => $method,
        'ignore_errors' => true,
        'follow_location' => 0,
        'timeout' => 5,
    ]]);
    $body = file_get_contents('http://127.0.0.1' . $path, false, $context);
    $statusLine = $http_response_header[0] ?? '';
    if ($body === false || !str_contains($statusLine, " $status ")) {
        throw new RuntimeException("$method $path: expected HTTP $status, received $statusLine");
    }

    if ($status !== 200) {
        echo "OK $method $path returns HTTP $status\n";
    }

    return $body;
}

function articleSlugs(string $html): array
{
    preg_match_all('~href="/articles/([^"]+)"~', $html, $matches);

    return $matches[1];
}

function seed(): void
{
    require dirname(__DIR__) . '/database/seeders/DatabaseSeeder.php';
}

seed();
$pdo = DatabaseProvider::connect();
$snapshot = static fn (): array => $pdo->query(<<<'SQL'
    SELECT (SELECT COUNT(*) FROM categories),
           (SELECT COUNT(*) FROM articles),
           (SELECT COUNT(*) FROM article_categories),
           (SELECT SUM(views) FROM articles)
    SQL)->fetch(PDO::FETCH_NUM);
$before = $snapshot();
check(array_map('intval', array_slice($before, 0, 3)) === [4, 11, 16], 'seed creates the expected fixtures');
seed();
check($snapshot() === $before, 'repeated seed preserves counts and views');

$home = request('/');
preg_match_all('~<section>(.*?)</section>~s', $home, $sections);
$homeArticles = [];
foreach ($sections[1] as $section) {
    if (preg_match('~href="/categories/([^"]+)"[^>]*>All articles</a>~u', $section, $category) === 1) {
        $homeArticles[$category[1]] = articleSlugs($section);
    }
}
ksort($homeArticles);
check($homeArticles === [
    'docker' => ['docker-volumes', 'php-composer', 'docker-compose'],
    'mysql' => ['article-views', 'pagination', 'docker-compose'],
    'php' => ['article-views', 'php-mvc', 'php-composer'],
], 'home shows the three newest articles and a category link for each populated category');

$latest = articleSlugs(request('/categories/php?sort=date'));
check(
    $latest === ['article-views', 'php-mvc', 'php-composer', 'pagination', 'php-errors', 'smarty'],
    'category sorts by publication date and displays six articles',
);

$popularPage = request('/categories/php?sort=views');
$popularPageTwo = request('/categories/php?sort=views&page=2');
$popular = articleSlugs($popularPage);
$popularNext = articleSlugs($popularPageTwo);
preg_match_all('/Views: (\d+)/u', $popularPage . $popularPageTwo, $matches);
$views = array_map('intval', $matches[1]);
$sortedViews = $views;
rsort($sortedViews);
check(
    count($popular) === 6 && count($popularNext) === 2
    && count(array_unique([...$popular, ...$popularNext])) === 8
    && count($views) === 8 && $views === $sortedViews
    && $popular !== $latest
    && str_contains($popularPage, '?sort=views&amp;page=2')
    && str_contains($popularPageTwo, '?sort=views&amp;page=1'),
    'category sorts by views and preserves the sort on the second page',
);
check(articleSlugs(request('/categories/empty')) === [], 'empty category is accessible');
request('/categories/php?page=3', status: 404);
request('/categories/php?page[]=1', status: 404);
request('/missing', status: 404);
request('/articles/missing', status: 404);
request('/articles/pdo', 'POST', 405);

$articleViews = static fn (): int => (int) $pdo->query(
    "SELECT views FROM articles WHERE slug = 'pdo'",
)->fetchColumn();
$count = $articleViews();
request('/articles/pdo', 'HEAD');
check($articleViews() === $count, 'HEAD preserves the article view count');

$article = request('/articles/pdo');
check(
    $articleViews() === $count + 1 && str_contains($article, 'Views: ' . ($count + 1)),
    'GET increments and displays the article view count',
);
check(
    str_contains($article, '/categories/php') && str_contains($article, '/categories/mysql')
    && articleSlugs($article) === ['article-views', 'pagination', 'php-mvc'],
    'article displays both categories and three related articles in order',
);

$css = request('/assets/blog.css');
check(str_contains($css, '.site-header') && str_contains($css, '.post-body'), 'compiled stylesheet is served');
