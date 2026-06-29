# Ticket Tiers API

A CRUD API slice for event ticket tiers, built as a demonstration of clean Laravel patterns.

## Architecture

```
routes/api.php                    →  API routes (auth:sanctum)
app/Http/Controllers/Api/
  TicketTierController.php        →  --api resource controller (index, store, show, update, destroy, publish)
app/Data/TicketTier/
  CreateTicketTierData.php        →  Input + validation for creation
  UpdateTicketTierData.php        →  Input + validation for updates (nullable fields)
app/Actions/TicketTier/
  CreateTicketTierAction.php      →  Write logic: create
  UpdateTicketTierAction.php      →  Write logic: update
  DeleteTicketTierAction.php      →  Write logic: soft delete
  PublishTicketTierAction.php     →  Write logic: set is_published = true
app/Models/
  TicketTier.php                  →  Eloquent model (soft deletes, scopes, casts)
  Event.php                       →  Minimal event model
app/Policies/
  TicketTierPolicy.php            →  Authorization (spatie/laravel-permission)
app/Queries/
  TicketTierQuery.php             →  Spatie Query Builder (filter, sort, include, paginate)
app/Http/Resources/
  TicketTierResource.php          →  API resource with whenHas / whenLoaded
  ApiResource.php                 →  Consistent response envelope { message, data }
database/migrations/
  2026_06_29_191307_create_ticket_tiers_table.php
database/seeders/
  RolePermissionSeeder.php        →  Seeds permissions and admin role
lang/en/
  ticket_tiers.php                →  Localized messages
  api.php                         →  Generic API messages
```

## Setup

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=Database\\Seeders\\RolePermissionSeeder
php artisan test
```

## Endpoints

| Method | URI | Action |
|--------|-----|--------|
| GET | `/api/ticket-tiers` | Index (paginated, filterable, sortable) |
| POST | `/api/ticket-tiers` | Store |
| GET | `/api/ticket-tiers/{id}` | Show |
| PUT | `/api/ticket-tiers/{id}` | Update |
| DELETE | `/api/ticket-tiers/{id}` | Soft delete |
| POST | `/api/ticket-tiers/{id}/publish` | Publish |

All endpoints require `auth:sanctum`. The user must hold the relevant permission (`ticket_tiers.view`, `.create`, `.update`, `.delete`, `.publish`).

## Query Builder

- **Filters**: `event_id` (exact), `channel` (callback → `availableOnChannel`), `active` (scope)
- **Sorts**: `name`, `price`, `created_at` (default: `-created_at`)
- **Includes**: `event`
- **Pagination**: `?per_page=15` (default: 15)

## Assumptions

These reasonable assumptions were made where the spec was ambiguous:

| Ambiguity | Assumption |
|-----------|------------|
| `sales_channels` allowed values | `['web', 'box_office', 'mobile']` |
| Permission names | `ticket_tiers.view`, `.create`, `.update`, `.delete`, `.publish` |
| `event_id` mutable on update? | No — excluded from `UpdateTicketTierData`; immutable after creation |
| Decimal precision | `decimal(10, 2)` — standard for currency |
| Default sort | Descending `created_at` (`latest()` semantics) |
| `per_page` default | 15 |
| Auth guard | `auth:sanctum` (Laravel Sanctum) |
| `Optional` vs nullable in Data | Used nullable (`?type $prop = null`) instead of Spatie's `Optional` type — functionally equivalent, more familiar, avoids wrapping every access in `->has()` checks |
