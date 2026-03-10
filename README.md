SETUP ON XAMPP / LINUX

1. Put the folder in:
   /opt/lampp/htdocs/shepherd-demo

2. Start XAMPP:
   sudo /opt/lampp/lampp start

3. Open phpMyAdmin:
   http://localhost/phpmyadmin

4. Create/import the database:
   - create a database called: shepherd_demo
   - import db.sql

5. Open the demo:
   http://localhost/shepherd-demo/

WHAT THIS DEMO DOES

- loads a dashboard page in PHP
- reads a demo user from MySQL
- if the user has not completed the tour, it auto-starts
- when the user clicks Finish, JavaScript sends POST data to PHP
- PHP updates MySQL so the tour does not auto-run next time
- Reset Tour changes it back to incomplete

GOOD NEXT UPGRADES

- add real login/session support
- create different tours for different pages
- store step progress, not just completed/not completed
- add admin UI to create tours from the database
- attach tours to MediaWiki or WordPress-style dashboards