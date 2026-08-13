ARGENTSPHERE LOCALHOST/XAMPP FIX
================================

1. Extract this package to:
   C:\xampp\htdocs\argentsphere

2. Start Apache and MySQL in XAMPP.

3. Open:
   http://localhost/argentsphere/localhost_setup.php

4. Keep the default values unless you added a MySQL root password:
   Host: localhost
   Port: 3306
   Database: silverworks_login
   Username: root
   Password: blank

5. Click Create / Repair Local Database.

6. Open:
   http://localhost/argentsphere/login.php

The application now selects local XAMPP credentials automatically on localhost
and production credentials automatically on a real domain.

For GoDaddy, upload the separate argentsphere.zip live package. It excludes the
local SQL database and localhost installer.
