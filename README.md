# CO1707 – ULan Emporium (Assignment 2)

A PHP and MySQL web application built for the UCLan Students Union Shop.
This is the back-end extension of my Assignment 1 front-end project.

---

## Student Details

- **Name:** Saad Elahi
- **Student ID:** 21378648
- **Module:** CO1707 – Web Technologies
- **Vesta URL:** `https://vesta.uclan.ac.uk/~se21378648/`

---

## Login Details (for marking)

| Field | Value |
|-------|-------|
| Email | se21378648@uclan.ac.uk |
| Password | Test1234 |

> If the above does not work, please use register.php to create a new account.

---

## How to Run (Vesta)

1. Upload all files to public_html on Vesta
2. Import assignment2_fixed.sql using phpMyAdmin
3. Open db.php and update with your Vesta credentials
4. Visit https://vesta.uclan.ac.uk/~se21378648/

---

## How to Run (Local XAMPP)

1. Put all files in C:\xampp\htdocs\saad\
2. Import assignment2_fixed.sql in phpMyAdmin
3. In db.php set:
   - DB_USER = root
   - DB_PASS = (empty)
   - DB_NAME = ulan_shop
4. Visit http://localhost/saad/

---

## Pages

- index.php — homepage with live offers from database
- store.php — product listing with filter and search
- item.php — individual product page with reviews
- login.php — user login
- register.php — new user registration
- cart.php — shopping cart
- checkout.php — order placement
- logout.php — logs user out
- 404.php — custom error page

---

## What I Built

For Assignment 2 I extended my front-end project to connect to a MySQL database using PHP. The main things I added are:

- Database connection using MySQLi in db.php
- Homepage pulls live offers from tbl_offers
- Store page loads all products from tbl_products instead of a JS array
- Users can filter products by type and search by keyword using SQL LIKE
- Login system using PHP sessions with bcrypt password checking
- Registration form that hashes passwords before saving to the database
- item.php uses a GET variable to load the right product from the database
- Logged in users can post reviews which go into tbl_reviews
- Average star rating is calculated from all reviews for a product
- Cart is stored in PHP sessions instead of localStorage
- Checkout saves the order to tbl_orders and clears the cart
- Custom 404 error page set up via .htaccess

---

## Security

I tried to make the site as secure as I could. Here is what I used:

- Prepared statements with bind_param() on all database queries to stop SQL injection
- htmlspecialchars() on all output to stop XSS attacks
- password_hash() with PASSWORD_BCRYPT to store passwords safely
- password_verify() to check passwords on login
- session_regenerate_id() when a user logs in to stop session fixation
- Strong password rules on registration (8+ characters, uppercase, number)
- Generic error messages on login so you cant tell if an email exists

---

## Files

```
saad/
├── db.php               database connection
├── nav.php              shared navigation included on every page
├── index.php            homepage
├── login.php            login page
├── register.php         registration page
├── logout.php           logout
├── store.php            store with filter and search
├── item.php             product detail and reviews
├── cart.php             shopping cart
├── checkout.php         checkout
├── 404.php              custom 404 page
├── .htaccess            routes 404 errors
├── styles.css           all styling
├── assignment2_fixed.sql  database dump
└── images/              product and logo images
    ├── tshirts/
    ├── hoodies/
    ├── jumpers/
    └── Extras/
```

---

## Differences from Assignment 1

| Assignment 1 | Assignment 2 |
|---|---|
| Products hardcoded in JS array | Products loaded from tbl_products |
| Cart stored in localStorage | Cart stored in PHP session |
| No login or accounts | Full login and registration |
| Static HTML pages | Dynamic PHP pages |
| sessionStorage for item page | GET variable queries the database |
| SAVE10 discount code | GRAD25 promo code from tbl_offers |

---

## Resources I Used

- PHP Manual – https://www.php.net/manual
- W3Schools PHP – https://www.w3schools.com/php
- UCLan lab worksheets (Semester 2)
- Stack Overflow for specific syntax questions

---

## GitHub

https://github.com/11els899r-create/CO1707-Ulan-Emporium

---

## Notes

- No real payment is processed — checkout just saves the order to the database
- The video demo is submitted separately on Blackboard

