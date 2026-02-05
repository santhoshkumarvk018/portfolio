# Dynamic Portfolio & Admin CMS

A professional, dynamic portfolio website built with **PHP** and **MySQL**. This project features a fully functional **Admin CMS** to manage projects, messages, and site settings, along with a modern, responsive frontend using **Glassmorphism** design principles.

![Portfolio Preview](https://via.placeholder.com/800x400?text=Portfolio+Preview+Coming+Soon)

## 🚀 Features

### Core Portfolio

* **Dynamic Content**: All sections (Projects, About, Skills) are managed via the database.
* **Modern UI/UX**: Glassmorphism design, smooth scroll animations, and responsive layout.
* **Dark/Light Mode**: User-toggleable themes with persistent preference storage.
* **Contact Form**: integrated messaging system that saves inquiries to the database.

### Admin Panel (`/admin`)

* **Dashboard**: Overview of recent messages and projects.
* **Project Management**: Add, edit, and delete projects (Title, Description, Images, Links).
* **Message Center**: View and manage contact form submissions.
* **Site Settings**: Configure hero text, about section, and global themes.

## 🛠️ Tech Stack

* **Frontend**: HTML5, CSS3 (Variables, Flexbox/Grid), JavaScript (Vanilla).
* **Backend**: PHP 7.4+.
* **Database**: MySQL / MariaDB.
* **Server**: Apache (via XAMPP/WAMP or similar).

## 📦 Installation & Setup

1. **Clone the Repository**

    ```bash
    git clone https://github.com/santhoshkumarvk018/portfolio.git
    cd portfolio
    ```

2. **Database Setup**
    * Create a new MySQL database named `portfolio_db`.
    * Import the schema from `db_schema.sql`:

        ```bash
        mysql -u root -p portfolio_db < db_schema.sql
        ```

    * *Note: The schema creates a default admin user.*
        * **Username**: `admin`
        * **Password**: `admin123`

3. **Configure Connection**
    * Check `config/db.php` to ensure database credentials match your local environment (default is usually `root` with no password for XAMPP).

4. **Run the Application**
    * Place the project folder in your web server's root (e.g., `htdocs` for XAMPP).
    * Access the public site: `http://localhost/portfolio/public/`
    * Access the admin panel: `http://localhost/portfolio/admin/`

## 📂 Project Structure

```
portfolio/
├── admin/              # Admin dashboard & management scripts
├── config/             # Database connection & configuration
├── includes/           # Helper functions & shared logic
├── public/             # Public-facing frontend (CSS, JS, Images)
│   ├── index.php       # Main portfolio page
│   └── css/            # Stylesheets
├── db_schema.sql       # Database creation script
└── README.md           # Project documentation
```

## 🔮 Future Enhancements (Roadmap)

* [ ] **Resume Download**: Button to download CV/Resume.
* [ ] **Blog Section**: Integrated blog with markdown support.
* [ ] **REST API**: Expose project data via JSON endpoints.
* [ ] **Automated Deployment**: CI/CD pipelines.

## 🤝 Contributing

Contributions are welcome! Please fork the repository and submit a pull request.

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
