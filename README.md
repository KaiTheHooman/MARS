# MAJRA_ARCHERY

A Laravel-based Archery Management System.

This guide explains how to clone, configure, install dependencies, and run the MAJRA_ARCHERY system on a local Windows machine.

## 1. Requirements

Make sure the following software is installed:

- PHP (compatible with the project's Laravel version)
- Composer
- Node.js and npm
- Git
- XAMPP
- Visual Studio Code (recommended)

## 2. Clone the Repository

Open VS Code and launch the PowerShell terminal.

Navigate to your preferred project directory:

```powershell
cd C:\Users\YourName\Desktop
```

Clone the repository:

```powershell
git clone https://github.com/USERNAME/majra_archery.git
```

Navigate into the project folder:

```powershell
cd majra_archery
```

Make sure you are inside the Laravel project root directory, where `artisan` and `composer.json` are located.

## 3. Install PHP Dependencies

Run the following command:

```powershell
composer install
```

This installs the PHP dependencies specified in `composer.json` and `composer.lock`.

It will also generate the `vendor` directory required by Laravel.

## 4. Install JavaScript Dependencies

Run:

```powershell
npm.cmd install
```

**Important:** Use `npm.cmd` instead of `npm` when using Windows PowerShell if script execution restrictions prevent npm from running.

This installs the JavaScript dependencies specified in `package.json` and generates the `node_modules` directory.

## 5. Configure Environment Variables

Create your local environment configuration file:

```powershell
Copy-Item .env.example .env
```

If a `.env` file already exists, do not overwrite it.

Open `.env` in Visual Studio Code.

Configure the database connection according to your local XAMPP MySQL configuration.

Example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=majra_archery
DB_USERNAME=root
DB_PASSWORD=
```

**Note:**
- Make sure Apache and MySQL are running in XAMPP.
- Create an empty database named `majra_archery` using phpMyAdmin.
- Adjust the username, password, and port if your local MySQL configuration differs.

## 6. Generate Laravel Application Key

Run:

```powershell
php artisan key:generate
```

This generates a unique application encryption key in your local `.env` file.

## 7. Run Database Migrations

To create the database tables, execute:

```powershell
php artisan migrate
```

Laravel will automatically create the database structure based on the migration files included in the repository.

You do not need to manually create the tables.

### Database Seeders (If Applicable)

If the project includes database seeders, execute:

```powershell
php artisan db:seed
```

Alternatively, migrations and seeders can be executed together on a fresh database:

```powershell
php artisan migrate --seed
```

Seeders populate the database with predefined initial records.

**Important:** Migrations recreate the database structure, but they do not automatically transfer existing records from another developer's local database.

## 8. Create Storage Symbolic Link

Run:

```powershell
php artisan storage:link
```

This creates the symbolic link required for Laravel's public storage functionality, if used by the application.

## 9. Build Frontend Assets

Run:

```powershell
npm.cmd run build
```

This compiles the frontend assets using Vite.

## 10. Start the Laravel Application

Start the Laravel development server:

```powershell
php artisan serve
```

Open your browser and visit:

http://127.0.0.1:8000

The MAJRA_ARCHERY system should now be accessible locally.

---

# Complete Installation Commands

For convenience, the following is the complete installation sequence.

Execute these commands inside the project directory.

```powershell
# 1. Clone repository
git clone https://github.com/USERNAME/majra_archery.git

# 2. Enter project directory
cd majra_archery

# 3. Install PHP dependencies
composer install

# 4. Install JavaScript dependencies
npm.cmd install

# 5. Create environment file
Copy-Item .env.example .env

# 6. Generate application key
php artisan key:generate

# 7. Run database migrations
php artisan migrate

# 8. Run database seeders (if applicable)
php artisan db:seed

# 9. Create storage symbolic link
php artisan storage:link

# 10. Build frontend assets
npm.cmd run build

# 11. Start Laravel server
php artisan serve
```

**Before running migrations:** Make sure the MySQL database has been created and the `.env` database configuration is correct.

If the project does not contain seeders, skip step 8.

---

# Troubleshooting

## 1. Missing vendor/autoload.php

Error:

```text
Failed opening required 'vendor/autoload.php'
```

Solution:

```powershell
composer install
```

## 2. npm.ps1 Cannot Be Loaded

Error:

```text
npm.ps1 cannot be loaded because running scripts is disabled on this system.
```

Solution:

Use:

```powershell
npm.cmd install
```

Instead of:

```powershell
npm install
```

## 3. Database Connection Error

Check the following:

- MySQL is running in XAMPP.
- The database exists in phpMyAdmin.
- Database name in `.env` is correct.
- Database username and password are correct.
- MySQL port is correct.

After changing `.env`, clear Laravel's configuration cache:

```powershell
php artisan config:clear
```

## 4. Application Key Missing

Run:

```powershell
php artisan key:generate
```

## 5. Database Tables Do Not Exist

Run:

```powershell
php artisan migrate
```

## 6. Frontend Assets Missing

Run:

```powershell
npm.cmd install
npm.cmd run build
```

---

# Important Notes for Developers

1. Never upload your actual `.env` file to GitHub.
2. Always commit `composer.lock` and `package-lock.json`.
3. Always commit database migration files.
4. Commit database seeders if the system requires predefined initial records.
5. Do not upload the `vendor` or `node_modules` directories to GitHub.
6. Each developer should maintain their own `.env` configuration.
7. Existing database records are not automatically transferred through GitHub.

## Project Structure

The repository should contain the following important directories and files:

```text
majra_archery/
│
├── app/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
│
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
└── vite.config.js
```

**MAJRA_ARCHERY — Local Development Setup**

All developers should use the same repository as the source of truth for application code, migrations, and dependencies.