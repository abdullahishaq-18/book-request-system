# 📚 Book Request System

A PHP-based web application that allows users to search books using Google Books API, request them, and enables admin/superadmin to manage requests and users.

---

## 🚀 Features
- User Authentication (Login/Register)
- Google Books API Integration
- Book Request System
- Rate Limiting (5 API calls / 24 hrs)
- Admin Dashboard (View Only)
- Super Admin Panel (Full Control)
- Secure (PDO, XSS Protection, Role-Based Access)

---

## 🛠️ Tech Stack
- PHP (PDO)
- MySQL
- XAMPP
- JavaScript (Fetch API)
- Bootstrap (UI)

---

## ⚙️ Setup Instructions

1. Install XAMPP and start Apache + MySQL
2. Clone repository into `htdocs`:
   ```bash
   git clone <your-repo-link>'''

3. Open phpMyAdmin → Create database:
book_request_system
4. Import
book_request_system.sql
5. Open in browser
http://localhost/book_request_system


---

# 📦 Step 4: Add Files

```bash id="g6"
git add .
git commit -m "Initial commit - Book Request System"
