# Blog

A blog project with a Laravel API backend and a Vue.js single-page frontend — users can read, write, edit, and delete posts and comments without the page reloading.

## Features

- Anyone can read all posts and view each post with its comments
- Posts are shown with pagination (next/previous pages)
- Users can register and log in
- Logged-in users can create posts, edit and delete their own posts, and write comments
- Users can edit and delete only their own posts (other users get a 403 Forbidden error)
- The Vue frontend talks to the Laravel API using token-based authentication (Sanctum) — no page reloads

## Tech

- PHP and Laravel
- MySQL
- Blade templates and layouts
- Vue.js and Vue Router
- Vite
- Laravel Sanctum (token authentication for the API)
- Git and GitHub

## How to run (Laravel backend)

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

7. Open `http://127.0.0.1:8000/posts` in the browser for the Blade version.

## How to run the Vue frontend

The frontend is a separate project: [blog-frontend](https://github.com/AAbduvokhid/blog-frontend).

1. Clone it and go into its folder:

   ```bash
   git clone https://github.com/AAbduvokhid/blog-frontend.git
   cd blog-frontend
   ```

2. Install the packages:

   ```bash
   npm install
   ```

3. Start the dev server:

   ```bash
   npm run dev
   ```

4. Open the address it prints (usually `http://localhost:5173`). Make sure the Laravel API (`php artisan serve`) is also running at `http://127.0.0.1:8000`.

## What I learned

- How to build a complete CRUD app with Laravel
- How authentication works: register, login, and logout
- How middleware protects routes (`auth` for logged-in users, `guest` for visitors)
- How migrations create and change database tables
- How to read errors, for example `419 Page Expired` means `@csrf` is missing in the form
- How to connect a Vue frontend to a Laravel API using tokens instead of sessions
- That an API resource must reload a relationship after creating something, or the response shows stale data
- How small bugs (like dead code after a `return`) can silently break a feature until tested carefully
