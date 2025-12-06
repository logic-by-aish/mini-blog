This is a simple Mini Blog Application built using Laravel.
This project is based on Laravel basics like CRUD operations, authentication, relationships, and simple frontend interactions.

The app has:

- An Admin Panel to manage blogs and categories
- A Public Blog Page where users can read blogs, search, and filter them

Tech Stack Used

- Laravel 11
- Laravel Breeze (Livewire) for authentication
- Bootstrap 5 for UI
- Blade & Livewire
- MySQL database

Project Features

Admin Panel

- Login system for admin
- Dashboard with some basic stats
- Create, edit, and delete Categories
- Create, edit, and delete Blogs
- Upload blog images
- Add tags to blogs
- Set blog status as Published or Draft

Public Blog Page

- Shows all published blogs
- Search blogs by title
- Filter blogs by category
- Load More button to load more blogs (6 blogs at a time)


How to Run This Project

Requirements

Make sure you have these installed:

- PHP 8.2 or above
- Composer
- Node.js & NPM
- MySQL

Installation Steps

1. Clone the project

   git clone <repository-url>
   cd mini-blog

2. Install backend dependencies

   composer install

3. Install frontend dependencies

   npm install

4. Set up environment file

   cp .env.example .env
   php artisan key:generate

5. Update database details in .env

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=mini_blog
   DB_USERNAME=root
   DB_PASSWORD=

6. Create the database or Directly use /db/task.db

   CREATE DATABASE mini_blog;

7. Run migrations and seed data or Directly use /db/task.db

   php artisan migrate --seed

8. Create storage link for images

   php artisan storage:link

9. Build frontend assets

   npm run build

10. Start the server

    php artisan serve

Now open:
http://localhost:8000

Admin Login Details (For Testing)

- Email: admin@example.com
- Password: password

Admin Panel URL:
http://localhost:8000/login

API (Used for Blog Listing)

Get Blogs

GET /api/blogs

Available Filters

Parameter Description
--------- -----------------------------
search Search blog by title
category Filter by category ID
page Pagination (6 blogs per page)

Example

/api/blogs?search=laravel
/api/blogs?category=1
/api/blogs?page=2

Notes

- Blog and category deletes are soft deletes
- Blog images are stored inside storage/app/public/blogs
- Seeder creates sample blogs, categories, and tags