# ULan Emporium – Assignment 2 (CO1707)

A full-stack PHP + MySQL web application for the UCLan Students' Union Shop.
This builds on the Assignment 1 front-end by adding a complete server-side back-end.

---

## Student Details

- **Name:** Saad Elahi
- **Student ID:** 21378648
- **Module:** CO1707 – Web Technologies
- **Server URL:** `https://vesta.uclan.ac.uk/~YOUR_USERNAME/` ← update this

---

## Dummy Login Credentials (for assessment)

| Field    | Value                    |
|----------|--------------------------|
| Email    | mbates5@uclan.ac.uk      |
| Password | (set via register.php or ask demonstrator) |

> The database ships with one user (`mbates5`) whose password is stored as a bcrypt hash.
> Use `register.php` to create a new account, or update the hash in the DB via phpMyAdmin.

---

## Setup Instructions (Vesta Server)

1. Upload all files to your Vesta public_html directory.
2. Import `assignment2.sql` via phpMyAdmin.
3. Open `db.php` and fill in your Vesta credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'seXXXXXXXX');   // your student username
define('DB_PASS', 'your_password');
define('DB_NAME', 'seXXXXXXXX');   // usually same as username
```

4. Visit `https://vesta.uclan.ac.uk/~seXXXXXXXX/`

---

## File Structure

```
/
├── db.php          # Database connection (singleton)
├── nav.php         # Shared navigation bar (include)
├── index.php       # Homepage — live offers + personalised greeting
├── login.php       # User login (bcrypt verification)
├── register.php    # User registration (bcrypt hashing)
├── logout.php      # Session destruction
├── store.php       # Product listing — DB-driven, filter + LIKE search
├── item.php        # Product detail — reviews, average score, post review
├── cart.php        # Shopping cart (PHP sessions)
├── checkout.php    # Order creation → tbl_orders
├── 404.php         # Custom 404 error page
├── .htaccess       # Routes 404 errors to custom page
├── styles.css      # Global stylesheet (original + Assignment 2 additions)
└── images/         # All product and logo images
```

---

## Features Implemented

### Core (Pass → Third)
- [x] PHP + MySQL database connection via `db.php`
- [x] Live offers fetched from `tbl_offers` on homepage
- [x] Basic login with session-based authentication
- [x] Personalised welcome message after login

### Lower-Second (50+)
- [x] Products loaded from `tbl_products` (no hardcoded JS array)
- [x] Filter by product type via dropdown (re-queries DB)
- [x] User registration with server-side validation

### Upper-Second (60+)
- [x] `item.php` — product loaded via `$_GET['id']` (replaces sessionStorage)
- [x] Reviews fetched from `tbl_reviews` with average star rating
- [x] Logged-in users can post reviews (inserted into `tbl_reviews`)

### First (70+)
- [x] Checkout saves order to `tbl_orders` (JSON product IDs)
- [x] Passwords stored with `bcrypt` (`PASSWORD_BCRYPT`)
- [x] Prepared statements used on every database query
- [x] `htmlspecialchars()` applied to all user-generated output
- [x] Strong password validation (min 8 chars, uppercase, number)
- [x] Session regeneration on login (prevents session fixation)

### High-First (80+)
- [x] Advanced LIKE keyword search across product title and description
- [x] Custom 404 page via `.htaccess`
- [x] Professional UI with no significant usability flaws

---

## Security Measures

| Technique | Where used |
|-----------|-----------|
| `password_hash(PASSWORD_BCRYPT)` | `register.php` |
| `password_verify()` | `login.php` |
| Prepared statements + `bind_param()` | All DB queries |
| `htmlspecialchars()` | All output from DB/user input |
| `filter_input(FILTER_VALIDATE_INT/FLOAT)` | `item.php`, `cart.php` |
| `session_regenerate_id(true)` | `login.php` on successful login |
| Generic error messages | `login.php` (doesn't reveal if email exists) |
| HTTP 404 response code | `404.php` |

---

## Changes from Assignment 1

| Original (A1) | Updated (A2) |
|---|---|
| `localStorage` / `sessionStorage` cart | PHP `$_SESSION` cart |
| Hardcoded JS product array | Products queried from `tbl_products` |
| Static `index.html` | `index.php` with live offers |
| Modal "View Details" | Dedicated `item.php` via GET |
| `SAVE10` discount code | `GRAD25` promo code (from DB offers) |
| `.html` file extensions | `.php` throughout |

---

## Notes

- No payment gateway is used — checkout means "create an order record"
- GitHub repo: ← add your URL here
- Video demo: ← add your URL here
