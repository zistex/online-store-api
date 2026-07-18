# Online Store API

A RESTful API built with **Laravel 12** for an Online Store that supports **Flash Sale** transactions while preventing **inventory overselling** using **Database Transactions** and **Pessimistic Locking (`lockForUpdate`)**.

---

# Technical Assessment Requirements

| Requirement | Status | Implementation |
|------------|--------|----------------|
| PHP Solution | ✅ | Laravel 12 |
| Public Git Repository | ✅ | GitHub Repository |
| JSON REST API | ✅ | RESTful API |
| Product CRUD | ✅ | `/api/products` |
| Order API | ✅ | `/api/orders` |
| Order contains minimum one item | ✅ | Form Request Validation |
| Prevent negative inventory | ✅ | Transaction + lockForUpdate() |
| Flash Sale race condition handling | ✅ | Pessimistic Locking |
| Functional Test | ✅ | PHPUnit |
| Race Condition Test | ✅ | PHPUnit + k6 Load Test |
| Clean Code | ✅ | Service Layer |
| Validation | ✅ | Form Request |
| API Resource | ✅ | Laravel Resource |
| Coding Standard | ✅ | Laravel Pint |
| Postman Collection | ✅ | Included |

---

# Features

- Product CRUD
- Order Management
- Multi Order Items
- Flash Sale Ready
- Inventory Management
- Prevent Overselling
- Race Condition Protection
- RESTful JSON API
- Validation
- Exception Handling
- Feature Testing
- Postman Collection
- k6 Load Testing

---

# Tech Stack

- PHP 8.3+
- Laravel 12
- MySQL 8+
- Eloquent ORM
- PHPUnit
- Laravel Pint
- k6 (Load Testing)

---

# Architecture

```
                HTTP Request
                     │
                     ▼
              API Controller
                     │
                     ▼
             Form Request Validation
                     │
                     ▼
               Service Layer
                     │
                     ▼
          Database Transaction
                     │
                     ▼
             Eloquent Models
                     │
                     ▼
              API Resources
                     │
                     ▼
               JSON Response
```

Business logic is intentionally separated from controllers to improve:

- Maintainability
- Readability
- Testability
- Reusability

---

# Business Rules

The application follows these business requirements:

1. Every Order must contain at least one Order Item.
2. Products must be active before they can be purchased.
3. Inventory can never become negative.
4. Inventory is reduced only after a successful transaction.
5. Every Order is created atomically.
6. Flash Sale requests are synchronized using pessimistic locking.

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
| created_at | timestamp |
| updated_at | timestamp |

---

## Orders

| Column | Type |
|---------|------|
| id | bigint |
| total_amount | decimal |
| status | enum |
| created_at | timestamp |
| updated_at | timestamp |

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
| created_at | timestamp |
| updated_at | timestamp |

---

# Entity Relationship Diagram

```
Products
    │
    │ 1
    │
    │
    ▼
Order Items
    ▲
    │
    │ N
    │
Orders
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

Configure database

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=online_store
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations

```bash
php artisan migrate
```

(Optional)

Seed sample data

```bash
php artisan db:seed
```

Run application

```bash
php artisan serve
```

Default URL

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

```http
POST /api/products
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

```http
POST /api/orders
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

# Standard Response Format

## Success

```json
{
    "success": true,
    "message": "Order created successfully.",
    "data": {}
}
```

---

## Validation Error

```json
{
    "success": false,
    "message": "Validation failed.",
    "errors": {}
}
```

---

## Business Error

```json
{
    "success": false,
    "message": "Insufficient inventory."
}
```

---

# HTTP Status Codes

| Code | Description |
|------|-------------|
|200|OK|
|201|Created|
|404|Not Found|
|409|Conflict (Insufficient Inventory)|
|422|Validation Error|
|500|Internal Server Error|

---

# Exception Handling

The application uses custom exceptions for business rules.

- ProductNotFoundException
- ProductInactiveException
- InsufficientInventoryException

All exceptions return standardized JSON responses using `ApiResponse`.

---

# Validation Rules

## Product

- sku : required
- name : required
- price : numeric|min:1
- inventory : integer|min:0

## Order

- items : required|min:1
- product_id : exists:products,id
- quantity : integer|min:1

---

# Flash Sale Protection

To prevent overselling during Flash Sale, every order is processed inside a database transaction using row-level locking.

Technologies used:

- Database Transaction
- Pessimistic Lock (`lockForUpdate()`)
- Rollback on Failure

Without locking:

```
Inventory = 1

Request A
Request B

↓

Both read inventory = 1

↓

Both update

↓

Inventory = -1
```

Current implementation:

```
Inventory = 1

↓

Request A

↓

LOCK

↓

Inventory = 0

↓

COMMIT

↓

Request B waits

↓

Inventory = 0

↓

409 Conflict
```

Result:

- Inventory never becomes negative.
- Overselling is prevented.
- Transactions remain consistent.

---

# Running Tests

Run all tests

```bash
php artisan test
```

Run race condition feature test

```bash
php artisan test --filter=FlashSaleRaceConditionTest
```

Example

```
PASS Tests\Feature\ProductApiTest

PASS Tests\Feature\OrderApiTest

PASS Tests\Feature\FlashSaleRaceConditionTest

Tests: 18 passed
```

---

# Load Testing (Flash Sale)

Run Laravel

```bash
php artisan serve
```

Run k6

```bash
k6 run scripts/flash-sale.js
```

Configuration

- Virtual Users : 100
- Iterations : 100

Expected Result

- Successful Orders = Initial Inventory
- Remaining Requests = HTTP 409 Conflict
- Final Inventory = 0
- Inventory Never Negative

---

# Postman Collection

Import the following files:

```
postman/

Online Store API.postman_collection.json

Online Store API.postman_environment.json
```

---

# Coding Standard

Format source code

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
│   ├── Controllers
│   ├── Requests
│   └── Resources
├── Models
├── Services

database
├── factories
├── migrations
├── seeders

routes

tests

scripts

postman
```

---

# Design Decisions

The project follows several design principles:

### Service Layer

Business logic is separated from controllers.

### Form Request

Validation is centralized.

### API Resource

Keeps response structure consistent.

### ApiResponse Helper

Provides standardized JSON responses.

### Database Transaction

Guarantees atomic order creation.

### Pessimistic Locking

Prevents race conditions and inventory overselling during Flash Sale.

---

# Future Improvements

- Authentication (Laravel Sanctum)
- Order Cancellation
- Inventory History
- Payment Gateway Integration
- Queue Processing
- Redis Distributed Lock
- Docker
- CI/CD Pipeline
- OpenAPI / Swagger Documentation

---

# Repository

```
https://github.com/zistex/online-store-api
```

---

# Author

**Iwan Sunarya**

Full Stack Developer | PHP | Laravel | React | Flutter