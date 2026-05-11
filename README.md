# 🚀 PhotoCorpAPI - Professional Photography Business API

PhotoCorpAPI is a robust RESTful API built with **Laravel 10** designed to power the operations of a professional photography corporation. It handles core business logic, user authentication, media management, and client data.

---

## ✨ Features

- **🔒 Secure Authentication**: Implemented using Laravel Sanctum/JWT for stateless API access.
- **📁 Media Management**: Efficient handling of photo uploads and storage.
- **👥 Client Management**: CRUD operations for managing client portfolios and contact details.
- **📊 Reporting**: Aggregated data endpoints for business insights.
- **⚡ Performance**: Optimized Eloquent queries and API response caching.

---

## 🛠 Tech Stack

- **Backend**: PHP 8.2+
- **Framework**: Laravel 10.x
- **Database**: MySQL 8.0
- **Documentation**: Postman Collection (available in `/docs`)
- **Tools**: Composer, Artisan, PHPUnit

---

## 📦 Installation

Follow these steps to set up the project locally:

1. **Clone the repository:**
   ```bash
   git clone https://github.com/kayra2000/photocorp-api.git
   cd photocorp-api
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration:**
   Create a database and update `.env` with your credentials:
   ```env
   DB_DATABASE=photocorp_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Migrations & Seeding:**
   ```bash
   php artisan migrate --seed
   ```

6. **Start Server:**
   ```bash
   php artisan serve
   ```

---

## 📡 API Endpoints (Quick Look)

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/login` | User authentication |
| `GET` | `/api/clients` | List all clients |
| `POST` | `/api/photos` | Upload a new photo |
| `GET` | `/api/dashboard` | Get business statistics |

---

## 📄 License

This project is licensed under the MIT License.