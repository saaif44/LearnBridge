# LearnBridge

**Online course platform with teacher publishing and a digital handwriting practice system**
B.Sc. (Hons) in CSE final year project — Nayem Rahman (Reg. 20502004602, Session 2020-21)

LearnBridge lets students browse courses and send enrollment requests, lets any teacher submit a
course for review and later request promotion, and gives children a free on-screen handwriting
practice board (Bangla + English) with Trace / Copy / Free modes and an instant trace-accuracy score.
Everything is managed from a password-protected admin dashboard.

---

## Documents

- [Project report (PDF)](docs/LearnBridge_Project_Report.pdf) · [Word version](docs/LearnBridge_Project_Report.docx)
- [Presentation slides](docs/LearnBridge_Presentation.pptx)
- [Database dump](database/learnbridge.sql)

## Setup on your own computer

Pick **Option A (SQLite)** if you just want it running in two minutes. It needs no database server.
Use **Option B (MySQL / XAMPP)** if you want the same setup as the project report.

Demo logins after setup:

| Role | Email | Password |
|---|---|---|
| Admin | admin@learnbridge.com | admin123 |
| Staff | staff@learnbridge.com | staff123 |

Website: **http://127.0.0.1:8000**  ·  Admin dashboard: **http://127.0.0.1:8000/admin**

---

### macOS

**1. Install the tools (once).** Open Terminal and run:

```bash
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"   # skip if you already have Homebrew
brew install php composer git
php -v          # must show 8.2 or newer
```

**2. Get the project.**

```bash
git clone https://github.com/saaif44/LearnBridge.git
cd LearnBridge
composer install
```

**3A. Option A – SQLite (easiest).**

```bash
cp .env.sqlite.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

**3B. Option B – MySQL.** Start MySQL (`brew install mysql && brew services start mysql`, or XAMPP/MAMP), create an empty database named `learnbridge`, then:

```bash
cp .env.example .env              # edit DB_USERNAME / DB_PASSWORD in .env if yours are different
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000. Press **Ctrl + C** in Terminal to stop the server.

---

### Windows 10 / 11

**1. Install the tools (once).**

1. **XAMPP** with PHP 8.2 or newer: https://www.apachefriends.org (install to `C:\xampp`)
2. **Composer**: https://getcomposer.org/Composer-Setup.exe (when it asks for PHP, choose `C:\xampp\php\php.exe`)
3. **Git**: https://git-scm.com/download/win

Then open **PowerShell** (or Command Prompt) and check:

```powershell
php -v
composer -V
git --version
```

If `composer install` later complains about a missing extension, open `C:\xampp\php\php.ini`, remove the `;` at the start of these lines, save, and reopen PowerShell:

```ini
extension=fileinfo
extension=gd
extension=zip
extension=pdo_sqlite
extension=sqlite3
```

**2. Get the project.**

```powershell
git clone https://github.com/saaif44/LearnBridge.git
cd LearnBridge
composer install
```

**3A. Option A – SQLite (easiest).**

```powershell
copy .env.sqlite.example .env
type nul > database\database.sqlite
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

**3B. Option B – MySQL with XAMPP.**

1. Open the XAMPP Control Panel and **Start** Apache and MySQL.
2. Go to http://localhost/phpmyadmin → **New** → database name `learnbridge` → collation `utf8mb4_unicode_ci` → **Create**.

```powershell
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

(XAMPP uses user `root` with an empty password, which is already set in `.env.example`.)
Instead of `migrate --seed` you can also import `database/learnbridge.sql` in phpMyAdmin.

Open http://127.0.0.1:8000. Press **Ctrl + C** in PowerShell to stop the server.

---

### Everyday commands

```bash
php artisan serve                  # start the website
php artisan migrate:fresh --seed   # reset everything back to the demo data
php artisan test                   # run the automated tests
git pull                           # get the latest changes from GitHub
```

### Common problems

| Problem | Fix |
|---|---|
| `php` or `composer` is not recognized | Close and reopen the terminal after installing. On Windows, add `C:\xampp\php` to PATH. |
| `Your PHP version does not satisfy...` | Install PHP 8.2 or newer. |
| `could not find driver` | Enable `pdo_sqlite` (Option A) or `pdo_mysql` (Option B) in php.ini. |
| `Access denied for user 'root'` | Put your MySQL username and password in `.env`. |
| `Unknown database 'learnbridge'` | Create the database in phpMyAdmin first, or use Option A. |
| `No application encryption key` | Run `php artisan key:generate`. |
| Port 8000 already in use | `php artisan serve --port=8080` and open http://127.0.0.1:8080 |
| Page shows old data | `php artisan migrate:fresh --seed` |

---

## Main features

**Public website**
- Home page (hero, featured courses, about, why LearnBridge, handwriting highlight, teach with us, testimonials, footer)
- Course listing with search, category and learning-mode filters
- Course details page with the enrollment form (no account needed)
- Teach With LearnBridge → Publish Your Course (submission form with image upload)
- Promote Your Course → find your published course by mobile number → promotion request form
- Digital Handwriting Practice: categories, age/class filters, practice board, custom practice, printable A4 worksheets
- About, Contact (message form), Privacy Policy, Terms

**Handwriting practice board** (`public/js/handwriting.js`)
- Finger, stylus (with pressure) and mouse input using Pointer Events
- Trace, Copy and Free Writing modes
- Bangla guide lines (matra / base line) and English four-line notebook
- Pen colours, pen size, eraser, undo/redo (Ctrl+Z / Ctrl+Y), clear, reset, next practice
- **Trace accuracy score** — compares the child's strokes with the letter shape pixel-by-pixel in the browser
- Day streak, best score and practice count saved on the device (no login)
- Save writing as PNG, focus mode for small children, printable worksheet

**Admin dashboard**
- Overview: totals, new leads, pending approvals, 14-day enrollment chart, follow-ups due
- Course management (CRUD, publish/unpublish, featured, thumbnails, categories)
- Enrollment management (status pipeline, notes, follow-up dates, CSV export)
- Teacher management, course submission review → **Approve & Publish** creates the live course
- Promotion request management with campaign statuses
- Handwriting practice categories and sheets management
- Website content (hero text, about, contact info, testimonials)
- Notifications (database + email), contact messages, team members, password change

**Security**
- Laravel session authentication, hashed passwords (bcrypt), session regeneration on login
- CSRF tokens on every form, server-side validation, Bangladeshi mobile number check
- Honeypot field + minimum fill time + per-form rate limiting against spam
- Uploaded images renamed randomly and limited to JPG/PNG/WebP up to 2 MB
- Draft/unpublished courses return 404; admin area protected by `auth` + `admin` middleware

---

## Project structure (important files)

```
app/
  Http/Controllers/            public controllers (Home, Course, Teacher, Handwriting, Page)
  Http/Controllers/Admin/      dashboard controllers
  Http/Middleware/             EnsureAdmin, BlockSpam
  Models/                      Course, Enrollment, Teacher, CourseSubmission, PromotionRequest,
                               Note, PracticeCategory, PracticeSheet, Setting, Testimonial ...
  Notifications/NewLeadReceived.php
database/
  migrations/                  table definitions
  seeders/                     demo data + handwriting content
  learnbridge.sql              ready-made MySQL dump
public/
  css/site.css, practice.css, admin.css
  js/handwriting.js            the practice board
resources/views/               Blade templates
routes/web.php                 all URLs
tests/Feature/LearnBridgeTest.php
```
