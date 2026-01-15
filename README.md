# Tocaan Order Management API

A comprehensive Laravel-based RESTful API for managing orders and payments with extensible payment gateway support.

## 📋 Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [API Endpoints](#api-endpoints)
- [Payment Gateway Extensibility](#payment-gateway-extensibility)
- [Testing](#testing)
- [Architecture](#architecture)
- [Design Patterns](#design-patterns)

## ✨ Features

- **Authentication**: JWT-based authentication system
- **Order Management**: Full CRUD operations for orders with status management
- **Payment Processing**: Multi-gateway payment processing with Strategy pattern
- **Extensible Gateways**: Easy to add new payment gateways without modifying existing code
- **Business Rules**: Enforced validation (e.g., orders with payments cannot be deleted)
- **Localization**: Support for Arabic and English error/success messages
- **Comprehensive Testing**: 69+ test cases covering all features
- **PSR-12 Pre-Commit Validation**: Automatic code quality checks before commits

## 📦 Requirements

- PHP >= 8.2
- Composer
- MySQL 5.7+ or MariaDB 10.3+
- Laravel 10.x
- JWT Auth (tymon/jwt-auth) (small for this task only )

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd tocaan-order-management-api
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Generate JWT secret:

```bash
php artisan jwt:secret
```

### 4. Database Setup

Update your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tocaan_order_management
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:

```bash
php artisan migrate
```

Seed payment gateways:

```bash
php artisan db:seed --class=PaymentGatewaySeeder
```

### 5. Start the Server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## ⚙️ Configuration

### JWT Configuration

JWT settings are in `config/jwt.php`. Default TTL is 60 minutes.

### Payment Gateway Configuration

Payment gateways are configured in the database. Use the seeder or add them manually:

```php
PaymentGateway::create([
    'name' => 'Stripe',
    'class_name' => \App\PaymentGateways\Gateways\StripeGateway::class,
    'is_active' => true,
    'config' => [
        'secret_key' => env('STRIPE_SECRET_KEY'),
        'publishable_key' => env('STRIPE_PUBLISHABLE_KEY'),
    ],
    'description' => 'Stripe payment gateway',
]);
```


#### List Payments
```http
GET /api/payments?page=1&per_page=15
Authorization: Bearer {token}
```

#### Process Payment
```http
POST /api/payments
Authorization: Bearer {token}
Content-Type: application/json

{
    "order_id": 1,
    "payment_gateway_id": 1,
    "payment_method": "paypal"
}
```

**Note**: Payment amount is automatically taken from the order's total_amount.

#### Get Payment
```http
GET /api/payments/{id}
Authorization: Bearer {token}
```

#### Get Payments by Order
```http
GET /api/orders/{orderId}/payments
Authorization: Bearer {token}
```

## 🔌 Payment Gateway Extensibility

The payment gateway system is designed for easy extensibility using the **Strategy Pattern** and **Factory Pattern**.

### How to Add a New Payment Gateway

#### Step 1: Create the Gateway Class

Create a new file in `app/PaymentGateways/Gateways/`:

```php
<?php

namespace App\PaymentGateways\Gateways;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\PaymentGateways\Interfaces\PaymentGatewayInterface;

class StripeGateway implements PaymentGatewayInterface
{
    public function __construct(private array $config = [])
    {
    }

    public function processPayment(array $data): Payment
    {
        $payment = new Payment();
        $payment->payment_id = $data['payment_id'] ?? 'STRIPE_' . uniqid();
        $payment->order_id = $data['order_id'];
        $payment->payment_gateway_id = $data['payment_gateway_id'];
        $payment->payment_method = $data['payment_method'] ?? 'stripe';
        $payment->amount = $data['amount'];

        // Call Stripe API here
        $success = $this->callStripeAPI($data);

        $payment->status = $success 
            ? PaymentStatus::SUCCESSFUL 
            : PaymentStatus::FAILED;
        
        $payment->metadata = [
            'gateway' => 'stripe',
            'stripe_charge_id' => 'ch_' . uniqid(),
        ];

        return $payment;
    }

    public function getName(): string
    {
        return 'Stripe';
    }

    public function isAvailable(): bool
    {
        return !empty($this->config['secret_key'] ?? null);
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    private function callStripeAPI(array $data): bool
    {
        // Implement Stripe API call
        return true;
    }
}
```

#### Step 2: Add to Database

Add the gateway to the database via seeder or migration:

```php
// In database/seeders/PaymentGatewaySeeder.php
[
    'name' => 'Stripe',
    'class_name' => \App\PaymentGateways\Gateways\StripeGateway::class,
    'is_active' => true,
    'config' => [
        'secret_key' => env('STRIPE_SECRET_KEY'),
        'publishable_key' => env('STRIPE_PUBLISHABLE_KEY'),
    ],
    'description' => 'Stripe payment gateway',
],
```

Then run:

```bash
php artisan db:seed --class=PaymentGatewaySeeder
```

#### Step 3: That's It!

The gateway is now available for use. No changes needed in:
- Controllers
- Services
- Routes
- Other existing code

### Gateway Interface

All gateways must implement `PaymentGatewayInterface`:

```php
interface PaymentGatewayInterface
{
    public function processPayment(array $data): Payment;
    public function getName(): string;
    public function isAvailable(): bool;
    public function getConfig(): array;
}
```

### How It Works

1. **Factory Pattern**: `PaymentGatewayFactory` dynamically instantiates gateways from database `class_name`
2. **Strategy Pattern**: `PaymentService` uses the interface, not specific implementations
3. **Open/Closed Principle**: Open for extension, closed for modification

### Benefits

- ✅ **Zero Code Changes**: Add new gateways without touching existing code
- ✅ **Type Safety**: Interface ensures all gateways implement required methods
- ✅ **Database-Driven**: Enable/disable gateways without code deployment
- ✅ **Encrypted Config**: Sensitive API keys are encrypted in database

## 🧪 Testing

### Run All Tests

```bash
php artisan test
```

### Run Specific Test Suites

```bash
# Feature tests only
php artisan test --testsuite=Feature

# Unit tests only
php artisan test --testsuite=Unit

# Payment gateway tests
php artisan test --filter PaymentGateway
```

### Test Coverage

Generate coverage report (requires Xdebug or PCOV):

```bash
vendor/bin/phpunit --coverage-html coverage
```

Open `coverage/index.html` in your browser.

### Test Statistics

- **Total Tests**: 69+
- **Feature Tests**: 32 (API endpoints)
- **Unit Tests**: 37 (Services, Models, Gateways)
- **Payment Gateway Tests**: 8 (PayPal, CreditCard)


##  Architecture

### Design Patterns Used

1. **Repository Pattern**: Data access abstraction
2. **Service Layer Pattern**: Business logic separation
3. **Strategy Pattern**: Payment gateway implementations
4. **Factory Pattern**: Dynamic gateway instantiation
5. **Observer Pattern**: Order events (total calculation)
6. **Dependency Injection**: Loose coupling



### Code Quality

- ✅ **PSR-12**: Code follows PSR-12 standards
- ✅ **Pre-Commit Hook**: Automatic PSR-12 validation before commits
- ✅ **DRY**: No code duplication
- ✅ **SOLID**: Principles applied throughout
- ✅ **Type Hints**: Full type declarations
- ✅ **Documentation**: PHPDoc comments

### PSR-12 Pre-Commit Validation

This project includes a **pre-commit Git hook** that automatically validates PSR-12 compliance before allowing commits. This ensures code quality and consistency across the codebase.

**How it works:**
- The hook runs `Laravel Pint` in test mode on staged PHP files
- If PSR-12 violations are found, the commit is **blocked**
- You must fix violations before committing
- No violations are allowed when pushing to the repository

**Setup (one-time):**
```bash
# Make the hook executable (Git Bash)
chmod +x .git/hooks/pre-commit
```

**Manual commands:**
```bash
# Check PSR-12 compliance
vendor/bin/pint --test

# Auto-fix violations
vendor/bin/pint
```

**Configuration:**
- PSR-12 preset configured in `pint.json`
- Hook located at `.git/hooks/pre-commit`

##  Additional Notes

### Business Rules

1. **Orders with payments cannot be updated or deleted**
2. **Payments can only be processed for confirmed orders**
3. **Orders cannot be paid twice (if successful payment exists)**
4. **Order total is automatically calculated from items**

### Localization

Error and success messages support Arabic and English:
- `lang/en/errors.php`
- `lang/ar/errors.php`
- `lang/en/messages.php`
- `lang/ar/messages.php`

##  API Documentation

For detailed API documentation, see:
- [Postman Collection](Tocaan Order Management API.postman_collection.json) - Import into Postman


## 🤝 Contributing

1. **Follow PSR-12 coding standards** - Pre-commit hook automatically validates this
2. **Write tests for new features** - Maintain test coverage
3. **Ensure all tests pass** - Run `php artisan test` before pushing
4. **Pre-commit validation** - The Git hook will block commits with PSR-12 violations

**Note**: The pre-commit hook ensures no PSR-12 violations are allowed when pushing. If violations are found, fix them using `vendor/bin/pint` before committing.


