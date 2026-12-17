# Jaggu WebSuite

A complete, responsive full-stack web suite built with **HTML5, CSS3, JavaScript, jQuery, PHP, and Supabase PostgreSQL** fulfilling both college programming assignments:

1. **Assignment 1 — Personal Portfolio & Resume Website** (8 pages: Home, About, Education, Technical Skills, Projects, Achievements, Printable Resume, Contact)
2. **Assignment 2 — Online Registration Application** (16-field registration form with jQuery client-side validation, PHP server-side validation, CSRF protection, rate limiting, XSS-safe output escaping, Supabase PostgreSQL persistence via REST API + cURL, and a printable confirmation slip)

---

## Project Structure

```text
Jaggu-WebSuite/
├── index.html
├── about.html
├── education.html
├── skills.html
├── projects.html
├── achievements.html
├── resume.html
├── contact.html
├── registration/
│   ├── config/
│   │   └── supabase.php
│   ├── index.php
│   ├── process.php
│   └── success.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   ├── main.js
│   │   └── registration.js
│   └── images/
├── database/
│   └── supabase_schema.sql
└── README.md
```

---

## Supabase Setup

1. **Create a Supabase Account & Project**:
   - Sign up or log in at [supabase.com](https://supabase.com/).
   - Click **New Project**, choose your organization, name it (e.g., `jaggu-websuite`), set a database password, and select a region.
2. **Execute the SQL Schema**:
   - Open **SQL Editor** in your Supabase Dashboard.
   - Paste and run the contents of `database/supabase_schema.sql`.
   - This creates the `public.student_registrations` table, enables **Row Level Security (RLS)**, and adds an **INSERT-only** policy for `anon` and `authenticated` roles (no public `SELECT`/`UPDATE`/`DELETE` access).
3. **Get Your API Credentials**:
   - Go to **Project Settings &rarr; API**.
   - Copy your **Project URL** (`SUPABASE_URL`) and **Publishable / anon key** (`SUPABASE_PUBLISHABLE_KEY`).
   - *Never* expose your `service_role` or secret key in frontend code or GitHub.

---

## Running Locally with XAMPP

1. **Install XAMPP** from [apachefriends.org](https://www.apachefriends.org/).
2. **Copy Project Folder**:
   - Copy `Jaggu-WebSuite` into `C:\xampp\htdocs\Jaggu-WebSuite`.
3. **Enable PHP cURL**:
   - Open `C:\xampp\php\php.ini` and ensure `extension=curl` is uncommented (no leading `;`).
4. **Configure Environment Variables**:
   - In Apache (`C:\xampp\apache\conf\extra\httpd-vhosts.conf` or `httpd.conf`), add:
     ```apache
     SetEnv SUPABASE_URL "https://YOUR_PROJECT_ID.supabase.co"
     SetEnv SUPABASE_PUBLISHABLE_KEY "YOUR_SUPABASE_PUBLISHABLE_KEY"
     ```
5. **Start Apache** in the **XAMPP Control Panel**.
6. **Open in Browser**:
   - Portfolio Home: `http://localhost/Jaggu-WebSuite/index.html`
   - Online Registration: `http://localhost/Jaggu-WebSuite/registration/index.php`

---

## Deploying to a PHP-Supported Cloud Host

1. **Choose a PHP Host** (e.g., Render with PHP Docker, Railway, Hostinger, or InfinityFree).
2. **Upload Files** to your web root (`public_html/` or container root).
3. **Set Environment Variables** in your host's dashboard:
   - `SUPABASE_URL`
   - `SUPABASE_PUBLISHABLE_KEY`
4. **Verify**:
   - Submit a test registration on `/registration/index.php` and confirm the new row appears in **Supabase Dashboard &rarr; Table Editor &rarr; `student_registrations`**.
