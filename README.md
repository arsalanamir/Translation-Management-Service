Translation Management Service – Laravel Code Test:
    This project implements a Translation Management Service in Laravel.
    It supports storing translations in multiple languages with contextual tags, exposing an API for CRUD, search, and JSON export.
    The service is built with PSR-12 coding standards, SOLID design principles, and optimized for scalability and performance.

Features:
    Store translations for multiple locales (en, fr, es, etc.).
    Add contextual tags (web, mobile, desktop).
    CRUD operations via REST API.
    Search translations by key, value, locale, or tags.
    Export translations in JSON for frontend frameworks (Vue.js, React, etc.).
    Token-based authentication to secure API endpoints.
    Seeder to populate DB with 100k+ records for scalability testing.
    Optimized queries with indexes and streamed JSON export (<500ms).
    Fully PSR-12 compliant and follows SOLID principles.


Tech Stack:
    Laravel 12+
    MySQL 
    PHP 8.2.28
    Postman for API testing


Project Structure:
    app/
    ├── Http/Controllers/Api/TranslationController.php   # API endpoints
    ├── Http/Middleware/ApiTokenAuth.php                 # Token authentication
    ├── Models/Translation.php, Locale.php, Tag.php      # Eloquent models
    ├── Repositories/                                    # Repository pattern
    ├── Services/TranslationService.php                  # Business logic
    └── Console/Commands/CreateApiToken.php              # Token creation command

    database/
    ├── factories/TranslationFactory.php
    ├── seeders/TranslationSeeder.php
    └── migrations/*                                     # Schema migrations

    routes/
    └── api.php                                          # API routes


Installation
    Clone the repository:
        git clone <repo-url>
        cd translation-service

    Install dependencies:
        composer install

    Configure .env file:
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=translation_db
        DB_USERNAME=root
        DB_PASSWORD=

    Run migrations:
        php artisan migrate

    Seed database with 100k records:
        php artisan db:seed --class=TranslationSeeder


Authentication (Token-based)
    Create a user:
        php artisan tinker
    >>> \App\Models\User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password123')
    ]);

    Generate API token:
        php artisan api-token:create 1 "dev-token" --expires=30

    You’ll receive a plain token like:
        Token created: AbCdEf123456...

API Endpoints
    Base URL: http://127.0.0.1:8000/api

    | Method | Endpoint                    | Description                                 |
    | ------ | --------------------------- | ------------------------------------------- |
    | POST   | `/translations`             | Create translation                          |
    | GET    | `/translations`             | List all translations (paginated)           |
    | GET    | `/translations/{id}`        | Get single translation                      |
    | PUT    | `/translations/{id}`        | Update translation                          |
    | DELETE | `/translations/{id}`        | Delete translation                          |
    | GET    | `/translations?key=welcome` | Search by key/value/locale/tag              |
    | GET    | `/translations/export/json` | Export all translations (grouped by locale) |

Design Choices
    PSR-12: Code formatted with braces on new lines, 4-space indentation, etc.
    SOLID:
        Single Responsibility → Controllers thin, logic in Services.
        Dependency Inversion → Repositories bound via interfaces.
    Security: Hashed API tokens, expiration supported.
    Scalability: Normalized schema (translations, locales, tags, pivot), bulk inserts, streaming exports.

