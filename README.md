<!-- How to install -->
# Task Management Application for Coalition Technologies
This is a simple task management application built with Laravel and Vue.js. All feature is based on test requirements provided by Coalition Technologies (Via testedrecruits).

## Features
- User authentication and registration (Using Default Laravel Scaffolding)
- Project management (Create, Read, Update, Delete)
- Task management within projects (Create, Read, Update, Delete)
- Drag and drop task reordering

## System requirements
- PHP >= 8.2
- Composer
- Node.js >= 18.x
- NPM >= 8.x
- A database (MySQL)

## Installation
<!-- For linux or mac -->
### Linux / Mac
1. Clone the repository:
    ```bash
    git clone https://github.com/ilhammeru/test-task-management.git
    cd test-task-management
    ```
2. Install dependencies:
    ```bash
    composer install
    npm install
    npm run build
    ```
3. Setting folder permissions:
    ```bash
    sudo chown -R $USER:www-data storage bootstrap/cache
    sudo chmod -R 775 storage bootstrap/cache
    ```
4. Set up environment variables:
    ```bash
    cp .env.example .env
    ```
    Configure your database and other settings in the `.env` file.
5. Generate application key:
    ```bash
    php artisan key:generate
    ```
6. Run migrations:
    ```bash
    php artisan migrate --seed
    ```
7. Start the development server:
    ```bash
    composer run dev
    ```
8. Access the application at `http://localhost:8000`.
### Windows
1. Clone the repository:
    ```bash
    git clone https://github.com/ilhammeru/test-task-management.git
    cd test-task-management
    ```
2. Install dependencies:
    ```bash
    composer install
    npm install
    npm run build
    ```
3. Setting folder permissions:
    ```bash
    icacls storage /grant %username%:F /T
    icacls bootstrap/cache /grant %username%:F /T
    ```

4. Set up `.env` file:
    ```bash
    copy .env.example .env
    ```
    Configure your database and other settings in the `.env` file.

5. Generate application key:
    ```bash
    php artisan key:generate
    ```
6. Run migrations:
    ```bash
    php artisan migrate --seed
    ```
7. Start the development server:
    ```bash
    composer run dev
    ```
8. Access the application at `http://localhost:8000`.