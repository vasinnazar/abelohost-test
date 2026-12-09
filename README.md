# Journal

A simple blog built with PHP, Smarty, and MySQL. Docker Compose runs PHP 8.4 with Apache and MySQL 8.4. The application code is compatible with PHP 8.1 and later. Composer installs dependencies into the local project directory when Compose starts.

## Getting started

```sh
cp -n .env.example .env
docker compose up --build -d
docker compose exec app php database/seeders/DatabaseSeeder.php
```

Open [http://localhost:8080](http://localhost:8080). Set the site's address and port with `APP_HOST` and `APP_PORT`. PHP connects to MySQL using `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD`. MySQL uses `DB_ROOT_PASSWORD` during initialization. Change these settings before the first run if you need custom values. The defaults are intended for local development.

Once MySQL is ready, the `migrate` service applies the SQL migrations. The PHP application starts after the migrations succeed. The seeder inserts sample records in a transaction. You can run it again while preserving existing articles and their view counts. Run `docker compose down` to stop the services and retain the data.

## Project files and dependencies

The `composer` service installs the dependencies listed in `composer.lock` into `vendor/` at the project root. The PHP container starts after installation succeeds and reads the same directory through the project mount. Source files and templates are available to the container as soon as you edit them.

Git tracks `.env.example` and ignores the local `.env` and `vendor/`. MySQL stores its data in the named volume `mysql`.

## Project structure

- `public/index.php` receives the request and sends the HTTP response.
- `routes/web.php` lists the FastRoute routes. Each entry defines the methods, path, and controller class.
- `app/Http/Routing` dispatches PSR-7 requests through a PSR-15 handler. `app/Http/Middleware` turns not-found exceptions into HTTP 404 responses and unexpected errors into HTTP 500 responses.
- `bootstrap/app.php` wires each controller to its action and repository implementation.
- `app/Http/Controllers` contains the home, category, and article controllers. Each invokes its action and returns an HTTP response.
- `app/Http/Requests` parses and validates input. `CategoryRequest` provides the slug, sort order, and page number as typed values. `ArticleRequest` extracts the article slug and determines whether to count the view.
- `app/Actions` contains the application use cases in separate `Home`, `Category`, and `Article` directories.
- `app/Http/Responses` contains factories for HTML and JSON responses.
- `app/Repositories` contains repositories and their interfaces in the `Home`, `Category`, and `Article` directories. `PdoQuery` runs prepared queries with typed parameters. A join table lets an article belong to multiple categories.
- `app/View` renders Smarty templates from `resources/views`. Template values are escaped, and article bodies are rendered as plain text.
- `database/migrations` contains versioned SQL migrations. `database/seeders/DatabaseSeeder.php` runs the table seeders in `database/seeders` in a single transaction.

The directory structure follows Laravel conventions. The application uses FastRoute to match routes and Nyholm for PSR-7 and PSR-17. FastRoute is pinned to `2.0.0-beta1`, a prerelease of the 2.x series for PHP 8.1 and later. The route table declares the allowed methods. The dispatcher returns 404 for an unknown path and 405 with an `Allow` header for an unsupported method on a known path.

## Migrations

The migration runner applies `*.up.sql` files in filename order. The `schema_migrations` table stores one identifier per migration, with the `.up.sql` or `.down.sql` suffix omitted. When a matching `*.up.sql` file exists, the runner updates the old `.sql` entry in place. If both names already exist in the history, the command stops and reports the conflict. The baseline migrations have no rollback files.

For a reversible change, add a pair of files such as `004_add_article_index.up.sql` and `004_add_article_index.down.sql`. Use these commands to apply pending migrations or roll back the latest one.

```sh
docker compose exec -T app php database/migrate.php up
docker compose exec -T app php database/migrate.php rollback
```

Running the command without arguments is equivalent to `up`. A rollback runs the `down.sql` file for the most recently applied migration and removes its history entry after the SQL succeeds. The command fails if the rollback file is missing. For MySQL DDL, use one operation per file. Back up your data before making changes that could delete it.

## Styles

The stylesheet source is `resources/scss/blog.scss`. During the build, Docker uses Dart Sass to compile it into `public/assets/blog.css`. To regenerate the local CSS after editing the SCSS, run the following commands.

```sh
docker compose build styles
docker compose run --rm styles
```

## Smoke tests

Once Compose is running, run the automated checks against the sample database.

```sh
docker compose exec -T app php tests/smoke.php
```

The test seeds the database twice, checks article ordering and pagination, verifies related articles and 404 and 405 responses, and checks view counts and CSS delivery. A GET request to an article increments its view count by one.

| URL | What to check |
|---|---|
| `/` | Up to three recent articles in each non-empty category. |
| `/categories/php?sort=views&page=2` | Page two of the category, still sorted by views. The default order is most recent first, with six articles per page. |
| `/categories/empty` | An empty category with its own name and description. |
| `/articles/pdo` | The full text, image, both categories, view count, and related articles. Each GET increments the view count by one. Related articles are ordered by the number of shared categories, then by publication date. |
| `/articles/missing` | HTTP 404. |

The sample photos are stored locally and come from Unsplash. [Laptop](https://images.unsplash.com/photo-1498050108023-c5249f4df085), [servers](https://images.unsplash.com/photo-1558494949-ef010cbdcc31), and [electronics](https://images.unsplash.com/photo-1518770660439-4636190af475).
