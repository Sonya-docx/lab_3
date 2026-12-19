# Книжковий простір — каталог книжок

Вебзастосунок для перегляду каталогу книжок, пошуку та фільтрації оголошень про обмін або оренду книжок. Проєкт реалізований на Laravel із використанням MySQL та Docker.

## Зміст

- [Можливості](#можливості)
- [Технології](#технології)
- [Вимоги](#вимоги)
- [Встановлення та запуск](#встановлення-та-запуск)
- [Структура проєкту](#структура-проєкту)
- [Вебінтерфейс](#вебінтерфейс)
- [API](#api)
- [Тестування API через Postman](#тестування-api-через-postman)
- [Корисні Docker-команди](#корисні-docker-команди)

## Можливості

Застосунок надає такі можливості:

- Перегляд головної сторінки з рекомендованими книжками.
- Перегляд повного каталогу книжок.
- Пошук за назвою та коротким описом.
- Фільтрація за категорією та типом операції.
- Сортування за датою публікації або ціною.
- Пагінація результатів.
- Перегляд детальної інформації про окрему книжку.
- Отримання даних каталогу через REST API.

## Технології

| Технологія | Призначення |
|---|---|
| PHP 8.3+ | Мова програмування серверної частини |
| Laravel 13 | PHP-фреймворк |
| MySQL 8.4 | Реляційна база даних |
| Docker Compose | Контейнеризація та запуск застосунку |
| Nginx | Вебсервер |
| Blade | Шаблонізатор вебінтерфейсу |
| HTML, CSS, JavaScript | Клієнтська частина |
| Composer | Керування PHP-залежностями |
| npm, Vite | Керування та збирання frontend-ресурсів |
| Postman | Перевірка API |

## Вимоги

Для запуску проєкту необхідні:

- Git;
- Docker Desktop;
- Docker Compose;
- Postman (для тестування API).

## Встановлення та запуск

### 1. Клонування репозиторію

Клонуйте репозиторій на свій комп'ютер:

```bash
git clone <repository-url>
```

Перейдіть до директорії проєкту:

```bash
cd lab3
```

### 2. Налаштування змінних середовища

Створіть файл `.env` на основі шаблону `.env.example`.

У PowerShell:

```powershell
Copy-Item .env.example .env
```

Переконайтеся, що основні параметри відповідають налаштуванням Docker Compose:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080
APP_PORT=8080

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=web_catalog
DB_USERNAME=catalog
DB_PASSWORD=catalog_local
DB_ROOT_PASSWORD=root_local
```

Файл `.env` містить локальні налаштування та секретні значення, тому він не повинен додаватися до Git-репозиторію.

### 3. Запуск Docker-контейнерів

Запустіть контейнери у фоновому режимі:

```bash
docker compose up -d
```

Перевірте їхній стан:

```bash
docker compose ps
```

У проєкті використовуються два контейнери:

- `app` — PHP 8.3 та Nginx;
- `mysql` — MySQL 8.4.

### 4. Встановлення PHP-залежностей

Виконайте встановлення Composer-залежностей усередині контейнера застосунку:

```bash
docker compose exec app composer install
```

### 5. Генерація ключа застосунку

```bash
docker compose exec app php artisan key:generate
```

### 6. Створення таблиць і початкове наповнення бази даних

Виконайте міграції та запустіть сідери:

```bash
docker compose exec app php artisan migrate --seed
```

Під час заповнення бази даних створюються категорії та тестові оголошення про книжки.

`DatabaseSeeder` послідовно викликає `CategorySeeder` і `ProductSeeder`. Сідер продуктів створює 12 тестових записів.

### 7. Перегляд застосунку

Після успішного запуску відкрийте у браузері:

```text
http://localhost:8080
```

Каталог доступний за адресою:

```text
http://localhost:8080/catalog
```

## Структура проєкту

Основні директорії та файли:

```text
lab3/
├── app/
│   ├── Data/
│   │   └── CatalogFilterData.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   ├── CatalogController.php
│   │   │   └── HomeController.php
│   │   ├── Requests/
│   │   │   └── CatalogFilterRequest.php
│   │   └── Resources/
│   │       └── ProductResource.php
│   ├── Models/
│   │   ├── Category.php
│   │   └── Product.php
│   └── Services/
│       └── CatalogService.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── css/
│   ├── images/
│   └── js/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── api.php
│   ├── console.php
│   └── web.php
├── tests/
├── docker-compose.yml
├── composer.json
├── package.json
└── .env.example
```

### Основні компоненти

- `app/Models` — моделі `Product` та `Category`, які представляють дані застосунку.
- `app/Services/CatalogService.php` — бізнес-логіка роботи з каталогом.
- `app/Data/CatalogFilterData.php` — об'єкт передачі параметрів фільтрації.
- `app/Http/Requests/CatalogFilterRequest.php` — перевірка та валідація параметрів HTTP-запитів.
- `app/Http/Resources/ProductResource.php` — формування структури JSON-відповідей API.
- `app/Http/Controllers` — контролери для обробки запитів вебінтерфейсу та API.
- `database/migrations` — міграції структури бази даних.
- `database/factories` — фабрики тестових даних.
- `database/seeders` — початкове наповнення бази даних.
- `resources/views` — Blade-шаблони сторінок.
- `routes/web.php` — маршрути вебінтерфейсу.
- `routes/api.php` — маршрути API.
- `public` — публічні ресурси застосунку: стилі, зображення та JavaScript.

## Вебінтерфейс

Застосунок має такі основні сторінки:

| Сторінка | URL | Опис |
|---|---|---|
| Головна | `/` | Головна сторінка з рекомендованими книжками |
| Каталог | `/catalog` | Перегляд, пошук, фільтрація та сортування книжок |
| Деталі книжки | `/catalog/{slug}` | Перегляд повної інформації про вибрану книжку |

У каталозі доступні такі параметри:

- Пошук за назвою або коротким описом.
- Фільтрація за категорією.
- Фільтрація за типом операції.
- Сортування за новизною або ціною.
- Перехід між сторінками результатів.

## API

Застосунок надає REST API для отримання інформації про каталог книжок.

Усі основні запити API використовують HTTP-метод `GET`.

### 1. Отримання каталогу

```http
GET http://localhost:8080/api/catalog
```

Метод повертає список опублікованих книжок із підтримкою пошуку, фільтрації, сортування та пагінації.

### 2. Отримання окремої книжки

```http
GET http://localhost:8080/api/catalog/{slug}
```

Замість `{slug}` потрібно передати унікальний slug книжки.

### Параметри запиту каталогу

| Параметр | Тип | Опис |
|---|---|---|
| `q` | string | Пошуковий запит, максимум 100 символів |
| `category` | string | Назва категорії, яка має існувати в базі даних |
| `operation` | string | Тип операції, який має відповідати одному зі значень `Product::OPERATIONS` |
| `sort` | string | Спосіб сортування: `newest`, `price_asc`, `price_desc` |
| `page` | integer | Номер сторінки, починаючи з 1 |
| `per_page` | integer | Кількість записів на сторінці: 9, 12 або 24 |

### Приклади запитів

Отримання каталогу:

```http
GET http://localhost:8080/api/catalog
```

Пошук книжок:

```http
GET http://localhost:8080/api/catalog?q=Ілюстроване
```

Фільтрація за категорією:

```http
GET http://localhost:8080/api/catalog?category=Художня
```

Сортування за зростанням ціни:

```http
GET http://localhost:8080/api/catalog?sort=price_asc
```

Отримання другої сторінки з 12 записами:

```http
GET http://localhost:8080/api/catalog?page=2&per_page=12
```

Комбінування параметрів:

```http
GET http://localhost:8080/api/catalog?q=книжка&sort=price_desc&page=1&per_page=9
```

### Формат відповіді

Для списку книжок API використовує `ProductResource::collection()`.

Відповідь містить:

- `data` — масив книжок;
- `links` — посилання для навігації між сторінками;
- `meta` — метадані пагінації.

Для окремої книжки повертається об'єкт із полями, серед яких:

- `id`, `slug`, `title`;
- `category`, `category_id`;
- `operation`, `price`, `currency`;
- `short_description`, `description`;
- `image_url`;
- `contact_name`, `contact_phone`, `contact_email`;
- `status`, `published_at`;
- `attributes`.

У разі помилок валідації API повертає HTTP-статус `422 Unprocessable Entity`.

Якщо книжку з указаним slug не знайдено, повертається відповідь із помилкою `404 Not Found`.

## Тестування API через Postman

Для перевірки API можна використовувати Postman Desktop або Postman Web із підключеним Desktop Agent.

### Послідовність перевірки

1. Запустіть Docker-контейнери.
2. Переконайтеся, що застосунок доступний за адресою `http://localhost:8080`.
3. Відкрийте Postman.
4. Створіть HTTP-запит або імпортуйте підготовлену колекцію запитів, якщо її JSON-файл додано до репозиторію.
5. Для запитів отримання даних виберіть метод `GET`.
6. Використовуйте базову адресу `http://localhost:8080`.
7. Перевірте відповіді API та HTTP-статуси.

Під час тестування варто перевірити:

- Отримання повного каталогу.
- Отримання книжки за slug.
- Пошук за назвою.
- Фільтрацію за категорією.
- Фільтрацію за операцією.
- Сортування за ціною.
- Пагінацію.
- Повернення порожнього результату.
- Обробку некоректних параметрів.
- Обробку запиту до неіснуючої книжки.

## Корисні Docker-команди

Перегляд запущених контейнерів:

```bash
docker compose ps
```

Перегляд логів:

```bash
docker compose logs
```

Перегляд логів контейнера застосунку:

```bash
docker compose logs app
```

Перегляд логів MySQL:

```bash
docker compose logs mysql
```

Виконання Artisan-команди:

```bash
docker compose exec app php artisan
```

Очищення кешу конфігурації:

```bash
docker compose exec app php artisan config:clear
```

Зупинка контейнерів:

```bash
docker compose down
```

Зупинка контейнерів із видаленням томів:

```bash
docker compose down -v
```

**Увага:** команда `docker compose down -v` видаляє Docker-томи, зокрема `mysql-data`, у якому зберігаються дані бази даних. Використовуйте її лише тоді, коли видалення даних є бажаним.
