# ROKY Holdings (PVT) Ltd. — Full-stack website

A responsive corporate website built with HTML, CSS, JavaScript, PHP and MySQL.

## Requirements
- PHP 8.0+
- MySQL 5.7+ / MariaDB
- Apache (XAMPP is recommended for local development)

## Setup with XAMPP
1. Copy the `roky-holdings-website` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and create a database named `roky_holdings`.
4. Import `database.sql` into that database.
5. Open `config/database.php` and update the database username/password if yours differ.
6. Visit `http://localhost/roky-holdings-website/setup_admin.php` once to create the first administrator.
7. Sign in at `http://localhost/roky-holdings-website/admin/login.php`.
8. **Delete `setup_admin.php` after creating the administrator.**

## Initial admin credentials
- Email: `admin@rokyholdings.lk`
- Password: `ChangeMe@123`

Change the password immediately after first login. The starter admin page currently provides secure login/logout and project management.

## Before publishing
- Company contact details, address and the verified LinkedIn company page are configured in `includes/site_data.php`. Confirm them with the company before publishing.
- Add only verified company projects and approved photographs. The Media page contains structured sections ready for approved company updates.
- Add the company's real logo and approved project photographs.
- Configure HTTPS, strong database credentials, backups and production error logging.
- Restrict upload permissions and review uploaded files before deployment.
- Delete `setup_admin.php` after setup.

## Navigation and company information update
- The Services menu is grouped into Water Treatment, Wastewater Management and Civil Construction, with the subtopics reflected on `services.php`.
- The Media menu links to Product Introductions, Awards, Exhibitions and Training Programs on `media.php`.
- Footer details use the contact information shown on the official company website. The LinkedIn link is the company page found during review. Other social profiles are intentionally not guessed; add them only after confirming the official URLs.
