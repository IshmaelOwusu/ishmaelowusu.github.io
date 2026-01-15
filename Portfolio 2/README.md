# Portfolio 2 PHP Project

## Setup & Deployment

1. **Clone the repository:**
   ```bash
   git clone https://github.com/yourusername/your-repo.git
   ```
2. **Create the database and users table:**
   - Import this SQL in your MySQL database:
     ```sql
     CREATE TABLE users (
         id INT AUTO_INCREMENT PRIMARY KEY,
         username VARCHAR(50) NOT NULL UNIQUE,
         password VARCHAR(255) NOT NULL,
         role VARCHAR(20) NOT NULL DEFAULT 'admin',
         created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
     );
     ```
3. **Configure database credentials:**
   - Copy `config/db.php.example` to `config/db.php` and fill in your DB details.
   - Never commit your real `db.php` to GitHub.
4. **Set up file permissions:**
   - Make sure the `images/` folder is writable by the web server.
5. **Access the site:**
   - Visit `/admin/register_admin.php` to create your first admin user, then delete that file.
   - Log in at `/admin/login.php`.

## Security Notes
- Never commit real credentials or setup scripts.
- Always use HTTPS in production.
- See DEPLOYMENT.md for more security tips.

---

Feel free to open issues or pull requests for improvements!
