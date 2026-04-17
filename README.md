## Setup Instructions

### 1. Install dependencies

composer install

### 2. Setup environment

cp .env.example .env
php artisan key:generate

### 3. Configure database

Update `.env`:
DB_DATABASE=announcekit
DB_USERNAME=root
DB_PASSWORD=

---

## Question 1

The required data is generated using Laravel Seeder.

To execute:

php artisan migrate:fresh --seed

This will:

* Create 5 announcements
* Create 2 customers
* Mark Announcement ID 1 as read by Customer ID 1

---

## Project Structure

* Announcement (Model)
* Customer (Model)
* announcement_customer (Pivot table with read_at)
