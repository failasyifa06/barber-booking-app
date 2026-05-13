# Barber Booking App

Aplikasi web booking barbershop berbasis Laravel dengan 2 role: Customer dan Admin.

## Fitur

### Customer
- Register dan login
- Melihat layanan barbershop
- Membuat booking
- Melihat riwayat booking
- Melihat status booking

### Admin
- Login admin
- Dashboard statistik
- Kelola layanan
- Upload foto layanan
- Konfirmasi booking
- Tolak booking
- Tandai booking selesai

## Tech Stack

- Laravel
- MySQL
- Laravel Breeze
- Laravel Sanctum
- Blade
- CSS
- REST API

## Role

### Admin
Email: admin@gmail.com  
Password: admin123

### Customer
Register melalui halaman register.

## ERD

users
- id
- name
- email
- password
- role

services
- id
- name
- price
- duration
- description
- image

bookings
- id
- customer_id
- service_id
- booking_date
- booking_time
- status
- total_price

Relasi:
- User memiliki banyak Booking
- Service memiliki banyak Booking
- Booking dimiliki oleh User dan Service

## Flow Sistem

1. Customer register/login
2. Customer memilih layanan
3. Customer memilih tanggal dan jam booking
4. Booking masuk dengan status pending
5. Admin login
6. Admin melihat data booking
7. Admin confirm/reject booking
8. Customer melihat status booking

## API Endpoint

### Auth
POST /api/register  
POST /api/login  
POST /api/logout  

### Services
GET /api/services  
POST /api/services  
GET /api/services/{id}  
PUT /api/services/{id}  
DELETE /api/services/{id}  

### Bookings
GET /api/bookings  
POST /api/bookings  
POST /api/bookings/{id}/confirm  
POST /api/bookings/{id}/reject  

## Cara Install

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve