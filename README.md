# 🏈 Football Manager Simulation Game

เกมจำลองการจัดการทีมอเมริกันฟุตบอลแบบ Text-based

---

## ✨ คุณสมบัติหลัก (Milestone 1)

- ระบบสมาชิกเต็มรูปแบบ (Login/Register) ด้วย Laravel Breeze
- หน้า Dashboard สำหรับแสดงข้อมูลทีมและผู้เล่นของผู้ที่ล็อกอิน
- ระบบฐานข้อมูลพร้อมข้อมูลจำลองสำหรับ Users, Teams, และ Players

---

## 🛠️ Tech Stack

- **Backend:** Laravel 11, PHP 8.3
- **Frontend:** Livewire 3, Alpine.js, Tailwind CSS (TALL Stack)
- **Database:** MySQL 8.0
- **Build Tool:** Vite

---

## 🚀 วิธีการติดตั้ง (Local Development Setup)

1.  **Clone the repository:**
    ```bash
    git clone [https://github.com/davidedotzero/football-manager-sim.git](https://github.com/davidedotzero/football-manager-sim.git)
    cd football-manager-sim
    ```

2.  **Install dependencies:**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    จากนั้นเปิดไฟล์ `.env` แล้วตั้งค่าการเชื่อมต่อฐานข้อมูล `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` ให้ถูกต้อง

4.  **Database Migration & Seeding:**
    คำสั่งนี้จะสร้างตารางทั้งหมดและใส่ข้อมูลจำลองสำหรับทดสอบลงไป
    ```bash
    php artisan migrate:fresh --seed
    ```

5.  **Run the servers:**
    คุณต้องเปิด 2 Terminals
    ```bash
    # Terminal 1
    npm run dev

    # Terminal 2
    php artisan serve
    ```

6.  เข้าสู่ระบบที่ `http://127.0.0.1:8000`

---

## 🔑 ข้อมูลสำหรับล็อกอินทดสอบ

หลังจากรัน `db:seed` แล้ว คุณสามารถใช้ข้อมูล User ที่ถูกสร้างขึ้นเพื่อล็อกอินได้

- **Username:** (ใช้อีเมลของ User คนแรกที่ได้จาก `php artisan tinker` -> `App\Models\User::first()->email`)
- **Password:** `password`