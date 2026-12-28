# Complaint Management System

A full-stack web application for managing customer complaints and coordinating their resolution. Built with Laravel, the application provides a structured workflow for users, administrators, and sub-administrators.

## Features

- User registration, login, logout, and profile management
- Complaint submission with a title, description, category, and optional image attachment
- Personal complaint history and status tracking
- Administrative dashboard with complaint and assignment counts
- Sub-administrator creation, management, and complaint assignment
- Pending and closed complaint views, administrative responses, and complaint resolution
- Password updates and profile avatars

## Complaint workflow

1. A registered user submits a complaint.
2. An administrator reviews the pending complaint and may assign it to a sub-administrator.
3. The assigned complaint can be reviewed through the administrative interface.
4. An administrative response is recorded and the complaint is closed.
5. Users can review their complaint history.

## Technology stack

| Layer          | Technology                             |
| -------------- | -------------------------------------- |
| Backend        | PHP 8.2+, Laravel 12                   |
| Frontend       | Blade, Tailwind CSS 4, Vite            |
| Database       | SQLite (default), Laravel Eloquent ORM |
| Authentication | Laravel session-based authentication   |
| File storage   | Laravel filesystem                     |

## Project structure

```text
app/Http/Controllers/    Application and complaint workflows
app/Models/              User and Complaint models
database/migrations/     Database schema and relationships
database/seeders/        Initial data
resources/views/         Blade pages and components
routes/web.php           Web routes
tests/                   Test scaffold
```

## Getting started

**Prerequisites:** PHP 8.2 or later, Composer, Node.js, and npm.

```bash
git clone https://github.com/tanule7/Complaint-System.git
cd Complaint-System

composer install
npm install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Open http://localhost:8000. The example environment uses SQLite; adjust the database configuration in `.env` if you prefer another supported database.

The repository also includes a database seeder for initial account data. Review its demo credentials before running `php artisan db:seed`. Never reuse demo credentials in a deployed application.

## Engineering notes

The project demonstrates MVC architecture, relational database design, form validation, session authentication, Eloquent relationships, file uploads, and multi-role application workflows.

This is a portfolio project, not a production-ready service. Explicit server-side role and complaint-ownership authorization, stronger input constraints, and comprehensive feature tests should be added before deployment with real user data.
