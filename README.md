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
6. Sign in at `http://localhost/roky-holdings-website/admin/login.php` using an administrator account provisioned securely for your environment.

### Admin password recovery
- Import the updated `database.sql` to create the password-reset token table on an existing installation.
- Configure `ROKY_BASE_URL` as the site's full base URL (use HTTPS in production) and `ROKY_PASSWORD_RESET_FROM` as a valid sender email address in the PHP web-server environment.
- Configure PHP `mail()` with a working mail transport. The reset page uses expiring, single-use tokens and displays the same confirmation whether or not an account matches the submitted email.
- Reset requests are limited to one email per account per minute. New passwords must contain at least 12 characters.

### Updating an existing installation
Import the updated `database.sql` into the existing `roky_holdings` database. Its `CREATE TABLE IF NOT EXISTS` statements preserve existing projects and enquiries while creating the media, project-rating, and admin password-reset tables. The two current YouTube videos are inserted only when their IDs are not already present. If the existing `media_items` table has the legacy `category`, `youtube_url`, and `thumbnail` columns, run `database_upgrade_legacy.sql` once before importing `database.sql`; it preserves the legacy fields and maps existing entries into the new media format.

### Managing Media content and project ratings
- In the admin dashboard, add product videos with a YouTube link, awards with an image and title, exhibition updates with a banner and description, or training programmes with a title and details. JPG, PNG and WEBP uploads are limited to 5 MB.
- Visitors can submit a 1–5 star rating for each project and update it during the same browser session. The site stores an anonymous hash of that session for one rating per project; ratings reset if the browser session expires.
- The home page shows project average ratings and links to the full Projects page.

## Before publishing
- Company contact details, address and the verified LinkedIn company page are configured in `includes/site_data.php`. Confirm them with the company before publishing.
- Add only verified company projects and approved photographs. The Media page contains structured sections ready for approved company updates.
- Add the company's real logo and approved project photographs.
- Configure HTTPS, strong database credentials, backups and production error logging.
- Restrict upload permissions and review uploaded files before deployment.

## Navigation and company information update
- The Services menu is grouped into Water Treatment, Wastewater Management and Civil Construction, with the subtopics reflected on `services.php`.
- The Media menu links to Product Introductions, Awards, Exhibitions and Training Programs on `media.php`.
- Footer details use the contact information shown on the official company website. The LinkedIn link is the company page found during review. Other social profiles are intentionally not guessed; add them only after confirming the official URLs.
