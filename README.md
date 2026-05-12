# PhotoCorp Web — API Backend 📸

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php)
![JWT](https://img.shields.io/badge/Auth-JWT-black?style=flat-square&logo=json-web-tokens)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=flat-square&logo=mysql)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> **Branch:** `API` — RESTful Laravel backend for the PhotoCorp photography business management system.

A powerful, enterprise-grade RESTful API designed for photography business management. This system handles everything from lead generation and event booking to automated invoicing, crew management, and post-production workflows.

---

## 🚀 Key Features

- **Robust Authentication** — Secure JWT-based authentication for Admins, Crew, and Customers with role-based middleware
- **Lead & Enquiry Management** — Track potential clients, follow-up reminders, and source tracking
- **Event Orchestration** — Comprehensive management of ceremonies, events, crew assignments, and camera availability checks
- **Financial Suite** — Automated Quotation generation, Invoicing, Expense & Income tracking, Crew Account management
- **Asset & Inventory** — Track equipment, cameras, studio materials, and counter bookings
- **Post-Production Workflow** — Manage editing orders, editing packages, lab bookings, and delivery statuses
- **Attendance Tracking** — Employee and crew attendance recording and reporting
- **Real-time Dashboard** — Insightful analytics for collection, booking trends, ceremony-wise data, and resource allocation

---

## 🛠 Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 10 |
| Language | PHP 8.1+ |
| Authentication | JWT (`tymon/jwt-auth`) |
| Database | MySQL |
| Image Processing | Intervention Image v3 |
| Excel Export | Maatwebsite Excel 3.x |
| HTTP Client | Guzzle 7 |
| Testing | PHPUnit 10, Postman |

---

## 📂 Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── API/               # 47 clean API Controllers
│   │   ├── AuthController.php # JWT Auth (login, register, forgot password)
│   │   └── UserController.php # User management
│   └── Middleware/            # Custom JWT & Role-based middleware
├── Models/                    # Eloquent Models & Relationships
├── Helpers/                   # Custom helper classes
database/
├── migrations/                # Structured Database Schema
├── seeders/                   # Dummy data for testing
routes/
└── api.php                    # All RESTful Endpoints
```

---

## 🔌 API Endpoints (Glimpse)

### Auth & Users
| Method | Endpoint | Description |
|:---|:---|:---|
| `POST` | `/api/user/register` | Register a new user |
| `POST` | `/api/user/login` | JWT Authentication |
| `POST` | `/api/user/forgotPass` | Forgot password |
| `POST` | `/api/user/logout` | Logout (JWT invalidate) |
| `GET` | `/api/user/profile` | Authenticated user profile |

### Core Business
| Method | Endpoint | Description |
|:---|:---|:---|
| `GET` | `/api/dashboard` | Analytics summary |
| `GET/POST` | `/api/enquiries` | List / create enquiries |
| `GET/POST` | `/api/leads` | Lead management |
| `GET/POST` | `/api/events` | Event management |
| `GET/POST` | `/api/ceremonies` | Ceremony management |
| `GET/POST` | `/api/customers` | Customer management |
| `GET/POST` | `/api/crews` | Crew management |
| `GET/POST` | `/api/quotationsData` | Quotation management |
| `GET/POST` | `/api/invoices` | Invoice management |
| `GET/POST` | `/api/expenseGetData` | Expense & income tracking |
| `GET/POST` | `/api/event-ceremony` | Event ceremony booking |
| `GET/POST` | `/api/post-production` | Post-production workflow |
| `GET/POST` | `/api/editor-order-booking` | Editing order bookings |
| `GET/POST` | `/api/asset-masters` | Asset & equipment tracking |
| `GET/POST` | `/api/crewaccount` | Crew account management |
| `GET/POST` | `/api/customer-account` | Customer account & payments |

---

## ⚙️ Installation Steps

1. **Clone the repository (API branch)**
   ```bash
   git clone -b API https://github.com/kayra2000/photocorp-web.git
   cd photocorp-web
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan jwt:secret
   ```

4. **Configure Database**

   Update your `.env` with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=photocorp
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run Migrations & Seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Start the Server**
   ```bash
   php artisan serve
   ```

   API will be available at: `http://127.0.0.1:8000/api`

---

## 🔐 Authentication

This API uses **JWT (JSON Web Tokens)**. After login, include the token in all protected requests:

```
Authorization: Bearer <your_token_here>
```

**User Roles:** `admin` | `crew` | `editor` | `customer` | `both`

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).