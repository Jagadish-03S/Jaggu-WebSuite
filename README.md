# Jaggu WebSuite

A complete, responsive full-stack web suite built with **HTML5, CSS3, JavaScript, jQuery, PHP, and MySQL** fulfilling both college programming assignments:

1. **Assignment 1 — Personal Portfolio & Resume Website** (8 pages: Home, About, Education, Technical Skills, Projects, Achievements, Printable Resume, Contact)
2. **Assignment 2 — Online Registration Application** (14-field registration form with jQuery client-side validation, PHP server-side validation, XSS-safe output escaping, optional MySQL persistence, and printable confirmation slip)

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
│   └── schema.sql
└── README.md
```

---

## Running Locally with XAMPP (Windows / macOS / Linux)

1. **Install XAMPP** (if not already installed) from [apachefriends.org](https://www.apachefriends.org/).
2. **Copy Project Folder**:
   - Copy `Jaggu-WebSuite` into your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\Jaggu-WebSuite`).
3. **Start Services**:
   - Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
4. **Set Up MySQL Database (Optional but Recommended)**:
   - Open `http://localhost/phpmyadmin` in your browser.
   - Click **Import** (or **SQL** tab) and run `database/schema.sql` to create the `jaggu_websuite` database and `registrations` table.
   - *Note:* If MySQL is not configured, `registration/process.php` still validates and displays the confirmation page gracefully.
5. **Open in Browser**:
   - Portfolio Home: `http://localhost/Jaggu-WebSuite/index.html`
   - Online Registration: `http://localhost/Jaggu-WebSuite/registration/index.php`

---

## Deploying to a PHP-Supported Cloud Host

1. **Choose a PHP + MySQL Host** (e.g., InfinityFree, 000webhost, Hostinger, Render with PHP Docker, or Railway).
2. **Upload Files**:
   - Upload the entire `Jaggu-WebSuite` contents to `public_html/` (or your web root).
3. **Configure Database**:
   - Create a MySQL database in your host's control panel and import `database/schema.sql`.
   - Update `$dbHost`, `$dbName`, `$dbUser`, and `$dbPass` in `registration/process.php` with your host's credentials.
4. **Verify**:
   - Visit your domain and test both the portfolio pages and the registration form submission.
