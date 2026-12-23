EduManage - Student Management System (PHP + MySQL edition)

Features added:
1. Server-side student Registration and Login.
2. MySQL database connection using mysqli prepared statements.
3. Passwords saved using password_hash() and checked with password_verify().
4. PHP session login state, session ID regeneration after login, protected dashboard, and logout.
5. Remember Me cookie (remember_user) lasting 30 days; stores the email only, not the password.
6. HttpOnly and SameSite=Lax cookie settings.

SETUP IN XAMPP
1. Extract this folder into C:\xampp\htdocs\EduManage_Complete_Project
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Click Import, select database.sql from this project, and click Import/Go.
   (Alternatively, open the SQL tab and run the contents of database.sql.)
5. Check config.php. Default XAMPP MySQL user is root with a blank password. Change it if yours differs.
6. Visit http://localhost/EduManage_Complete_Project/register.php
7. Create an account, then login at /login.php. Successful login opens /dashboard.php.
8. Click Log Out to destroy the PHP session.

SESSION-COOKIES TEST
- Log in, then press F12 > Application > Cookies > http://localhost. You should see PHPSESSID.
- If Remember Me is checked, you should also see remember_user. It stores the email only.
- Close the browser session or click Log Out to test session behavior. The remember cookie can prefill the email on the login form, but does not automatically authenticate the user.

IMPORTANT
- Run through localhost/XAMPP, not by opening PHP files directly with file:// or Live Server.
- The original static admin.html dashboard remains a front-end demo using LocalStorage. The new dashboard.php is the authenticated PHP-session page for this assignment.
- This is a coursework starter. Use HTTPS and additional protections before production use.
