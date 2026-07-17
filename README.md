# Online Store API

A RESTful API built with Laravel 12 for an Online Store that supports Flash Sale transactions while preventing inventory overselling using database transactions and pessimistic locking (`lockForUpdate`).

---

## Features

- Product CRUD
- Order Creation
- Multi Order Items
- Flash Sale Ready
- Inventory Management
- Race Condition Protection
- JSON REST API
- Validation
- Feature Tests
- Postman Collection Included

---

## Tech Stack

- PHP 8.3+
- Laravel 12
- MySQL 8+
- Eloquent ORM
- PHPUnit
- Laravel Pint

---

## Architecture

```
Controller
      │
      ▼
Form Request
      │
      ▼
Service
      │
      ▼
Database Transaction
      │
      ▼
Eloquent Model
```

Business logic is separated from controllers to improve maintainability and testability.

---

# Database Schema

## Products

| Column | Type |
|---------|------|
| id | bigint |
| sku | string |
| name | string |
| description | text |
| price | decimal |
| inventory | integer |
| is_active | boolean |

---

## Orders

| Column | Type |
|---------|------|
| id | bigint |
| total_amount | decimal |
| status | enum |

---

## Order Items

| Column | Type |
|---------|------|
| id | bigint |
| order_id | FK |
| product_id | FK |
| quantity | integer |
| price | decimal |
| subtotal | decimal |

---

# Entity Relationship

```
Product

   ▲
   │

OrderItem

   ▲
   │

Order
```

---

# Installation

Clone repository

```bash
git clone https://github.com/zistex/online-store-api.git
```

Go to project

```bash
cd online-store-api
```

Install dependencies

```bash
composer install
```

Copy environment

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Configure database inside `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=online_store
DB_USERNAME=root
DB_PASSWORD=
```

Run migration

```bash
php artisan migrate
```

(Optional)

Run Seeder

```bash
php artisan db:seed
```

Run application

```bash
php artisan serve
```

Application URL

```
http://127.0.0.1:8000
```

---

# API Endpoints

## Products

| Method | Endpoint |
|---------|----------|
| GET | /api/products |
| POST | /api/products |
| GET | /api/products/{id} |
| PUT | /api/products/{id} |
| DELETE | /api/products/{id} |

---

## Orders

| Method | Endpoint |
|---------|----------|
| GET | /api/orders |
| POST | /api/orders |
| GET | /api/orders/{id} |

---

# Sample Request

## Create Product

POST

```http
/api/products
```

```json
{
    "sku":"IP15PM256",
    "name":"iPhone 15 Pro Max",
    "description":"Apple flagship smartphone",
    "price":19999000,
    "inventory":20,
    "is_active":true
}
```

---

## Create Order

POST

```http
/api/orders
```

```json
{
    "items":[
        {
            "product_id":1,
            "quantity":2
        }
    ]
}
```

---

# Response Format

Success

```json
{
    "success": true,
    "message": "Success",
    "data": {}
}
```

Error

```json
{
    "success": false,
    "message": "Insufficient inventory."
}
```

Validation

```json
{
    "success": false,
    "message": "Validation failed.",
    "errors": {}
}
```

---

# Flash Sale Protection

The application prevents overselling by using:

- Database Transaction
- Pessimistic Locking (`lockForUpdate()`)

Example flow:

```
Inventory = 5

↓

100 Requests

↓

Request 1
LOCK

↓

Inventory =4

↓

Commit

↓

Request 2

↓

Inventory =3

...

↓

Inventory =0

↓

Remaining requests receive 409 Conflict
```

Inventory will never become negative.

---

# Running Tests

Run all tests

```bash
php artisan test
```

Run race condition test

```bash
php artisan test --filter=FlashSaleRaceConditionTest
```

---

# Postman

Import

```
postman/
```

Files

```
Online Store API.postman_collection.json

Online Store API.postman_environment.json
```

---

# Coding Standards

Format code

```bash
vendor/bin/pint
```

---

# Project Structure

```
app

├── Exceptions
├── Helpers
├── Http
│     ├── Controllers
│     ├── Requests
│     └── Resources
│
├── Models
│
└── Services

database

tests

routes
```

---

# Race Condition Strategy

The following techniques are used:

- Database Transaction
- Row Level Lock
- Inventory Validation
- Rollback on Failure

This guarantees:

- No negative inventory
- No overselling
- Atomic order creation

---

# Future Improvements

- Authentication
- Order Cancellation
- Inventory History
- Payment Integration
- Queue Processing
- Redis Distributed Lock
- Docker Support
- CI/CD Pipeline

---

# Author

Iwan Sunarya

Laravel • PHP • Full Stack Developer