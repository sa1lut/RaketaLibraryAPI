# Raketa Library API

REST API для управления личной библиотекой книг. Позволяет пользователям создавать, редактировать, удалять книги и предоставлять доступ к своей библиотеке другим пользователям.

## Требования

- PHP 8.2+
- MySQL 8.0+
- Docker и Docker Compose (для быстрого развертывания)
- Composer (для установки зависимостей)

### Зависимости

- `firebase/php-jwt` - JWT аутентификация
- `vlucas/phpdotenv` - управление переменными окружения

## Быстрый старт с Docker

### 1. Подготавливаем проект

```bash
cd /path/to/testTaskRaketa
cp .env.example .env
```

### 2. Запускаем проект

```bash
docker-compose up --build -d
```

Это создаст и запустит:
- **raketa_app** - PHP приложение с установленными зависимостями
- **raketa_nginx** - Nginx веб-сервер (http://localhost:8080)
- **raketa_db** - MySQL база данных (localhost:3307)

Схема БД создается автоматически при первом запуске из файла `db/01_schema.sql`.

### 3. Проверяем работу

```bash
curl http://localhost:8080/users
```

Вы должны получить ошибку 401 (Unauthorized), что означает, что API работает.

### Конфигурация `.env` (опционально)

Если хотите изменить параметры, отредактируйте файл `.env`:

```env
APP_ENV=local                    # local или production
APP_DEBUG=true                   # true или false

DB_HOST=db                       # имя сервиса Docker
DB_NAME=library                  # имя БД
DB_USER=library                  # пользователь БД
DB_PASS=library                  # пароль БД
DB_ROOT_PASSWORD=root            # пароль для root пользователя MySQL   

JWT_SECRET=your_secret_key       # измените на свой ключ!
JWT_TTL_MINUTES=1440            # время жизни токена (24 часа)
```

После изменения пересоздайте контейнеры:

```bash
docker-compose down
docker-compose up --build -d
```

## Аутентификация

Все защищенные endpoints требуют JWT токена в заголовке:

```
Authorization: Bearer <token>
```

Токен получается после успешной регистрации или входа.

## API Endpoints

### Аутентификация

#### POST /auth/register

Регистрация нового пользователя.

**Запрос:**
```json
{
  "login": "user@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Успешный ответ (201):**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

**Ошибка (422):**
```json
{
  "error": "Login, password, and confirmation are required",
  "details": []
}
```

---

#### POST /auth/login

Вход в систему.

**Запрос:**
```json
{
  "login": "user@example.com",
  "password": "password123"
}
```

**Успешный ответ (200):**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

**Ошибка (401):**
```json
{
  "error": "Invalid credentials",
  "details": []
}
```

---

### Книги

#### GET /books

Получить список всех книг текущего пользователя.

**Требует:** Аутентификация

**Ответ (200):**
```json
[
  {
    "id": 3,
    "title": "Reader Book"
  }
]
```

---

#### POST /books

Создать новую книгу с текстом или файлом.

**Требует:** Аутентификация

**Запрос (JSON):**
```json
{
  "title": "My Book",
  "url": "https://example.com/book.txt"
}
```

**Запрос (Form-Data с файлом):**
```
title: "My Book"
file: <.txt файл>
```

**Успешный ответ (201):**
```json
{
  "id": 4,
  "title": "My Book",
  "url": "https://example.com/book.txt"
}
```

**Ошибка (422):**
```json
{
  "error": "Only text files are supported",
  "details": []
}
```

---

#### GET /books/{id}

Получить информацию о конкретной книге (если она ваша или вам предоставлен доступ).

**Требует:** Аутентификация

**Ответ (200):**
```json
{
  "title": "My Book",
  "url": "https://example.com/book.txt"
}
```

---

#### PUT /books/{id}

Полное обновление книги.

**Требует:** Аутентификация

**Запрос:**
```json
{
  "title": "Updated Title",
  "url": "https://example.com/updated.txt"
}
```

**Ответ (200):**
```json
{
  "id": 4,
  "title": "Updated Title",
  "url": "https://example.com/updated.txt"
}
```

---

#### PATCH /books/{id}

Частичное обновление книги.

**Требует:** Аутентификация

**Запрос:**
```json
{
  "title": "New Title"
}
```

**Ответ (200):**
```json
{
  "id": 4,
  "title": "New Title",
  "url": "https://example.com/updated.txt"
}
```

---

#### DELETE /books/{id}

Мягко удалить книгу (soft delete - не удаляет из БД, отмечает как удаленную).

**Требует:** Аутентификация

**Ответ (200):**
```json
{
  "status": "deleted"
}
```

---

#### POST /books/{id}/restore

Восстановить удаленную книгу.

**Требует:** Аутентификация

**Ответ (200):**
```json
{
  "status": "restored"
}
```

---

#### GET /booksSearch?q=query

Поиск книг во внешних источниках (Google Books API).

**Требует:** Аутентификация

**Параметры:**
- `q` (обязательный) - поисковый запрос

**Пример:**
```
GET /booksSearch?q=сияние
```

**Ответ (200):**
```json
[
  {
    "title": "Сияние акварели",
    "url": "http://www.mann-ivanov-ferber.ru/catalog/product/siyanie-akvareli/",
    "external_id": 29325,
    "uuid": 29325
  },
  {
    "title": "Акварель в каплях дождя. Рисуем глубины облаков, лотосовый пруд и сияние среди снегов",
    "url": "http://www.mann-ivanov-ferber.ru/catalog/product/vvodnoe-rukovodstvo-po-risovaniiu-akvareliu-misty-rain/",
    "external_id": 30649,
    "uuid": 30649
  }
]
```

**Ошибка (422):**
```json
{
  "error": "Query is required",
  "details": []
}
```

---

#### POST /booksImport

Импортировать книгу из внешнего источника в личную библиотеку.

**Требует:** Аутентификация

**Запрос:**
```json
{
  "title": "Акварель в каплях дождя. Рисуем глубины облаков, лотосовый пруд и сияние среди снегов",
  "url": "http://www.mann-ivanov-ferber.ru/catalog/product/vvodnoe-rukovodstvo-po-risovaniiu-akvareliu-misty-rain/",
  "external_id": 30649
}
```

**Успешный ответ (201):**
```json
{
  "id": 8,
  "title": "Акварель в каплях дождя. Рисуем глубины облаков, лотосовый пруд и сияние среди снегов",
  "url": "http://www.mann-ivanov-ferber.ru/catalog/product/vvodnoe-rukovodstvo-po-risovaniiu-akvareliu-misty-rain/"
}
```

---

### Пользователи

#### GET /users

Получить список всех пользователей системы.

**Требует:** Аутентификация

**Ответ (200):**
```json
[
  {
    "id": 1,
    "login": "demo_user"
  },
  {
    "id": 2,
    "login": "reader"
  },
  {
    "id": 3,
    "login": "user@example.com"
  }
]
```

---

#### POST /users/{id}/grant-access

Предоставить доступ другому пользователю к вашей библиотеке.

**Требует:** Аутентификация

**Параметры:**
- `id` (URL параметр) - ID пользователя, которому предоставляется доступ

**Пример:**
```
POST /users/2/grant-access
```

**Ответ (200):**
```json
{
  "status": "ok"
}
```

---

#### GET /users/{id}/books

Получить книги другого пользователя (если ему предоставлен доступ).

**Требует:** Аутентификация + доступ от владельца библиотеки

**Параметры:**
- `id` (URL параметр) - ID пользователя-владельца библиотеки

**Пример:**
```
GET /users/2/books
```

**Ответ (200):**
```json
[
  {
    "id": 4,
    "title": "New Title"
  },
  {
    "id": 3,
    "title": "Reader Book"
  }
]
```

**Ошибка (403):**
```json
{
  "error": "Access denied",
  "details": []
}
```

---

## Логирование

Ошибки и исключения логируются в файл `storage/logs/app.log`.

## Проверка кода

Проект использует PHP CS Fixer для стандартизации кода:

```bash
# Проверить код на соответствие стандартам
composer cs:check

# Автоматически исправить код
composer cs:fix
```

## Управление проектом

### Запуск
```bash
docker-compose up --build -d
```

### Остановка контейнеров

```bash
docker-compose down
```

### Полная очистка (удалить все данные)

```bash
docker-compose down -v
```

Это удалит все контейнеры, образы и данные БД.