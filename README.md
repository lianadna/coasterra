# Coasterra

**Coasterra** is an environmental platform designed to showcase sustainability initiatives, environmental programs, and community-driven activities. It provides information about projects, publications, camping programs, volunteer opportunities, and donation campaigns through a public-facing website and an integrated administration dashboard.

Built with Laravel, Coasterra allows administrators to manage website content and operational data through a centralized interface.

## Features

### Public Website
- **Homepage** — Dynamic landing page featuring achievements, sliders, services, projects, testimonials, and partners.
- **About & Services** — Information about the organization and its environmental initiatives.
- **Projects & Publications** — Showcase environmental projects and related publications.
- **Camping Programs** — Display camping activities, program details, and related updates.
- **Volunteer Programs** — Present volunteer opportunities and community activities.
- **Events** — Display upcoming events and their associated organizers.
- **Blog** — Publish articles, manage categories, and support visitor comments.
- **Donation System** — Support donations for camping programs, including donation tracking and confirmation pages.
- **Contact & Newsletter** — Receive visitor inquiries and newsletter subscriptions.

### Administration Dashboard
- Manage website content, including sliders, achievements, services, projects, publications, and testimonials.
- Manage blogs, categories, comments, and subscribers.
- Manage camping programs, updates, events, and organizers.
- Manage donations, donors, and payment records.
- Manage products and product categories.
- Manage assessment criteria, assessment sites, and mangrove sites.
- Manage users, roles, and permissions.
- Manage website settings and contact submissions.

### Access Control
- Role-based access control powered by Spatie Laravel Permission.
- Admin and Editor roles with different permission levels.
- Authentication-protected dashboard and administration routes.

## Tech Stack

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Backend programming language |
| Laravel 12 | Web application framework |
| MySQL | Relational database |
| Blade | Server-side templating |
| Tailwind CSS 4 | Styling |
| Vite 6 | Frontend asset bundling |
| JavaScript | Client-side interactions |
| Spatie Laravel Permission | Role and permission management |
| Composer | PHP dependency management |
| NPM | JavaScript dependency management |

## Requirements

Before installing the project, make sure you have:

- PHP 8.2 or higher
- Composer
- MySQL 8.0+ or a compatible MySQL/MariaDB server
- Node.js 18 or higher
- NPM
- Git

The PHP installation must also include the extensions required by Laravel and the project's Composer dependencies.

## Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/lianadna/coasterra.git
cd coasterra
```

### 2. Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

### 3. Configure Environment

Create your local environment file:

```bash
cp .env.example .env
```

Configure the application and database settings in `.env`:

```env
APP_NAME=Coasterra
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coasterra
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=database
```

Update the database credentials according to your local MySQL configuration.

Generate the application key:

```bash
php artisan key:generate
```

### 4. Set Up the Database

Create a MySQL database named `coasterra`.

Run the database migrations:

```bash
php artisan migrate
```

If a database backup is provided, import the SQL file into the `coasterra` database before running the application.

For an existing database, make sure all migrations included in the repository have been applied.

**Important:** Do not use `php artisan migrate:fresh` on a database containing existing data, as it drops all tables before recreating them.

### 5. Seed Initial Data (Optional)

The project includes database seeders for initial administrator data, roles and permissions, and website content.

```bash
php artisan db:seed
```

Only run the seeders when setting up a fresh database or when you understand the data changes they will make.

### 6. Build Frontend Assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 7. Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

Open the application at:

```text
http://127.0.0.1:8000
```

## Development Commands

| Command | Description |
|---|---|
| `php artisan serve` | Start the Laravel development server |
| `php artisan migrate` | Run pending database migrations |
| `php artisan migrate:status` | Check migration status |
| `php artisan db:show` | Display database connection information |
| `php artisan optimize:clear` | Clear Laravel caches |
| `php artisan route:list` | Display registered application routes |
| `npm run dev` | Start the Vite development server |
| `npm run build` | Build production frontend assets |
| `composer dump-autoload` | Regenerate Composer autoload files |

## Project Structure

```text
coasterra/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Admin/
│   │       ├── Auth/
│   │       └── ...
│   ├── Mail/
│   ├── Models/
│   ├── Providers/
│   └── Support/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── public/
│   └── assets/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── storage/
├── tests/
├── composer.json
├── package.json
└── vite.config.js
```

## Security Notes

- Keep `.env` out of version control.
- Never expose application keys, database credentials, or mail credentials.
- Set `APP_DEBUG=false` in production.
- Use HTTPS for production deployments.
- Configure appropriate file permissions for `storage/` and `bootstrap/cache/`.
- Use secure and properly configured credentials for administrator accounts.

## Deployment

Before deploying to a production server:

1. Configure production environment variables.
2. Set `APP_ENV=production` and `APP_DEBUG=false`.
3. Configure the production database.
4. Install dependencies:

   ```bash
   composer install --no-dev --optimize-autoloader
   npm install
   npm run build
   ```

5. Run database migrations:

   ```bash
   php artisan migrate --force
   ```

6. Create the public storage symbolic link if required:

   ```bash
   php artisan storage:link
   ```

7. Clear and rebuild Laravel caches:

   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

8. Configure the web server document root to point to the project's `public/` directory.
