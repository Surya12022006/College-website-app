# College Website (Full Stack PHP/MySQL)

A complete full-stack college website project built with:
- Frontend: HTML, CSS, JavaScript (responsive design)
- Backend: PHP (Core PHP, no frameworks)
- Database: MySQL

## 📁 Project Structure

- `index.php` - Home page (hero + dynamic notice board)
- `departments.php` - Department tabs (CSE/ECE/MECH/CIVIL)
- `admissions.php` - Admission enquiry form (stored in DB)
- `faculty.php` - Faculty listing from DB (cards)
- `contact.php` - Contact info + simple form
- `config.php` - PDO MySQL configuration
- `header.php` / `footer.php` - shared layout
- `assets/css/style.css` - styling
- `assets/js/script.js` - interactive behaviors
- `assets/images/` - image assets (placeholders)
- `admin/` - admin area
  - `login.php` - admin login
  - `logout.php` - admin logout
  - `dashboard.php` - admin overview
  - `add_notice.php` - create notice
  - `manage_notices.php` - edit/delete notices
- `database.sql` - database creation script + sample data

## 🗃️ Database Tables

1. `admin` (id, username, password)
2. `notices` (id, title, content, created_at)
3. `admissions` (id, name, email, phone, course, message, created_at)
4. `faculty` (id, name, department, designation, image)

## 🚀 Setup Instructions (XAMPP/WAMP)

1. Copy project folder to web root:
   - XAMPP: `C:\xampp\htdocs\college-website`
   - WAMP: `C:\wamp64\www\college-website`
2. Start Apache and MySQL.
3. Open phpMyAdmin and import `database.sql`.
4. Check `config.php` DB credentials:
   - host: `localhost`
   - db: `college_website`
   - user: `root`
   - pass: ``
5. Open browser:
   - `http://localhost/college-website/index.php`
6. Admin panel:
   - `http://localhost/college-website/admin/login.php`
   - username: `admin`
   - password: `admin123`

## ✅ Features

- Modern responsive UI (CSS Grid/Flexbox)
- Dashboard with notices + enquiries
- CRUD for notices (admin)
- Admission form stores in database
- Faculty records displayed as cards
- Department tab switching with JavaScript
- Basic validation (client+server)
- Session-based admin authentication

## 💡 Notes

- Add image files to `assets/images`: `banner.jpg`, `faculty1.jpg`, etc.
- Admin password in DB is plain text for this demo.
- In production, hash passwords and secure DB credentials.

## 🛠️ Troubleshooting

- If publisher is unavailable, ensure Apache/MySQL are running.
- If `config.php` connection fails, verify `college_website` database exists and credentials are correct.
- Clear browser cache on style/script updates.

## 🎉 Completed

Project is fully implemented and ready to run.
