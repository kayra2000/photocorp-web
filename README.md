# PhotoCorpAPI 📸

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat-square&logo=php)
![JWT](https://img.shields.io/badge/Auth-JWT-black?style=flat-square&logo=json-web-tokens)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=flat-square&logo=mysql)

A powerful, enterprise-grade RESTful API designed for photography business management. This system handles everything from lead generation and event booking to automated invoicing and crew management.

## 🚀 Key Features

- **Robust Authentication**: Secure JWT-based authentication for Admins, Crew, and Customers.
- **Lead & Enquiry Management**: Track potential clients and follow-up reminders.
- **Event Orchestration**: Comprehensive management of ceremonies, events, and crew assignments.
- **Financial Suite**: Automated Quotation generation, Invoicing, and Expense tracking.
- **Asset & Inventory**: Track equipment, cameras, and studio materials.
- **Post-Production Workflow**: Manage editing orders and delivery statuses.
- **Real-time Dashboard**: Insightful analytics for collection, booking trends, and resource allocation.

## 🛠 Tech Stack

- **Framework**: Laravel 10
- **Language**: PHP 8.2
- **Authentication**: JWT (tymon/jwt-auth)
- **Database**: MySQL
- **Tools**: Composer, Postman (for API testing)

## 📂 Project Structure

```text
app/
├── Http/
│   ├── Controllers/API/   # Clean API Controllers
│   └── Middleware/        # Custom JWT & Role-based middleware
├── Models/                # Eloquent Models & Relationships
database/
├── migrations/            # Structured Database Schema
├── seeders/               # Dummy data for testing
routes/
└── api.php                # Defined RESTful Endpoints
```

## 🔌 API Endpoints (Glimpse)

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/user/login` | User Authentication |
| `GET` | `/api/dashboard` | Analytics Summary |
| `GET` | `/api/enquiries` | List all enquiries |
| `POST` | `/api/quotationsData`| Create new quotation |
| `GET` | `/api/invoices` | List invoices |

## ⚙️ Installation Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/kayra2000/photocorp-api.git
   ```

2. **Install Dependencies**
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
   Update your `.env` with your database credentials.

5. **Run Migrations & Seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Start the Server**
   ```bash
   php artisan serve
   ```

## 📄 License
This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).