# AnnounceKit Technical Assessment

## ⚙️ Setup Instructions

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

### 4. Run migration and seed

php artisan migrate:fresh --seed

---

## Question 1

Seeder generates:

* 5 announcements
* 2 customers
* Announcement ID 1 marked as read by Customer ID 1

---

## Question 2

Unread announcements available at:

/customer/1/unread

### ORM Used:

Laravel Eloquent (`whereDoesntHave`)

### Generated SQL Query

```sql
select * from `announcements`
where not exists (
    select * from `customers`
    inner join `announcement_customer`
        on `customers`.`id` = `announcement_customer`.`customer_id`
    where `announcements`.`id` = `announcement_customer`.`announcement_id`
    and `customer_id` = 1
    and `read_at` is not null
)
```

---

## Question 3

Mark as read:

/mark-read

* Input Announcement ID
* Input Customer ID
* Submit form

---

## 🚀 Features

* Announcement & Customer management
* Read/unread tracking
* ORM-based query (no raw SQL)
* Clean UI using Tailwind CSS
* Autofill form for better UX

---

## 📂 Project Structure

* Announcement (Model)
* Customer (Model)
* announcement_customer (Pivot table with read_at)

---

## 🌐 Routes

* /customer/1/unread
* /mark-read

---

## 🧰 Tech Stack

* PHP (Laravel)
* MySQL
* Blade + Tailwind CSS

---

