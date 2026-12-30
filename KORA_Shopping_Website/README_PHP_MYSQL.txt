SHOP EASE / ShopEase - PHP + MYSQL COLLEGE PROJECT BACKEND
====================================================

This package adds a PHP/PDO + MySQL backend API to the existing storefront.
Database tables: users, contact_messages, orders, order_items.
Security: prepared statements, password_hash/password_verify, PHP sessions,
session ID regeneration on login, input validation and JSON responses.

INSTALLATION (XAMPP)
1. Install XAMPP and start Apache and MySQL.
2. Extract this complete project folder into C:\xampp\htdocs\shopease
   (Linux XAMPP: /opt/lampp/htdocs/shopease).
3. Open http://localhost/phpmyadmin
4. Import database.sql. It creates shopease_db and its tables.
5. Open config/database.php. Default XAMPP credentials are root and blank
   password. Change $user and $pass if your MySQL setup differs.
6. Open the website using http://localhost/shopease/index.html.
   Do NOT open the HTML file directly using file://; PHP requires Apache.
7. API endpoint: http://localhost/shopease/api/index.php?action=me
   (returns a login-required JSON response until logged in).

BACKEND API ACTIONS
POST register       JSON: {fullName,email,password}
POST login          JSON: {email,password}
GET  me             Current logged-in account
POST profile        JSON: {fullName,phone,address,city,postalCode,state}
POST logout         Ends the PHP session
POST contact        JSON: {fullName,email,phone,subject,message}
GET  orders         Lists logged-in user's orders
POST place-order    JSON: {total,items:[{name,quantity,price}]}

PROJECT DEMONSTRATION
- Register two accounts and verify unique email enforcement in users.
- Login/logout and show PHP session based authentication.
- Submit a contact form and show contact_messages in phpMyAdmin.
- Insert an order through place-order and show orders/order_items.
- Explain password hashing and prepared statements in viva.

NOTE
The storefront's account registration/login, profile updates and contact enquiries
are connected to the PHP API. Signed-in checkout orders are saved to MySQL.
Product catalogue, cart and wishlist are still browser-side demo features.
The checkout uses a demonstration payment form; it does NOT charge a real card or
process real UPI payments. Never enter real payment credentials in this college demo.
