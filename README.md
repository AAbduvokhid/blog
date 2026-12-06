# Blog

A blog project where users can read posts, and logged-in users can write their own posts and comments.

## Features

- Anyone can read all posts and view each post with its comments
- Users can register and log in
- Logged-in users can create posts and write comments
- Users can edit and delete only their own posts (other users get a 403 Forbidden error)
- Visitors who are not logged in cannot create, edit, or delete posts

## Tech

- PHP and Laravel
- MySQL
- Blade templates and layouts
- Git and GitHub

## How to run

1. Install PHP, Composer, and MySQL, then create an empty database named `blog`.
2. Clone the project and go into its folder:

   ```bash
   git clone https://github.com/AAbduvokhid/blog.git
   cd blog
   ```

3. Install the packages:

   ```bash
   composer install
   ```

4. Create your settings file and the app key:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

5. Open `.env` and set the database name, user, and password.
6. Create the tables and start the server:

   ```bash
   php artisan migrate
   php artisan serve
   ```

7. Open `http://127.0.0.1:8000/posts` in the browser.

## What I learned

- How to build a complete CRUD app with Laravel
- How authentication works: register, login, and logout
- How middleware protects routes (`auth` for logged-in users, `guest` for visitors)
- How migrations create and change database tables
- How to read errors, for example `419 Page Expired` means `@csrf` is missing in the form
