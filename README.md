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

## Requirements

| Software | Version |
|---|---|
| PHP | 8.2 or newer (XAMPP 8.2 is fine) |
| Composer | 2.x |
| MySQL / MariaDB | 5.7+ / 10.4+ (comes with XAMPP) |
| Browser | Chrome, Edge or Firefox (latest) |

No Node.js / npm is needed. The CSS and JavaScript are plain files in `public/`, and the fonts are
self-hosted, so the site works fully offline on localhost.

## Setup (Windows + XAMPP)

1. Start **Apache** and **MySQL** from the XAMPP control panel.
2. Open phpMyAdmin → create a database named **`learnbridge`** (collation `utf8mb4_unicode_ci`).
3. Open a terminal inside the project folder and run:

```bash
composer install
copy .env.example .env          # on Linux/Mac: cp .env.example .env
php artisan key:generate
php artisan migrate --seed      # creates all tables + demo data
php artisan serve
```

4. Visit **http://127.0.0.1:8000**

> **No internet at the venue?** Skip `composer install` — the `vendor` folder is already included in
> the submission zip. Alternatively import `database/learnbridge.sql` in phpMyAdmin instead of running
> `migrate --seed`.

### Demo logins

| Role | Email | Password |
|---|---|---|
| Admin | admin@learnbridge.com | admin123 |
| Staff | staff@learnbridge.com | staff123 |

Admin dashboard: **http://127.0.0.1:8000/admin**

### Reset the demo data at any time

```bash
php artisan migrate:fresh --seed
```

### Run the automated tests

```bash
php artisan test
```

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
