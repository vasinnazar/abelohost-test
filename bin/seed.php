<?php

declare(strict_types=1);

use App\Providers\DatabaseProvider;

require dirname(__DIR__) . '/vendor/autoload.php';

$categories = [
    'php' => ['PHP', 'Разработка веб-приложений на PHP.'],
    'mysql' => ['MySQL', 'Запросы, индексы и проектирование базы данных.'],
    'docker' => ['Docker', 'Воспроизводимое окружение для разработки.'],
    'empty' => ['Черновики', 'Категория для будущих публикаций.'],
];

$articles = [
    ['php-routing', 'Маршрутизация в PHP', 'Как связать URL со страницей приложения.', 'Одна точка входа принимает запрос и передаёт управление контроллеру. Для небольшого блога достаточно сопоставить путь с несколькими известными маршрутами.', ['php'], 12],
    ['pdo', 'Работа с PDO', 'Как передавать параметры в SQL-запросы.', 'Подготовленный запрос отделяет текст SQL от значений. Типы параметров особенно важны при подстановке лимита и смещения.', ['php', 'mysql'], 105],
    ['smarty', 'Шаблоны Smarty', 'Как отделить HTML от логики приложения.', 'Контроллер передаёт модели представления в Smarty. Общий шаблон задаёт структуру страницы, а частичные шаблоны позволяют повторно использовать карточки.', ['php'], 24],
    ['mysql-indexes', 'Индексы в MySQL', 'Как читать план запроса и подбирать индекс.', 'Начните с EXPLAIN и проверьте, как MySQL читает таблицы. Порядок столбцов в составном индексе влияет на то, какие условия могут его использовать.', ['mysql'], 42],
    ['docker-compose', 'Запуск проекта через Compose', 'Как связать приложение и базу данных.', 'Compose создаёт сеть для сервисов. PHP обращается к MySQL по имени сервиса, а именованный том хранит данные между пересозданиями контейнеров.', ['docker', 'mysql'], 61],
    ['php-errors', 'Обработка ошибок в PHP', 'Какие данные показывать читателю и сохранять в журнале.', 'Пользователю достаточно краткого сообщения и корректного HTTP-статуса. Подробности ошибки помогают разработчику диагностировать сбой по журналу приложения.', ['php'], 13],
    ['pagination', 'Стабильный порядок при пагинации', 'Зачем добавлять второй критерий сортировки.', 'У нескольких статей может быть одна дата публикации. Добавьте уникальный идентификатор в ORDER BY, чтобы MySQL одинаково упорядочивал такие записи.', ['php', 'mysql'], 37],
    ['php-composer', 'Зависимости приложения', 'Как Composer обеспечивает воспроизводимую сборку.', 'В composer.json перечислены требования проекта. composer.lock фиксирует конкретные версии, которые команда install использует при сборке.', ['php', 'docker'], 8],
    ['php-mvc', 'MVC в небольшом блоге', 'Как распределить обязанности между частями приложения.', 'Контроллер читает параметры запроса, модель работает с данными, а представление отвечает за HTML. Такое разделение позволяет менять шаблон без изменения запросов к базе.', ['php'], 5],
    ['article-views', 'Счётчик просмотров', 'Как увеличивать счётчик при параллельных запросах.', 'В одном UPDATE MySQL прибавляет единицу к текущему значению. Так два конкурентных запроса могут каждый увеличить счётчик.', ['php', 'mysql'], 2],
];

$pdo = DatabaseProvider::connect();
$pdo->beginTransaction();

try {
    $insertCategory = $pdo->prepare(
        'INSERT INTO categories (slug, name, description) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)',
    );
    $categoryIds = [];
    foreach ($categories as $slug => [$name, $description]) {
        $insertCategory->execute([$slug, $name, $description]);
        $categoryIds[$slug] = $pdo->lastInsertId();
    }

    $insertArticle = $pdo->prepare(
        'INSERT INTO articles (slug, title, description, body, image_path, published_at, views)
         VALUES (?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)',
    );
    $attachCategory = $pdo->prepare(
        'INSERT INTO article_categories (category_id, article_id) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE article_id = article_categories.article_id',
    );

    foreach ($articles as $index => [$slug, $title, $description, $body, $tags, $views]) {
        $date = sprintf('2026-01-%02d 12:00:00', $index + 1);
        $image = '/assets/' . $tags[0] . '.jpg';
        $insertArticle->execute([$slug, $title, $description, $body, $image, $date, $views]);
        $articleId = $pdo->lastInsertId();
        foreach ($tags as $tag) {
            $attachCategory->execute([$categoryIds[$tag], $articleId]);
        }
    }

    $pdo->commit();
    echo "Демонстрационные данные готовы.\n";
} catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
}
