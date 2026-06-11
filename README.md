# Ledger — Система учёта финансовых транзакций

Система двойной записи (дебет/кредит) с административным интерфейсом на MoonShine.

## Технологический стек

- PHP 8.4
- Laravel 13
- PostgreSQL 16
- MoonShine (последняя стабильная версия)
- Docker

## Требования

- PHP 8.1+
- Composer
- Docker Desktop
- Git

## Установка и запуск

### 1. Клонировать репозиторий

```bash
git clone <ссылка на репозиторий>
cd ledger
```

### 2. Установить зависимости

```bash
composer install
```

### 3. Создать файл окружения

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Настроить .env

Открой файл `.env` и укажи настройки базы данных:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ledger
DB_USERNAME=ledger
DB_PASSWORD=secret
```

### 5. Запустить PostgreSQL через Docker

```bash
docker run --name ledger-postgres -e POSTGRES_DB=ledger -e POSTGRES_USER=ledger -e POSTGRES_PASSWORD=secret -p 5432:5432 -d postgres:16
```

### 6. Запустить миграции и сидеры

```bash
php artisan migrate --seed
```

### 7. Создать администратора

```bash
php artisan moonshine:user
```

### 8. Запустить сервер

```bash
php artisan serve
```

## Доступ

- Главная: http://127.0.0.1:8000
- Админка: http://127.0.0.1:8000/admin

## Функциональность

- CRUD для счетов (активы, пассивы, капитал, доходы, расходы)
- CRUD для транзакций с проводками
- Валидация — сумма дебета должна равняться сумме кредита
- Минимум 2 проводки на транзакцию
- Фильтрация транзакций по дате и счёту
- Экспорт транзакций в CSV
- Отчёт "Оборотно-сальдовая ведомость" за выбранный период

## Повторный запуск после перезагрузки

При каждом запуске компьютера нужно выполнить:

```bash
docker start ledger-postgres
php artisan serve
```