# 🍽️ RecipeHub — Laravel Recipe Management App

A full-featured Recipe Management Web Application built with **Laravel 11**, **MySQL**, and **Bootstrap 5**. Supports complete CRUD functionality, image uploads, form validation, and a clean responsive UI.

***

## 👥 Team Members

| Name                   | Role                   |
| ---------------------- | ---------------------- |
| DAPHNY ANDRIA G. LAROA | Developer              |
| ANNA MAE GUNDAO        | UI/UX Designer         |
| KINAH A. MEDIADO       | DATABASE ADMINISTRATOR |

***

## ✨ Features

- ✅ **Create** recipes with title, description, ingredients, steps & image
- ✅ **Read** all recipes in a card layout with thumbnails
- ✅ **Update** recipes including replacing the image
- ✅ **Delete** recipes with confirmation dialog
- ✅ Image upload stored in `storage/app/public` (JPG/PNG, max 2MB)
- ✅ Input validation on all fields
- ✅ Pagination (9 recipes per page)
- ✅ About Us page with team member cards
- ✅ Responsive Bootstrap 5 design via CDN
- ✅ Laravel resource routing & MVC architecture

***

## 🛠️ Tech Stack

- **Backend:** PHP 8.2+, Laravel 11
- **Database:** MySQL
- **Frontend:** Bootstrap 5 (CDN), Bootstrap Icons, Blade Templates
- **Storage:** Laravel filesystem (`storage/app/public`)

***

## 📋 Requirements

Before you begin, make sure you have the following installed:

- PHP >= 8.2 (with extensions: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, `gd`)
- Composer >= 2.x
- MySQL >= 5.7 / MariaDB >= 10.3
- A web server or use `php artisan serve`

***

## 🚀 Getting Started

Follow these steps to run the project locally:

### 1. Clone or Download the Project

```bash
git clone https://github.com/kinahmediado12/recipe-app.git
cd recipe-app
```

Or extract the downloaded ZIP folder and `cd` into it.

***

### 2. Install PHP Dependencies

```bash
composer install
```

> This installs all Laravel framework packages listed in `composer.json` into the `/vendor` directory.

***

### 3. Set Up Environment File

```bash
cp .env.example .env
```

Then open `.env` and update the database credentials:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=recipe_app
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

***

### 4. Generate Application Key

```bash
php artisan key:generate
```

> This sets the `APP_KEY` value in your `.env` file, required for encryption and session security.

***

### 5. Create the MySQL Database

Log in to MySQL and create the database:

```sql
CREATE DATABASE recipe_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or use a tool like **phpMyAdmin**, **TablePlus**, or **DBeaver**.

***

### 6. Run Database Migrations

```bash
php artisan migrate
```

> This creates the `recipes` table (and any other default Laravel tables) in your database.

***

### 7. Create the Storage Symlink

```bash
php artisan storage:link
```

> This creates a symbolic link from `public/storage` → `storage/app/public`, making uploaded images accessible via URL.

***

### 8. Start the Development Server

```bash
php artisan serve
```

> The application will be available at: **<http://127.0.0.1:8000>**

***

## 📁 Project Structure

```
recipe-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── RecipeController.php   ← CRUD logic
│   │       └── PageController.php     ← About Us page
│   ├── Models/
│   │   └── Recipe.php                 ← Eloquent model
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/
│   └── app.php                        ← Laravel 11 bootstrap
├── config/
│   ├── app.php
│   ├── database.php
│   ├── filesystems.php
│   └── ...
├── database/
│   ├── factories/
│   │   └── RecipeFactory.php
│   ├── migrations/
│   │   └── 2024_01_01_000001_create_recipes_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── public/
│   ├── index.php                      ← Entry point
│   └── .htaccess
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php          ← Main layout template
│       ├── recipes/
│       │   ├── index.blade.php        ← Recipe list (card grid)
│       │   ├── show.blade.php         ← Single recipe detail
│       │   ├── create.blade.php       ← Create recipe form
│       │   └── edit.blade.php         ← Edit recipe form
│       └── pages/
│           └── about.blade.php        ← About Us page
├── routes/
│   ├── web.php                        ← All routes defined here
│   └── console.php
├── storage/
│   └── app/
│       └── public/
│           └── recipes/               ← Uploaded images stored here
├── .env.example
├── .gitignore
├── artisan
├── composer.json
└── README.md
```

***

## 🔗 Routes Overview

| Method    | URI                  | Action                  |
| --------- | -------------------- | ----------------------- |
| GET       | `/`                  | Redirects to `/recipes` |
| GET       | `/recipes`           | List all recipes        |
| GET       | `/recipes/create`    | Show create form        |
| POST      | `/recipes`           | Store new recipe        |
| GET       | `/recipes/{id}`      | Show single recipe      |
| GET       | `/recipes/{id}/edit` | Show edit form          |
| PUT/PATCH | `/recipes/{id}`      | Update recipe           |
| DELETE    | `/recipes/{id}`      | Delete recipe           |
| GET       | `/about`             | About Us page           |

***

## 🖼️ Image Uploads

- Images are stored at: `storage/app/public/recipes/`
- Accessible via URL after running `php artisan storage:link`
- Supported formats: **JPG, JPEG, PNG**
- Maximum file size: **2MB**
- Old images are automatically deleted when replaced or when a recipe is deleted

***

## ✅ Validation Rules

| Field       | Rules                                       |
| ----------- | ------------------------------------------- |
| title       | Required, string, max 255 characters        |
| description | Required, string, max 1000 characters       |
| ingredients | Required, string                            |
| steps       | Required, string                            |
| image       | Optional, image file, JPG/PNG only, max 2MB |

***

## 💡 Optional: Seed Sample Data

Uncomment the factory line in `database/seeders/DatabaseSeeder.php`:

```php
\App\Models\Recipe::factory(6)->create();
```

Then run:

```bash
php artisan db:seed
```

***

## 🐛 Common Issues

**`php artisan`** **not found**

- Make sure you're in the project root directory.

**500 Server Error**

- Run `php artisan key:generate` and check your `.env` settings.

**Images not showing**

- Run `php artisan storage:link`.

**Database connection refused**

- Verify `DB_*` values in `.env` match your local MySQL setup.

***

## 📝 License

This project is open-source and built for educational purposes.
