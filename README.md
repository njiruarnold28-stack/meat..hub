# Meat Hub Kenya 🥩🚀

Premium farm-to-table meat delivery and professional butcher scheduling platform.

## 🌟 Features
- **Smart Scheduling**: Pick delivery slots or hire a professional butcher at your location.
- **Multilingual Support**: Available in 7 languages (English, Swahili, French, German, Spanish, Mandarin, Arabic).
- **Professional Admin Dashboard**: Manage inventory, track live orders, and register partners.
- **Security First**: 
  - CSRF Protection
  - Rate Limiting
  - Session Hardening
  - Secure Input Sanitization
- **Performance Optimized**: 
  - File-based caching
  - Gzip compression
  - Database indexing
  - Resource prefetching

## 🛠️ Tech Stack
- **Backend**: PHP 8.x (XAMPP compatible)
- **Database**: MySQL (Optimized InnoDB)
- **Frontend**: Vanilla JS, Tailwind CSS, Leaflet Maps, Flatpickr
- **Security**: .htaccess hardening, Session middleware

## 🚀 Installation
1. Clone to your `htdocs` folder.
2. Import `database.sql` into your MySQL server.
3. Configure `includes/db.php` if your credentials differ from `root` (no password).
4. Access via `http://localhost/meat..hub/`

## 🛡️ Security Notes
- Logs are stored in `/logs` (Protected by .htaccess).
- Sensitive includes are hidden from direct public access.

© 2026 Meat Hub Kenya. All rights reserved.
