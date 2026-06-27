# Tocaan Orders API

A production-ready RESTful API for Order and Payment Management built with Laravel. This project follows clean code principles, SOLID guidelines, and uses the Strategy Pattern for scalable payment gateway integration.

## Architecture & Design Patterns

- **Service Layer Pattern**: Business logic is encapsulated in `OrderService` and `PaymentService`.
- **Strategy Pattern**: Payment processing is handled via `PaymentGatewayInterface` and dynamically resolved using `PaymentGatewayFactory`.
- **Data Transfer Objects (DTOs)**: Used to strongly type data moving from Controllers to Services.
- **Enums**: Used for `OrderStatus` and `PaymentStatus`.
- **API Resources**: Ensure consistent JSON responses.
- **Centralized Exception Handling**: Provides uniform API error formats.
- **JWT Authentication**: Secure stateless authentication using `php-open-source-saver/jwt-auth`.

## Installation

1. Clone the repository and install dependencies:
   ```bash
   composer install
   ```

2. Configure environment variables:
   ```bash
   cp .env.example .env
   ```
   Update `.env` with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tocaan_orders_api
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Generate application key and JWT secret:
   ```bash
   php artisan key:generate
   php artisan jwt:secret
   ```

4. Run database migrations:
   ```bash
   php artisan migrate
   ```

5. Start the local server:
   ```bash
   php artisan serve
   ```

## Folder Structure (App/ Modules)

- `Http/Controllers`: Route handlers
- `Http/Requests`: Form validation classes
- `Http/Resources`: API Response transformers
- `Models`: Eloquent ORM models
- `Services`: Business logic
- `PaymentGateways`:
  - `Contracts`: Interfaces (`PaymentGatewayInterface`)
  - `Strategies`: Concrete gateway implementations (`PaypalGateway`, `CreditCardGateway`)
  - `Factory`: Gateway resolver (`PaymentGatewayFactory`)
- `DTO`: Data Transfer Objects
- `Enums`: Typed enums (`OrderStatus`, `PaymentStatus`)
- `Traits`: Shared traits (`ApiResponseTrait`)

## How to Add a New Payment Gateway

1. Create a new strategy class in `app/PaymentGateways/Strategies/` that implements `App\Contracts\PaymentGatewayInterface`.
2. Implement the `process()` and `getName()` methods.
3. Register the new gateway in `app/PaymentGateways/Factory/PaymentGatewayFactory.php` within the `resolve()` method's `match` statement.
4. The new gateway is now instantly available via the API without altering any core business logic.

## Testing

Run the automated test suite:
```bash
php artisan test
```

## Assumptions

- Mock payment gateways simulate a processing success rate. Real integrations would require external HTTP clients (e.g., Guzzle) and API keys stored in `.env`.
- Order calculation assumes integer quantities and numeric prices. Subtotals and totals are strictly calculated server-side, ignoring client totals.
- No frontend views are required (API-first).

