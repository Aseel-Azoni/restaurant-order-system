# Admin Service (Sakura House)

Admin Service of the **Restaurant Order System** (CS383 project, Laravel microservices).
It handles authentication, users and roles, the menu (categories and menu items) and the Admin dashboard.
It issues the Sanctum Bearer tokens that the Order, Reservation and Billing services verify.

| Item | Value |
|---|---|
| Framework | Laravel 10, Sanctum, Blade + Bootstrap |
| Port | 8001 (web and API) |
| Token-verification instance | 8011 (see "Running") |
| Database | `admin_db` (MySQL) |
| Languages | English and Arabic (RTL) |

## Requirements
PHP 8.1+, Composer, MySQL, Node.js + npm.

## Setup
```bash
cd admin-service
composer install
copy .env.example .env        # Windows (use cp on Linux/macOS)
php artisan key:generate
```

Edit `.env`:
```
DB_DATABASE=admin_db
DB_USERNAME=...
DB_PASSWORD=...

ORDER_SERVICE_URL=http://<order-service-ip>:8002
RESERVATION_SERVICE_URL=http://<reservation-service-ip>:8003
BILLING_SERVICE_URL=http://<billing-service-ip>:8004
DASHBOARD_USE_MOCK=false
```
Use the real IP address of each laptop, not `localhost`. Never commit `.env`.

Create the database `admin_db`, then:
```bash
php artisan migrate --seed
npm install
npm run build
```

## Running
Start two instances (`php artisan serve` handles one request at a time, so the second instance answers the token checks of the other services):
```bash
php artisan serve --host=0.0.0.0 --port=8001
php artisan serve --host=0.0.0.0 --port=8011
```
Other services set `ADMIN_SERVICE_URL=http://<admin-ip>:8011` in their `.env`.
Windows: set the network to Private and allow ports 8001-8004 and 8011 in the firewall.

## Demo users (seeded, for testing only)
| Role | Email | Password |
|---|---|---|
| admin | admin@example.com | password123 |
| waiter | waiter@example.com | password123 |
| chef | chef@example.com | password123 |
| cashier | cashier@example.com | password123 |

The seeders also create 5 categories and 21 menu items (English and Arabic names).

## Web pages (admin only)
| Page | Path |
|---|---|
| Dashboard (stats from the 3 other services) | `/home` |
| Categories | `/categories` |
| Menu items | `/menu-items` |
| Users | `/users` |
| Tables (stored in Order Service) | `/tables` |
| Rooms (stored in Reservation Service) | `/rooms` |
| SOAP vs REST demonstration | `/web-services` |

## API
| Method | Endpoint | Access | Purpose |
|---|---|---|---|
| POST | `/api/login` | public | Returns a Bearer token and the user's role |
| POST | `/api/logout` | signed in | Revokes the current token |
| GET | `/api/me` | signed in | User id, name, email, role (used by other services to verify tokens) |
| GET | `/api/menu-items` | all roles | Menu list (`?available=1`) |
| GET | `/api/menu-items/{id}` | all roles | One menu item |
| GET | `/api/stats` | admin | Admin statistics |

Send `Accept: application/json` and `Authorization: Bearer <token>`.
No token returns 401, a role without permission returns 403.

Quick test:
```bash
curl -X POST http://<admin-ip>:8001/api/login -H "Accept: application/json" -H "Content-Type: application/json" -d '{"email":"admin@example.com","password":"password123"}'
```

## Communication with other services
- Calls received: `GET /api/me` from all services (token check); menu endpoints from the Order Service.
- Calls made: `GET /api/stats` on the Order, Reservation and Billing services (dashboard); `/api/tables` (Order) and `/api/rooms` (Reservation) for the Tables and Rooms screens; `POST /api/soap/orders` (Order) for the SOAP demonstration.
- If a service is down, the page shows a clear message instead of an error.

## Roles and access
| Role | Admin Service |
|---|---|
| admin | Full access to all pages and the API |
| waiter, chef, cashier | Log in and read the menu through the API; the admin pages return 403 |

## Project structure (main parts)
```
app/Http/Controllers      web controllers (categories, menu items, users, tables, rooms, web services)
app/Http/Controllers/Api  AuthController, MenuItemApiController, StatsController
app/Http/Middleware       CheckRole (role middleware), SetLocale
app/Http/Requests         Form Requests (validation)
app/Services              API clients for the Order and Reservation services, dashboard data
database/migrations       roles, users, categories, menu_items, tokens
database/seeders          roles, users, menu
lang/en, lang/ar          translations
resources/views           Blade views (layouts, dashboard, CRUD pages, web-services)
routes/web.php, api.php   routes
```

## Troubleshooting
- **Order/Reservation/Billing unavailable on the dashboard:** check the three `*_SERVICE_URL` values, that the other services are running, and `php artisan config:clear`.
- **Other services get 401:** their `ADMIN_SERVICE_URL` must point to the 8011 instance, and the Admin Service must be running.
- **Page cannot be reached from another laptop:** start with `--host=0.0.0.0`, set the network to Private and add the firewall rule.
