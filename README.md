# Task Manager API

REST API для управления пользователями и задачами

Laravel 12 + PostgreSQL + Redis + Docker

## Быстрый старт
```
git clone <url-репозитория>
cd <название-проекта>
docker-compose up -d --build
docker-compose exec app php artisan migrate
```

| Сервис | URL |
|--------|-----|
| Приложение | http://localhost:8000 |
| Документация | http://localhost:8000/docs |


## API Endpoints

### Аутентификация

| Метод | URL | Описание |
|-------|-----|----------|
| POST | /api/register | Регистрация |
| POST | /api/login | Вход |
| POST | /api/logout | Выход |
| GET | /api/user | Текущий пользователь |
| PUT | /api/user | Обновить профиль |

### Задачи

| Метод | URL | Описание |
|-------|-----|----------|
| GET | /api/tasks | Все задачи |
| POST | /api/tasks | Создать |
| GET | /api/tasks/{id} | Получить |
| PUT | /api/tasks/{id} | Обновить |
| DELETE | /api/tasks/{id} | Удалить |
| GET | /api/tasks/status/{status} | Фильтр по статусу |

### Администрирование

| Метод | URL | Описание |
|-------|-----|----------|
| GET | /api/users | Все пользователи |
| DELETE | /api/users/{id} | Удалить пользователя |


## Тестирование 
```
docker-compose exec app php artisan test
```

## Команды Docker
```
docker-compose ps              # статус контейнеров
docker-compose logs -f         # просмотр логов
docker-compose exec app bash   # вход в контейнер с приложением
docker-compose down            # остановка контейнеров
```

## Конфигурация (.env)
```
DB_HOST=postgres
DB_PASSWORD=secret
REDIS_HOST=redis
CACHE_STORE=redis
```