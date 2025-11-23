 

**Book Rental Website**

This is a compact Book Rental web application built with PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap. It provides basic user-facing rental flows (browse, search, view, rent), user authentication, profile management, contact form, and an admin area to manage books, categories, users and orders.

**Quick Links**
- Project root: `.`
- Main public files: `index.php`, `book.php`, `bookCategory.php`, `search.php`, `checkout.php`, `SignIn.php`, `register.php`, `myOrder.php`, `profile.php`, `contactUs.php`
- Admin panel: `Admin/` (login.php, books.php, manageBooks.php, categories.php, orders.php, users.php, etc.)
- Database schema & seed: `Database/mini_project.sql`

**Features**

- **Browse Books**: Homepage lists new arrivals and most viewed books.
- **Book Categories**: Browse books by category (`bookCategory.php`).
- **Search**: Search books by title or author (`search.php`).
- **Book Detail & Rent**: View book details, choose rental duration, and proceed to checkout (`book.php` → `checkout.php`).
- **User Auth**: Register (`register.php`), Sign In (`SignIn.php`), and Logout (`logout.php`).
- **Profile**: Edit profile after confirming password (`profile.php`).
- **Checkout & Orders**: Place orders (COD supported), order saved to `orders` and `order_detail`, book quantity updated. View and cancel your orders (`myOrder.php`).
- **Contact Form**: Users can submit contact messages stored in `contact_us` table (`contactUs.php`).
- **Admin Panel**: Manage categories, books (add/edit/delete), users (delete), and orders (change status). Admin can mark books as "Most Viewed" and toggle active/inactive states.
- **UI Utilities**: Dark mode toggle, scroll-to-top button, responsive layout using Bootstrap.

**Database**

The SQL file `Database/mini_project.sql` contains the schema and seed data for tables including `users`, `admin`, `books`, `categories`, `orders`, `order_detail`, `order_status`, and `contact_us`.

Important tables:
- `users` — application users (passwords stored as MD5 in this project).
- `admin` — admin credentials.
- `books` — book metadata (ISBN, author, rent, security deposit, qty, best_seller flag).
- `orders` / `order_detail` — orders and ordered book records.
- `order_status` — status mapping used by admin.


**Quick Setup (local)**

1. Create and import the database:

```bash
# create database (if not already)
mysql -u root -p -e "CREATE DATABASE mini_project;"
# import schema and seed
mysql -u root -p mini_project < Database/mini_project.sql
```

2. Configure DB and paths in `connection.php` (project root or `Admin/connection.php` depends on usage):

- Open `connection.php` and update the MySQL connection if needed (user, password, host, database name).
- Verify `SITE_PATH` constant matches your host. Example for local dev using built-in PHP server: `const SITE_PATH = 'http://localhost:8000/';`

3. Serve the project (one option — PHP built-in server):

```bash
# from project root
php -S localhost:8000
```

Then open `http://localhost:8000/index.php` in your browser.

Alternatively use XAMPP/WAMP: place the project folder in `htdocs` and access via `http://localhost/<folder>`.

**Admin**

- Admin panel is located in the `Admin/` folder. Use credentials from the seeded `admin` table in `Database/mini_project.sql` or add a new admin record.

**Configuration Notes**

- `connection.php` sets some constants used for image upload and serving:
	- `BOOK_IMAGE_SERVER_PATH` — server path where uploaded book images are stored.
	- `BOOK_IMAGE_SITE_PATH` — URL path used to reference images in pages.

- Adjust these if your environment serves the project from a different document root or URL.

**Security & Caveats**

- Passwords: User and admin passwords are stored using MD5 — this is insecure. For production, replace with `password_hash()` and `password_verify()`.
- SQL queries: Many queries use concatenated variables. Switch to prepared statements (MySQLi prepared statements or PDO) to prevent SQL injection.
- File uploads: `manageBooks.php` accepts uploads without strict validation. Add file type/size checks before moving uploaded files.
- CSRF protection is not implemented; consider adding CSRF tokens for all state-changing forms.

**Possible Improvements**

- Migrate password storage to `password_hash()` / `password_verify()`.
- Replace inline SQL concatenation with prepared statements.
- Add server-side validation for uploads and stronger input validation.
- Implement password reset and email notifications.
- Add pagination for book lists and searches.

**Contributing & License**

This project was developed as a mini-project for learning purposes. Forks and personal use are allowed, but do not use this project for commercial usage without consent from the author. See repository owner for detailed licensing.

If you'd like, I can:
- Open a PR to convert MD5 passwords to `password_hash()` in auth flows.
- Scan and highlight all SQL concatenation spots to prioritize prepared-statement fixes.
- Add a basic `.env`-style config and update `connection.php` to read environment variables.

---

If you want, I'll commit this `README.md` and then optionally implement one of the cleanup improvements above. Which should I do next?


