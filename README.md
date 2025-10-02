# Library API

RESTful API for library management built with Symfony and API Platform. Manage books, authors, publishers, categories, and reviews with JWT authentication.

## Requirements

- PHP 8.2 or higher
- Composer
- PostgreSQL
- Node.js and npm

## Installation

1. **Clone the repository**
```bash
git clone <your-repo-url>
cd Library-api
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install JavaScript dependencies**
```bash
npm install
```

4. **Configure environment variables**
```bash
cp .env .env.local
```
Edit `.env.local` and configure your database:
```
DATABASE_URL="postgresql://username:password@127.0.0.1:5432/library_db?serverVersion=16&charset=utf8"
```

5. **Generate JWT keys**
```bash
php bin/console lexik:jwt:generate-keypair
```

6. **Create database and run migrations**
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

7. **Load fixtures (optional)**
```bash
php bin/console doctrine:fixtures:load
```

## Running the project

1. **Start the Symfony server**
```bash
symfony server:start
```
Or use PHP built-in server:
```bash
php -S 127.0.0.1:8000 -t public
```

2. **Build frontend assets**

For development:
```bash
npm run dev
```

For production:
```bash
npm run build
```

Watch for changes:
```bash
npm run watch
```

## API Documentation

Once the server is running, access the API documentation at:
- API Platform interface: `http://localhost:8000/api`

## Authentication

The API uses JWT authentication. To get a token:

```bash
POST /api/login_check
Content-Type: application/json

{
  "username": "your-email@example.com",
  "password": "your-password"
}
```

Use the returned token in subsequent requests:
```
Authorization: Bearer <your-token>
```

## Main Endpoints

- `/api/books` - Books management
- `/api/authors` - Authors management
- `/api/publishers` - Publishers management
- `/api/categories` - Categories management
- `/api/reviews` - Reviews management
- `/api/users` - Users management

## License

Proprietary
