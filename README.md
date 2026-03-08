# Service Providers Directory (Laravel 12 + TailwindCSS)

A simple, elegant web application built with **Laravel 12** and
**TailwindCSS** that lists service providers. Visitors can browse
providers, but **contact details are only visible to logged-in users**.
An **admin panel** allows management of service providers.

------------------------------------------------------------------------

# Features

## Public Features

-   Beautiful **TailwindCSS landing page**
-   Browse **service providers directory**
-   Provider cards with:
    -   Name
    -   Service category
    -   Location
    -   Short description
-   Contact details **hidden unless user is logged in**
-   Static pages:
    -   About Us
    -   Meet The Team
    -   Contact Us

## Authentication

-   User registration and login
-   Only authenticated users can view:
    -   Phone numbers
    -   Emails
    -   Direct contact information

## Admin Features

Admin users can:

-   Create service providers
-   Edit service providers
-   Delete service providers
-   Manage provider information including:
    -   Name
    -   Category
    -   Location
    -   Description
    -   Contact details
    -   Image

------------------------------------------------------------------------

# Tech Stack

-   **Laravel 12**
-   **TailwindCSS**
-   **Blade Templates**
-   **MySQL**
-   **Laravel Authentication (Breeze or UI)**

------------------------------------------------------------------------

# Project Structure

    app/
     ├── Models
     │     └── ServiceProvider.php
     ├── Http/Controllers
     │     ├── ServiceProviderController.php
     │     ├── AdminController.php
     │     └── PageController.php

    resources/views/
     ├── layouts/
     ├── providers/
     ├── admin/
     ├── pages/
     │     ├── about.blade.php
     │     ├── team.blade.php
     │     ├── contact.blade.php
     │     └── landing.blade.php

------------------------------------------------------------------------

# Database Schema

## service_providers table

  Column        Type
  ------------- -----------
  id            bigint
  name          string
  category      string
  location      string
  description   text
  phone         string
  email         string
  image         string
  created_at    timestamp
  updated_at    timestamp

------------------------------------------------------------------------

# Installation Guide

## 1 Install Laravel

``` bash
composer create-project laravel/laravel service-directory
```

## 2 Navigate to project

``` bash
cd service-directory
```

## 3 Install authentication

Recommended:

``` bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
```

------------------------------------------------------------------------

# Install TailwindCSS

Laravel Breeze already includes Tailwind.

Run:

``` bash
npm install
npm run dev
```

------------------------------------------------------------------------

# Database Setup

Update `.env`:

    DB_DATABASE=service_directory
    DB_USERNAME=root
    DB_PASSWORD=

Run migrations:

``` bash
php artisan migrate
```

------------------------------------------------------------------------

# Create Service Provider Model

``` bash
php artisan make:model ServiceProvider -mcr
```

------------------------------------------------------------------------

# Routes

Add routes in **routes/web.php**

``` php
Route::get('/', [PageController::class, 'landing']);

Route::get('/providers', [ServiceProviderController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::get('/providers/{provider}', [ServiceProviderController::class, 'show']);
});

Route::middleware(['auth','admin'])->group(function () {
    Route::resource('admin/providers', ServiceProviderController::class);
});

Route::view('/about', 'pages.about');
Route::view('/team', 'pages.team');
Route::view('/contact', 'pages.contact');
```

------------------------------------------------------------------------

# UI Pages

## Landing Page

-   Hero section
-   Featured providers
-   Call to action

## About Us

Information about the platform.

## Meet The Team

Profiles of team members.

## Contact Us

Contact form and office location.

------------------------------------------------------------------------

# Provider Listing UI

Each provider card shows:

-   Image
-   Name
-   Service type
-   Location

Example:

    Electrician
    Nairobi, Kenya
    ★★★★★

When logged in:

    Phone: 0712345678
    Email: electrician@email.com

------------------------------------------------------------------------

# Admin Panel

Admin dashboard allows:

-   Adding providers
-   Updating provider details
-   Uploading provider images
-   Managing provider listings

------------------------------------------------------------------------

# Example Seeder

``` bash
php artisan make:seeder ServiceProviderSeeder
```

Seed sample providers.

Run:

``` bash
php artisan db:seed
```

------------------------------------------------------------------------

# Run the Application

``` bash
php artisan serve
```

Open:

    http://127.0.0.1:8000

------------------------------------------------------------------------

# Future Improvements

-   Ratings and reviews
-   Map integration (Google Maps)
-   Search and filters
-   Booking system
-   Provider verification

------------------------------------------------------------------------

# Author

Wilson Nduyu Maina

Software Developer \| Accounting & Systems Enthusiast

------------------------------------------------------------------------

# License

MIT License
