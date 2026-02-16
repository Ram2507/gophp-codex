# GoPHP (CodeIgniter 4)

This repository contains the GoPHP web application built with CodeIgniter 4.

## Prerequisites

- PHP `8.2+`
- Composer
- MySQL or MariaDB
- Git
- PHP extensions: `intl`, `mbstring`, `json`, `mysqlnd`

## Initial Setup

1. Clone the project and install dependencies:

```bash
git clone <your-repo-url> gophp
cd gophp
composer install
cp env .env
```

2. Configure `.env`:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = gophp
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

3. Create the database:

```sql
CREATE DATABASE gophp CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

4. Run migrations:

```bash
php spark migrate
```

5. Run admin seeder:

```bash
php spark db:seed AdminUserSeeder
```

## Run the Project

Start the local development server:

```bash
php spark serve
```

Open:

- Project: `http://localhost:8080`
- Login: `http://localhost:8080/login`

## Admin Access

- Email: `admin@gophp.local`
- Password: `Admin@123`
- Admin dashboard: `http://localhost:8080/admin`

After login with admin credentials, the app redirects to `/admin` automatically.

## Database Connection Quick Reference

Use these values in `.env` (update based on your local DB setup):

- `database.default.hostname = localhost`
- `database.default.database = gophp`
- `database.default.username = root`
- `database.default.password =`
- `database.default.DBDriver = MySQLi`
- `database.default.port = 3306`

## Push Project to Git

If this folder is not a Git repository yet:

```bash
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin <your-git-repo-url>
git push -u origin main
```

If the repository is already initialized, run:

```bash
git add .
git commit -m "Update README and setup docs"
git push
```

## Optional: Access with Virtual Host (`gophp.local`)

If you are using Apache/XAMPP virtual host:

1. Point your vhost document root to `public/`.
2. Add `127.0.0.1 gophp.local` in your hosts file.
3. Set in `.env`:

```ini
app.baseURL = 'http://gophp.local/'
```

Then access:

- Project: `http://gophp.local`
- Login: `http://gophp.local/login`
- Admin: `http://gophp.local/admin`
