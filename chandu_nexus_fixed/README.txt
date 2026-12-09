CHANDU NEXUS - FIXED OOP MYSQLI PROJECT
=======================================

REQUIREMENTS
- XAMPP with Apache, MySQL and PHP MySQLi enabled
- Python 3 (only for the optional Python batch collector)
- Internet connection for Bootstrap, Chart.js and Google Fonts CDN

INSTALLATION
1. Copy the complete chandu_nexus folder into your XAMPP htdocs folder:
   C:\xampp\htdocs\chandu_nexus\

2. Start Apache and MySQL from XAMPP Control Panel.

3. Check the MySQL port shown in XAMPP. Open config.php and set $port:
   - 3306 if XAMPP shows 3306
   - 3307 if XAMPP shows 3307
   Also set the correct MySQL username/password if yours are different.

4. Open phpMyAdmin:
   http://localhost/phpmyadmin
   Choose Import, select database.sql, and click Import/Go.
   The SQL file creates the chandu_nexus database and items table.

5. Open the dashboard in your browser:
   http://localhost/chandu_nexus/

FEATURES
- Add an inventory item without reloading the page
- Delete an item after confirmation
- View total records and latest item
- View item activity for the last seven days
- Optional Python script to submit multiple items to the PHP API

PYTHON BATCH COLLECTOR
Open Command Prompt and run:
  cd C:\xampp\htdocs\chandu_nexus\python
  python collect_items.py

The script uses Python's standard library; no pip packages are required.

TROUBLESHOOTING
- Database connection failed: verify MySQL is running, the port in config.php,
  database name, username and password.
- Unknown database/table: import database.sql in phpMyAdmin.
- 404 for API: confirm api/items.php exists inside the project folder.
- CSS/JS missing: keep the assets folder and its files in the same project.
- Do not open index.php by double-clicking. Always use the localhost URL.

TECHNOLOGY NOTE
This version consistently uses OOP MySQLi (not PDO) for all PHP database work.
The API uses prepared statements. The project is for local learning; before
public deployment add login/authentication, CSRF protection, authorization,
rate limiting and production-grade error handling.
