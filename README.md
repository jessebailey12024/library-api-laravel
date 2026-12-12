# Project 2: Library API with Laravel, Docker, and Hugo

A library REST API (books and loans) rebuilt from my Project 1 PHP API with Laravel, Eloquent, and Sanctum
Bearer tokens. It runs in three Docker containers (nginx, php, mysql) started by one command. The
documentation site is built with Hugo and published with GitHub Actions.

## Prerequisites

- Docker Desktop (`docker --version`, `docker compose version`). Windows: run everything from WSL2.
- Hugo is needed only to preview the site (`hugo version`).
- PHP, Composer, and MySQL are **not** needed.
- Tested with: Docker `TODO: your version`, Docker Compose `TODO: your version`, Hugo `TODO: your version`.

## Start

```bash
cd code
bash setup.sh
```

The API is then available at `http://localhost:8000/api/...` (for example `http://localhost:8000/api/books`).
`setup.sh` can be run again on a running stack.

## Demo account

| Email | Password |
|---|---|
| `librarian@library.test` | `password123` |

Demo values only. Log in with `POST /api/login` to get a Bearer token.

## Testing

```bash
cd code
bash test_curl.sh
```

Or open the test client through nginx (not as `file://`): `http://localhost:8000/test_client.html`, log in, and click
**Run all tests**. Both test every endpoint, and every protected endpoint with a valid, a missing, and an invalid token.

## Stop and reset

```bash
docker compose down        # stop; the database is kept
docker compose down -v     # stop and DELETE the database
```

For a completely fresh start: `docker compose down -v`, delete `code/laravel/`, then `bash setup.sh`.

## Endpoints

Eleven resource endpoints under `/api` (login and logout are extra):
`GET /books`, `GET /books/{id}`, `POST /books`*, `PUT /books/{id}`*, `PATCH /books/{id}`*, `DELETE /books/{id}`*,
`GET /summary`, `GET /lookup?isbn=`, `POST /checkout/{id}`*, `GET /loans`*, `POST /books/{id}/return`*
(\* = Bearer token required). Full requests and responses are on the Hugo site (API tutorial page).

### Changes from Project 1

- Login uses `email` (`librarian@library.test`) instead of `username`; tokens come from Sanctum instead of a fixed string.
- `PATCH`, `DELETE`, and checkout are now protected.
- `GET /lookup` without `isbn` returns `422` instead of `400`.
- `available` is calculated from `quantity`; the client cannot set it.
- New: the `loans` table with `GET /loans` and `POST /books/{id}/return`. `POST /checkout/{id}` now records a loan.
- Project 1 gave The Hobbit the ISBN of Dune; the seed data now has correct ISBNs.

## Docker design notes

- `docker-compose.yml`: nginx (published on 8000), php (`php:8.4-fpm` + Composer), mysql (`mysql:8.0`, healthcheck, named volume).
  php starts after MySQL is healthy. Laravel is pinned to `^13.0` in `setup.sh`.
- `mysql` uses a small custom Dockerfile (as in the course example) that allows connections from other containers and keeps
  the `mysql_native_password` login method. The official image with the `MYSQL_*` variables would also work.
- `env.example` holds demo `MYSQL_*` values. `setup.sh` copies it to `code/.env` and writes `code/laravel/.env` with matching `DB_*` values.
- `api-src/bootstrap/app.php` makes every `/api/*` error a JSON response, even if the request has no `Accept: application/json` header.
- `setup.sh` renames Sanctum's dated token migration to a fixed name, so deleting `laravel/` while keeping the database volume
  does not fail with "table already exists".

## Sources and Adaptations

| Course file | What I changed |
|---|---|
| Module 2 `5. Bearer Token APIs`: `run1-5.sh` (and its slides) | Used as the model for the order of the steps in `setup.sh`: Sanctum install, copy files, migrate, seed. |
| Module 2: `student-api1-5/app/Http/Controllers/Api/AuthController.php` | Same login/me/logout flow; wording changed for the library. |
| Module 2: `StudentController.php` | Became `BookController.php`: new fields and validation, plus `patch`, `summary`, and `lookup`. `LoanController.php` is new. |
| Module 2: `Student.php`, `User.php` | `Book.php` (computed `available`) and `Loan.php` are new; `User.php` is unchanged. |
| Module 2: `2024_01_01_000000_create_students_table.php` | Became `create_books_table`; added `create_loans_table`. |
| Module 2: `StudentSeeder.php`, `UserSeeder.php` | `BookSeeder.php` (3 books) and `UserSeeder.php` (librarian). |
| Module 2: `routes/api.php` | Same public/protected structure with my routes. |
| Module 3 `1_Docker/4. Containerizing Laravel with Docker`: `docker-compose.yml`, `docker/` | Paths changed to `./laravel`; library database names; healthchecks on php and nginx. |
| Module 3: `run1-5-docker.sh`, `.env`, `.env.docker` | Became `setup.sh` and `env.example`: copies `env.example`, writes the Laravel `.env` from the `MYSQL_*` values, copies all of `api-src/`, runs one `migrate`, fixes file ownership. |
| Module 3: `test1-5-docker.sh` | The idea (login, then missing/invalid/valid token) was extended into `test_curl.sh` and `test_client.html`. |
| Module 3 `2_Hugo/my-portfolio` and `3_Github_io_Hugo_Deployment` | TODO: compare my `layouts/`, `static/css/`, and `github/workflows/hugo.yml` with these and name what I took from each. |
| Project 1 files (`index.php`, `auth.php`, `db.php`, `schema.sql`, `test_curl.sh`, `test_client.html`) | Source of the endpoints, the sample data, and the test ideas. |

**AI help:** I used Claude (Anthropic) to draft the first version of the Laravel files in `api-src/`, `setup.sh`, the Docker files,
both test files, and the Hugo pages and layouts. TODO: state in your own words what you reviewed, ran, changed, and fixed.

## Links

- Code repository: TODO
- Hugo repository: TODO (`https://github.com/YOUR-USERNAME/YOUR-USERNAME.github.io`)
- Published site: TODO (`https://YOUR-USERNAME.github.io/`)
