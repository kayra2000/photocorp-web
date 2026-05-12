# PhotoCorp Web — Dashboard & Frontend 🖼️

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat-square&logo=laravel)
![TailwindCSS](https://img.shields.io/badge/Tailwind-3.x-38B2AC?style=flat-square&logo=tailwind-css)
![AJAX](https://img.shields.io/badge/Frontend-AJAX-blue?style=flat-square&logo=javascript)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

> **Branch:** `Web` — The official interactive frontend for the PhotoCorp ecosystem.

The official web frontend for the PhotoCorp ecosystem. This application provides a rich, interactive user interface for administrators, photographers, and clients to interact with the [PhotoCorp API](https://github.com/kayra2000/photocorp-web/tree/API).

---

## 🚀 Key Features

- **Interactive Dashboard** — Real-time visualization of business performance, booking trends, and upcoming shoots
- **Crew Management** — Assign photographers and editors to specific ceremonies with automated availability checks
- **Client Portal** — Seamless interface for customers to track their events, view quotations, and pay invoices
- **Dynamic Booking** — AJAX-powered booking forms with instant validation and resource allocation
- **Post-Production Tracker** — Monitor the status of editing orders from ingest to delivery
- **Responsive Design** — Fully optimized for desktop and mobile devices using TailwindCSS

---

## 🛠 Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 10 |
| Templating | Blade Engine |
| Styling | TailwindCSS & Vanilla CSS |
| Interactivity | JavaScript & AJAX |
| Icons | Lucide / FontAwesome |
| Tooling | Vite, NPM |

---

## 🔌 API Integration

This frontend is designed to work in tandem with the **PhotoCorp Backend API**.

1.  **Backend Branch:** [API Branch](https://github.com/kayra2000/photocorp-web/tree/API)
2.  **Configuration:** Update your `API_BASE_URL` in the `.env` file to point to your running API instance.
3.  **Authentication:** All authentication is handled via JWT tokens stored securely in the browser.

---

## ⚙️ Installation Steps

1. **Clone the repository (Web branch)**
   ```bash
   git clone -b Web https://github.com/kayra2000/photocorp-web.git
   cd photocorp-web
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Build Assets**
   ```bash
   npm run dev # or npm run build
   ```

5. **Start the Server**
   ```bash
   php artisan serve
   ```

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
