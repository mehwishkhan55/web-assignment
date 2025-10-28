Student Attendance Management (Plain PHP) - Clean Build
-----------------------------------------------------
Drop the 'attendance_clean' folder into your XAMPP htdocs (rename to 'attendance' if you like).
Start Apache & MySQL, then:
  1) Import init.sql in phpMyAdmin OR run setup.php once via browser to auto-create DB entries.
  2) Run setup.php (http://localhost/attendance_clean/setup.php) to create a default teacher and sample data.
  3) Login with the default teacher created by setup.php:
     Email: teacher@example.com
     Password: 12345
Notes:
  - Default DB settings are in config.php (host=127.0.0.1, user=root, pass=''). Change if needed.
  - Teachers create classes and add students (students are assigned a class when added).
  - Student default password when created: student123
