# Laravel Task Manager

Тестовый REST API для управления пользователями и задачами на PHP 8.4 и Laravel 12. Для данных используется PostgreSQL, для кэша предусмотрен Redis. Сервисы запускаются через Docker Compose.

## Что реализовано

- Регистрация, вход и управление профилем. Защищённые маршруты используют Laravel Sanctum.
- Создание, просмотр, изменение и удаление своих задач, фильтрация по статусу.
- Проверки владельца задачи через `TaskPolicy`. Отдельные административные маршруты для просмотра и удаления пользователей.

## Локальный запуск

```bash
git clone https://github.com/Tanya-dev28/laravel-task-manager.git
cd laravel-task-manager
cp .env.example .env
```

В `.env` задайте `DB_CONNECTION=pgsql`, `DB_HOST=postgres`, `DB_PORT=5432`, `DB_DATABASE=php_project` и `DB_USERNAME=postgres`. `DB_PASSWORD` должен совпадать с паролем локального PostgreSQL из [`docker-compose.yml`](docker-compose.yml). Для Redis укажите `REDIS_HOST=redis` и `CACHE_STORE=redis`.

На файловых системах с учётом регистра выполните `cp dockerfile Dockerfile`: Compose ожидает имя `Dockerfile`.

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

API доступен на `http://localhost:8000/api/`.

## Маршруты API

| Метод и путь | Назначение |
| --- | --- |
| `POST /api/register`, `POST /api/login` | Регистрация и вход |
| `POST /api/logout` | Выход |
| `GET /api/user`, `PUT /api/user` | Получение и изменение профиля |
| `GET /api/tasks`, `POST /api/tasks` | Список своих задач и создание задачи |
| `GET`, `PUT`, `PATCH`, `DELETE /api/tasks/{id}` | Просмотр, изменение и удаление своей задачи |
| `GET /api/tasks/status/{status}` | Фильтрация своих задач по статусу |
| `GET /api/users`, `DELETE /api/users/{id}` | Управление пользователями, доступное администратору |

См. [`routes/api.php`](routes/api.php) и [`TaskPolicy`](app/Policies/TaskPolicy.php).

## Тесты

```bash
docker compose exec app php artisan test
```

В [`tests/Feature`](tests/Feature/) есть тесты аутентификации, административных операций, создания и просмотра задач. Отдельный сценарий проверяет, что чужая задача недоступна.
