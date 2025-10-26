<h1 align="left">
  <img src="public/images/logo.png" width="40" style="vertical-align: middle; margin-right: 8px;" />
  MyFinance — Personal Expense Tracking Dashboard
</h1>

MyFinance is a clean, modern, and minimal expense management application built to help individuals track and analyze their daily spending effortlessly.  
Designed with a calm and refined UI, MyFinance focuses on clarity, comfort, and ease of use — without overwhelming charts or cluttered screens.

## ✨ Features
- **Simple Expense Logging:** Quickly record your daily expenses with category selection and notes.
- **Smart Analytics Dashboard:** Visual summaries including:
  - Monthly spending overview
  - Category-based expense distribution
  - Spending trends across the last 6 months
- **Calm & Elegant Interface:** A soft, luxurious design optimized for focus and day-to-day usage.
- **Categories Management:** Create and manage your expense categories with color labels.
- **Filtering & Pagination:** Filter expenses by date range and category, with server-side pagination.

## 🛠️ Tech Stack
| Technology | Purpose |
|-----------|---------|
| Laravel | Backend & API |
| Inertia.js | SPA Bridge |
| Vue 3 | Frontend UI |
| TailwindCSS | Styling |
| Chart.js + vue-chartjs | Analytics/Charts |
| SQLite | Database |

## 📷 Screenshots

### Welcome Page
<img src="public/images/welcome.png" width="auto" alt="welcome">

### Dashboard Overview
<img src="public/images/dashboard.png" width="auto" alt="dashboard">

### Expenses List
<img src="public/images/expenses.png" width="auto" alt="expenses">

### Categories Management
<img src="public/images/category.png" width="auto" alt="category">

### Monthly Report & Analytics
<img src="public/images/report.png" width="auto" alt="report">



## 🚀 Installation

```bash
git clone https://github.com/NadimAlzoubi/MyFinance.git
cd MyFinance
cp .env.example .env
composer install
npm install
````

Configure the `.env` database settings:

```bash
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```

Then open:

```
http://127.0.0.1:8000
```

## 🎨 UI Philosophy

The design is based on:

* Calm and neutral color palette
* Reduced visual noise
* Deliberate spacing for better readability
* Soft rounded elements and balanced typography

The goal is not just tracking money, but ensuring the interface **feels comfortable to use daily**.

## 📜 License

Released under the **MIT License**.

## ❤️ Author

Developed by **Nadim Alzoubi**
If you like this project, consider giving it a ⭐ on GitHub.