# RootID – Identity & Security Manager

## 📌 Overview

**RootID** là hệ thống quản lý danh tính gốc và bảo mật tập trung, giúp theo dõi nhiều tài khoản trên các nền tảng khác nhau (Gmail, Apple, Phone…), quản lý nhiệm vụ bảo mật định kỳ và lưu trữ ghi chú nhạy cảm một cách có hệ thống.

---

## 🖥 Demo / UI

* **Dashboard:** Tổng quan danh tính, biểu đồ nền tảng, cảnh báo nhiệm vụ quá hạn
* **Root Identities:** Quản lý các danh tính gốc
* **Account Manager:** Tài khoản liên kết, Todo bảo mật, ghi chú an ninh
* **Responsive:** Hỗ trợ Mobile / Tablet / Desktop
* **Theme:** Dark / Light mode (lưu trạng thái LocalStorage)

---

## ✨ Features

* Quản lý **Root Identity → Linked Accounts**
* **Security Task Board** (overdue logic)
* **Security Intelligence Notes** (lưu nội dung dài)
* Tìm kiếm & lọc theo loại tài khoản
* Export / Import dữ liệu JSON
* Giao diện custom design, tối ưu trải nghiệm

---

## 🛠 Tech Stack

* **Backend:** Laravel 10 (PHP ≥ 8.1)
* **Frontend:** Blade, Tailwind CSS, Vanilla JS
* **Database:** MySQL / PostgreSQL
* **UI Assets:** FontAwesome, Lucide, Google Fonts (Inter)

---

## ⚙️ Requirements

* PHP ≥ 8.1
* MySQL ≥ 5.7 / MariaDB
* Apache / Nginx
* Composer

---

## 🚀 Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Truy cập: `http://127.0.0.1:8000`

---

## 🔐 Environment

Cấu hình trong `.env`:

* `DB_DATABASE`
* `DB_USERNAME`
* `DB_PASSWORD`
* `APP_URL`

---

## 👤 Demo Data

* Không sử dụng authentication mặc định
* Dữ liệu mẫu được tạo qua `db:seed`
* Seeders: `RootAccountSeeder`, `LinkedAccountSeeder`

---

## 📁 Project Structure

app/Http/Controllers   # Business logic
app/Models             # Eloquent models & relations
resources/views        # Blade templates
database/migrations    # Database schema
public/css & public/js # Static assets

