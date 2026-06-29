# Reservas App — Laravel 13 + DDD + REST API

A reservation management REST API built with Laravel 13, following **Domain-Driven Design (DDD)** principles and a clean layered architecture. This project was created as a practical reference for building PHP applications that scale beyond a simple CRUD.

---

## What We Built

A fully functional REST API that allows users to:

- Register and authenticate via **Laravel Sanctum** (token-based auth)
- Create, view, confirm, and cancel reservations
- Enforce business rules at the domain level, not at the controller level

### Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 13 |
| Authentication | Laravel Sanctum |
| Database | PostgreSQL 16 |
| PHP | 8.3+ |
| Architecture | Domain-Driven Design (DDD) |

### API Endpoints

```
POST   /api/register
POST   /api/login
POST   /api/logout                      (auth)
GET    /api/me                          (auth)
GET    /api/reservas                    (auth)
POST   /api/reservas                    (auth)
GET    /api/reservas/{id}               (auth)
PATCH  /api/reservas/{id}/cancelar      (auth)
PATCH  /api/reservas/{id}/confirmar     (auth)
```

---

## Project Structure

```
src/
└── Reservas/
    ├── Domain/
    │   ├── Entities/
    │   │   └── Reserva.php                      # Core business object
    │   ├── ValueObjects/
    │   │   ├── ReservaId.php                    # UUID-validated identity
    │   │   ├── FechaReserva.php                 # Date with past-date guard
    │   │   └── EstadoReserva.php                # Enum: pendiente/confirmada/cancelada
    │   ├── Repositories/
    │   │   └── ReservaRepositoryInterface.php   # Port (interface)
    │   └── Exceptions/
    │       ├── ReservaNoEncontradaException.php
    │       └── ReservaCanceladaException.php
    ├── Application/
    │   ├── UseCases/
    │   │   ├── CrearReserva.php
    │   │   ├── ObtenerReservas.php
    │   │   ├── ObtenerReservaPorId.php
    │   │   ├── CancelarReserva.php
    │   │   └── ConfirmarReserva.php
    │   └── DTOs/
    │       ├── CrearReservaDTO.php
    │       └── CancelarReservaDTO.php
    └── Infrastructure/
        ├── Persistence/
        │   └── EloquentReservaRepository.php    # Adapter (implementation)
        └── Http/
            ├── Controllers/
            │   └── ReservaController.php
            └── Requests/
                └── CrearReservaRequest.php

src/
└── Usuarios/
    └── Domain/
        └── ValueObjects/
            └── UsuarioId.php
```

The `app/` directory keeps only Laravel-specific glue: models, providers, and auth controller.

---

## Why We Chose DDD

### The Problem with Standard Laravel

Laravel's default scaffolding encourages putting everything in controllers or Eloquent models. This works fine for small apps, but as soon as the business logic grows, you end up with:

- Fat controllers with if/else chains
- Business rules scattered across models, controllers, and observers
- Logic that is hard to unit test without booting the full framework
- Tight coupling between your business rules and your database

### What DDD Solves

Domain-Driven Design separates **what the business does** from **how the infrastructure implements it**.

```
Domain Layer         → The rules. Pure PHP. No framework dependencies.
Application Layer    → Orchestration. Calls domain objects and repositories.
Infrastructure Layer → Delivery. Laravel, Eloquent, HTTP, databases.
```

In this project:

- The `Reserva` entity knows how to `confirmar()` and `cancelar()` itself, and throws a `ReservaCanceladaException` if you try to modify a cancelled reservation. That rule lives in the domain, not in a controller.
- `ReservaRepositoryInterface` is defined in the domain but implemented in the infrastructure layer with Eloquent. The domain never imports Eloquent — if you swapped PostgreSQL for MongoDB tomorrow, the domain code would not change at all.
- Value Objects like `FechaReserva` and `EstadoReserva` make invalid states unrepresentable. You cannot create a `FechaReserva` with a past date — the constructor rejects it.

### The Dependency Rule

Every dependency points inward. Infrastructure depends on Application, Application depends on Domain. The Domain depends on nothing.

```
Infrastructure → Application → Domain
```

This means your business logic is testable in isolation, readable without framework knowledge, and portable to a different delivery mechanism (CLI, queue, gRPC) with zero domain changes.

---

## Key Design Decisions

### UUID Primary Keys

Both `users` and `reservas` use UUIDs instead of auto-increment integers. This means IDs can be generated at the application level (inside the domain) without a database round-trip, and they are safe to expose in URLs.

### Value Objects over Primitives

Instead of passing raw strings and integers, the domain works with typed objects:

```php
// Without Value Objects (fragile)
public function crear(string $usuarioId, string $fecha, string $estado) {}

// With Value Objects (safe)
public function crear(UsuarioId $usuarioId, FechaReserva $fecha) {}
```

The type system enforces invariants before the object even reaches the repository.

### Factory Methods on the Entity

`Reserva` has two named constructors: `crear()` (new reservation, always starts as `pendiente`) and `reconstituir()` (rebuilds from persistence). The constructor is private. This prevents any code outside the entity from creating a `Reserva` in an inconsistent state.

### One Use Case, One Class

Each operation is a single class with a single `execute()` method. This makes the codebase easy to navigate — if something is wrong with how a reservation is cancelled, you open `CancelarReserva.php` and you find everything there.

---

## Getting Started

### Requirements

- PHP 8.3+
- PostgreSQL 16
- Composer
- Laravel Herd (or `php artisan serve`)

### Setup

```bash
# 1. Install dependencies
composer install

# 2. Copy environment file
cp .env.example .env

# 3. Configure your database in .env
DB_CONNECTION=pgsql
DB_DATABASE=reservas_app
DB_USERNAME=postgres
DB_PASSWORD=your_password

# 4. Generate app key
php artisan key:generate

# 5. Run migrations
php artisan migrate

# 6. Start the server
php artisan serve
```

### Example Usage

**Register a user:**
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"John","email":"john@example.com","password":"secret123","password_confirmation":"secret123"}'
```

**Create a reservation:**
```bash
curl -X POST http://localhost:8000/api/reservas \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"fecha":"2026-08-01 10:00","descripcion":"Meeting room A"}'
```

**Confirm a reservation:**
```bash
curl -X PATCH http://localhost:8000/api/reservas/{id}/confirmar \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## Business Rules Enforced by the Domain

| Rule | Where it lives |
|---|---|
| Reservations cannot be created in the past | `FechaReserva` constructor |
| Status must be one of: pendiente, confirmada, cancelada | `EstadoReserva` constructor |
| A cancelled reservation cannot be confirmed or re-cancelled | `Reserva::confirmar()` / `Reserva::cancelar()` |
| IDs must be valid UUIDs | `ReservaId` / `UsuarioId` constructors |

None of these rules rely on the database or the HTTP layer. They are enforced the moment the domain objects are created or mutated.

---

## Why This Matters

Most Laravel tutorials teach you to build fast. DDD teaches you to build things that survive growth.

This project is a starting point — the same patterns apply whether you later add a `Disponibilidad` bounded context, introduce domain events, or split into microservices. The core concepts remain the same: keep business logic in the domain, keep the domain free of infrastructure concerns.
