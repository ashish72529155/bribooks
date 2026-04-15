# BriBooks API

A mini backend system built with **Laravel 13 + MySQL + JWT** implementing User Authentication and Books CRUD.

---

## Tech Stack

- PHP 8.3 / Laravel 13
- MySQL
- JWT (tymon/jwt-auth ^2.3)
- MVC Architecture

---

## Installation Steps

### Step 1 — Extract the ZIP

```bash
# Unzip the downloaded project file
unzip bribooks.zip -d bribooks
cd bribooks
```

> Or simply extract the ZIP using your file manager and open the folder in your terminal.

### Step 2 — Install PHP Dependencies

```bash
composer install
```

### Step 3 — Set Up Environment File

```bash
cp .env.example .env
```

Then open `.env` and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bribooks
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 4 — Generate App Key

```bash
php artisan key:generate
```

### Step 5 — Generate JWT Secret

```bash
php artisan jwt:secret
```

This automatically adds `JWT_SECRET=...` to your `.env` file.

### Step 6 — Import the SQL Dump

A pre-built SQL dump is included in the ZIP (`bribooks.sql`). Import it into MySQL:

```bash
# Create the database first (if it doesn't exist)
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS bribooks;"

# Import the dump
mysql -u root -p bribooks < bribooks.sql
```

> You can also import via **phpMyAdmin** → select `bribooks` database → click **Import** → choose `bribooks.sql`.

### Step 7 — Create Storage Symlink (for cover images)

```bash
php artisan storage:link
```

### Step 8 — Start the Server

```bash
php artisan serve
```

API is now live at: `http://localhost:8000/api`

---

## DB Setup

A ready-to-use SQL dump (`bribooks.sql`) is included in the ZIP.

### Tables included in the dump:

| Table | Description |
|---|---|
| `users` | id, name, email (unique), password, timestamps |
| `books` | id, title (indexed), author (indexed), cover_image, price, published_date, deleted_at (soft delete), timestamps |
| `cache` | Laravel cache table |
| `jobs` | Laravel queue jobs table |
| `sessions` | User sessions |
| `migrations` | Laravel migration tracking |

### Import Steps:

**Option A — Terminal:**
```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS bribooks;"
mysql -u root -p bribooks < bribooks.sql
```

**Option B — phpMyAdmin:**
1. Open phpMyAdmin
2. Create a database named `bribooks`
3. Select the `bribooks` database
4. Click **Import** → choose `bribooks.sql` → click **Go**

---

## JWT Setup

JWT is configured via `config/jwt.php` (published from tymon/jwt-auth).

Key `.env` variable added automatically by `php artisan jwt:secret`:
```
JWT_SECRET=<your-secret>
```

Token TTL defaults to 60 minutes. Update `JWT_TTL` in `.env` to change it.

---

## API Documentation

**Base URL:** `http://localhost:8000/api`

All protected routes require the header:
```
Authorization: Bearer <token>
```

---

### PART 1 — Auth Endpoints

#### POST `/auth/register`
Register a new user.

**Body (JSON):**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "secret123"
}
```

**Response 201:**
```json
{
  "success": true,
  "message": "User registered successfully.",
  "user": { "id": 1, "name": "John Doe", "email": "john@example.com" }
}
```

---

#### POST `/auth/login`
Authenticate and receive JWT token.

**Body (JSON):**
```json
{
  "email": "john@example.com",
  "password": "secret123"
}
```

**Response 200:**
```json
{
  "success": true,
  "access_token": "<jwt>",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": { ... }
}
```

---

#### GET `/auth/profile` 🔒
Returns the authenticated user's profile.

**Response 200:**
```json
{
  "success": true,
  "user": { "id": 1, "name": "John Doe", "email": "john@example.com" }
}
```


### PART 2 — Books Endpoints

#### POST `/books` 🔒
Add a new book. Supports `multipart/form-data` for cover image upload.

| Field           | Type    | Required |
|-----------------|---------|----------|
| title           | string  | ✅       |
| author          | string  | ✅       |
| price           | numeric | ✅       |
| cover_image     | file    | ❌       |
| published_date  | date    | ❌       |

---

#### GET `/books` 🔒
List books with search and pagination.

**Query Params:**
- `search` — search by title or author
- `per_page` — items per page (default: 10)
- `page` — page number

**Response:**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [ ... ],
    "total": 50,
    "per_page": 10,
    "last_page": 5
  }
}
```

---

#### GET `/books/{id}` 🔒
Fetch a single book by ID.

---

#### PUT `/books/{id}` 🔒
Update a book. All fields are optional (partial updates supported).

---

#### DELETE `/books/{id}` 🔒
Soft delete a book (sets `deleted_at`; record stays in DB).

---

## Postman Collection

Import the following into Postman:

```json
{
  "info": { "name": "BriBooks API", "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json" },
  "item": [
    {
      "name": "Auth",
      "item": [
        { "name": "Register", "request": { "method": "POST", "url": "{{base_url}}/auth/register", "body": { "mode": "raw", "raw": "{\"name\":\"John\",\"email\":\"john@example.com\",\"password\":\"secret123\"}", "options": { "raw": { "language": "json" } } } } },
        { "name": "Login",    "request": { "method": "POST", "url": "{{base_url}}/auth/login",    "body": { "mode": "raw", "raw": "{\"email\":\"john@example.com\",\"password\":\"secret123\"}", "options": { "raw": { "language": "json" } } } } },
        { "name": "Profile",  "request": { "method": "GET",  "url": "{{base_url}}/auth/profile",  "header": [{ "key": "Authorization", "value": "Bearer {{token}}" }] } }
      ]
    },
    {
      "name": "Books",
      "item": [
        { "name": "List Books",   "request": { "method": "GET",    "url": "{{base_url}}/books?search=&per_page=10", "header": [{ "key": "Authorization", "value": "Bearer {{token}}" }] } },
        { "name": "Add Book",     "request": { "method": "POST",   "url": "{{base_url}}/books", "header": [{ "key": "Authorization", "value": "Bearer {{token}}" }], "body": { "mode": "formdata", "formdata": [{"key":"title","value":"Clean Code"},{"key":"author","value":"Uncle Bob"},{"key":"price","value":"29.99"},{"key":"published_date","value":"2008-08-01"}] } } },
        { "name": "Get Book",     "request": { "method": "GET",    "url": "{{base_url}}/books/1", "header": [{ "key": "Authorization", "value": "Bearer {{token}}" }] } },
        { "name": "Update Book",  "request": { "method": "PUT",    "url": "{{base_url}}/books/1", "header": [{ "key": "Authorization", "value": "Bearer {{token}}" }], "body": { "mode": "raw", "raw": "{\"price\":\"24.99\"}", "options": { "raw": { "language": "json" } } } } },
        { "name": "Delete Book",  "request": { "method": "DELETE", "url": "{{base_url}}/books/1", "header": [{ "key": "Authorization", "value": "Bearer {{token}}" }] } }
      ]
    }
  ],
  "variable": [
    { "key": "base_url", "value": "http://localhost:8000/api" },
    { "key": "token",    "value": "<paste-jwt-token-here>" }
  ]
}
```
