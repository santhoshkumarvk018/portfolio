# Portfolio Website

A modern, single-page portfolio website built with **PHP** and **MySQL**, featuring a recruiter-friendly dark theme, glassmorphism UI, and interactive GSAP animations.

## 🚀 Features

- **Single Page Application**: Seamless scroll navigation between Hero, About, Skills, Projects, Experience, and Contact sections.
- **Dynamic Content**: Managed via a custom **Admin Panel** (Projects, Experience, Site Settings).
- **Modern UI/UX**:
  - Dark Theme (Deep Charcoal & Electric Blue).
  - Glassmorphism cards and sticky navigation.
  - Responsive Grid layouts.
- **Interactive**:
  - **Antigravity Particle Background** (Three.js).
  - GSAP Scroll Animations.
  - Magnetic Buttons & Custom Cursor.
- **Modular Codebase**: Clean PHP structure using partials for maintainability.

## 🛠️ Installation

1. **Clone the Repo**:

    ```bash
    git clone https://github.com/yourusername/portfolio.git
    ```

2. **Database Setup**:
    - Create a valid MySQL database (e.g., `portfolio_db`).
    - Import `db_schema.sql` to create the necessary tables.
3. **Config**:
    - Rename `config/db.example.php` to `config/db.php`.
    - Update database credentials (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
4. **Run**:
    - Host via XAMPP/Apache.
    - Navigate to `http://localhost/portfolio/public/`.

## 📂 Project Structure

```text
/portfolio
├── admin/              # Admin CMS (Protected)
├── config/             # Database connection
├── public/             # Public Frontend
│   ├── css/            # Styles (Variables, Glassmorphism)
│   ├── js/             # Scripts (GSAP, Three.js)
│   ├── partials/       # Reusable View Components (Header, Hero...)
│   └── index.php       # Main Entry Point
├── includes/           # Helper Functions
└── db_schema.sql       # Database Structure
```

## 🎨 Customization

- **Colors**: Edit CSS variables in `public/css/style.css` (`--primary-color`, `--bg-color`).
- **Content**: Log in to `/admin` to update Text, Projects, and Experience.

## 📝 License

MIT License.
