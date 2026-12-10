CS 305 - Task 12: Skeleton Project (Secure Login System with XAMPP)

Name: Sean Adams
Student ID: 903030373

Test credentials
Username: Sean
Password: password


How to set up and run
1. Install XAMPP and start Apache and MySQL from the XAMPP Control Panel.
2. Copy this folder to C:\xampp\htdocs\login_project
   (or /opt/lampp/htdocs/login_project on Linux/Mac).
3. Open http://localhost/phpmyadmin, go to the Import tab, choose setup.sql
   and click Import. This creates the user_auth database, the users table
   (id, username, password_hash) and the test user above.
4. Visit http://localhost/login_project/login.php and log in.

Files
login.php      Login form; posts to itself, checks the database, shows errors
dashboard.php  Session-protected page: "Welcome, [username]!" and Logout
logout.php     Destroys the session and returns to login.php
db.php         Shared MySQLi database connection
index.php      Redirects /login_project/ to login.php
style.css      Page styling (bonus)
setup.sql      Database, table and test user

Security notes
- Passwords are stored only as hashes and checked with password_verify().
  The test user's hash is compatible with PHP's password_hash().
- Queries use MySQLi prepared statements (no SQL injection).
- The session ID is regenerated after login, and all output is escaped
  with htmlspecialchars().
- The same error appears for a wrong username or a wrong password.

Reflection
This task showed me how the parts of a client-server application work together. 
The HTML form sends data to PHP, PHP retrieves the stored password hash from MySQL, and a session keeps the user logged in as they move between pages. 
The key lesson was to never store passwords in plain text, and to use prepared statements rather than building SQL queries directly from user input. 
The hardest part to grasp was session protection: each protected page must check the session on its own, or anyone could reach it just by typing its URL.