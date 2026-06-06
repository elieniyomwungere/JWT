# DevPro WorkSpace 🚀

[![Status](https://img.shields.io/badge/status-functional-success.svg)](#)
[![PHP](https://img.shields.io/badge/php-%3E%3D%207.4-8892BF.svg?logo=php)](#)
[![MySQL](https://img.shields.io/badge/mysql-%2300f.svg?logo=mysql&logoColor=white)](#)

DevPro WorkSpace is a secure PHP and MySQL authentication system. It implements modern security best practices including secure session handling, CSRF protection, and email-based password reset using PHPMailer.

---

## 📸 Interface Preview
*The application consists of a clean, dark-themed responsive user interface. Users can register a new account, log in, view a protected dashboard, log out, and request a password reset via email if they forget their password.*

---

## 🛠️ Technologies Used
- **Backend:** PHP >= 7.4 (with PDO & Native Sessions)
- **Frontend:** Vanilla HTML5, CSS3, JavaScript (ES6 Fetch API)
- **Database:** MySQL
- **Email Dispatch:** [PHPMailer](https://github.com/PHPMailer/PHPMailer)
- **Security:** CSRF Tokens, Secure Session Cookies, password_hash (bcrypt)

---

## 🌟 Key Features
- **User Registration & Login:** Safe authentication using PHP sessions.
- **CSRF Protection:** Anti-CSRF token verification on all POST requests.
- **Secure Sessions:** Hardened session cookies using `HttpOnly`, `SameSite=Strict`, and dynamic session regeneration.
- **Password Reset System:** Generates a secure, temporary, single-use token sent to the user's email, which automatically expires after 30 minutes.
- **Responsive Web Design:** Fully responsive dark/glassmorphic styled forms.

---

## 📋 Prerequisites
Ensure you have the following installed locally:
- [XAMPP](https://www.apachefriends.org/) (with Apache, PHP >= 7.4, and MySQL)
- [Composer](https://getcomposer.org/) (for dependency management)

---

## 💻 Local Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/elieniyomwungere/JWT.git
   cd JWT
   ```

2. **Install Composer dependencies:**
   Go to the `Backend` directory and run:
   ```bash
   cd Backend
   composer install
   ```

3. **Database Configuration:**
   - Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
   - Create a database named `oauth`.
   - Import the schema from [Backend/database.sql](file:///d:/Programs/xampp/htdocs/JWT/Backend/database.sql).

4. **Environment Variables:**
   - Rename `.env.example` in the root (or copy it to `Backend/.env`):
     ```bash
     cp .env.example Backend/.env
     ```
   - Fill in your local database credentials and Gmail SMTP settings in the `.env` file (refer to the environment variables section below).

5. **Start the Application:**
   - Place the project directory in your XAMPP `htdocs/` folder.
   - Start Apache and MySQL services in the XAMPP Control Panel.
   - Access the login page at: `http://localhost/JWT/Frontend/login.html`.

---

## 📂 Project Structure
```
JWT/
├── .env.example
├── .gitignore
├── README.md
├── Backend/
│   ├── config.php          # Database PDO connection setup
│   ├── csrf.php            # CSRF token generation & validation
│   ├── dashboard.php       # Protected dashboard HTML/PHP
│   ├── database.sql        # Database schema import script
│   ├── env.php             # Environment loader and fallback configuration
│   ├── forgotPassword.php  # Handles password reset email dispatch
│   ├── login.php           # User authentication handler
│   ├── logout.php          # Destroys session and cleans cookies
│   ├── register.php        # Inserts new users with hashed passwords
│   ├── resetPassword.php   # Validates token and updates user password
│   ├── sendEmail.php       # PHPMailer configuration wrapper
│   ├── composer.json       # Composer dependencies declaration
│   └── composer.lock       # Locked dependency versions
└── Frontend/
    ├── forgotpassword.html # Forgot password layout
    ├── frontend.js         # AJAX request sender & response handler
    ├── login.html          # Login layout
    ├── register.html       # Register layout
    ├── resetPassword.html  # Reset password layout
    └── style.css           # Styling using Vanilla CSS
```

---

## 🔒 Security Best Practices Implemented
- **Session Security:** 
  - Session IDs are regenerated upon successful login (`session_regenerate_id(true)`) to prevent Session Fixation.
  - Session cookies configured with `HttpOnly` (prevents access via JS) and `SameSite=Strict` (mitigates CSRF).
- **CSRF Protection:** 
  - Unique anti-CSRF token generated per session and validated against all state-changing `POST` requests.
- **Password Hashing:** 
  - Passwords are encrypted using PHP's native `password_hash()` implementing strong bcrypt cryptography.
- **SQL Injection Prevention:** 
  - All SQL queries use PDO prepared statements with parameterized queries.

---

## ⚙️ Environment Variables (`.env`)
Create a `.env` file in the `Backend/` folder with these variables:

| Variable | Description | Example / Default |
|----------|-------------|-------------------|
| `DB_HOST` | Database host | `localhost` |
| `DB_NAME` | Name of the database | `oauth` |
| `DB_USER` | Database username | `root` |
| `DB_PASS` | Database password | *(Empty on default XAMPP)* |
| `SMTP_HOST` | SMTP server host | `smtp.gmail.com` |
| `SMTP_USER` | SMTP username | `your-email@gmail.com` |
| `SMTP_PASS` | SMTP application password | `xxxx xxxx xxxx xxxx` |
| `SMTP_PORT` | Port for SMTP mailer | `587` |
| `SMTP_FROM` | Sender email address | `your-email@gmail.com` |
| `SMTP_FROM_NAME` | Display name for sender | `DevPro WorkSpace` |

---

## 🚀 Future Roadmap
- [ ] **Real JWT Integration:** Migrate from native session IDs to client-stored JSON Web Tokens.
- [ ] **Two-Factor Authentication (2FA):** Implement authenticator app checks (TOTP) or email OTP codes.
- [ ] **Rate Limiting:** Protect registration, login, and forgot-password routes from brute-force attacks.
- [ ] **Token Expiry Cleanup Scheduler:** Automate cleanup of expired tokens from the DB.

---

## 📄 License
This project is open-source and available under the [MIT License](LICENSE).
