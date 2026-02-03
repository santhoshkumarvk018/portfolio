# Portfolio Project

This is a dynamic PHP/MySQL portfolio application with a custom CMS (Content Management System).

## Features

- **Public Frontend**: Responsive, modern design with 3D background (Three.js) and animations (GSAP).
- **Admin Panel**: Secure dashboard to manage content.
- **Dynamic Content**: Edit "About Me", "Hero Title", and "Projects" directly from the admin panel.
- **Contact Form**: Functional contact form with database storage.

## Setup Instructions

1. **Database Setup**
   - Create a database named `portfolio_db`.
   - Import the schema from `db_schema.sql`.

2. **Configuration**
   - Check `config/db.php` if you need to change database credentials (default: root/empty).

3. **Access**
   - Public Site: `http://localhost/portfolio/public/`
   - Admin Panel: `http://localhost/portfolio/admin/`

## Admin Credentials

- **Username**: `admin`
- **Password**: `admin123`

## Directory Structure

- `admin/`: Admin panel files.
- `public/`: Public facing assets (CSS, JS, Index).
- `includes/`: Helper functions.
- `config/`: Database connection.
