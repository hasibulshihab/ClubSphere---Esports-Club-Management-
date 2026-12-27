ClubSphere MVC - Updated Setup Instructions

1. Extract the ClubSphere_MVC folder into your XAMPP htdocs directory.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin and import database.sql for a fresh installation.
4. If you are upgrading an existing database, keep your existing data and run
   database_updates.sql ONCE in phpMyAdmin. It adds the profile-image and
   product-accounting columns required by the new features. Do not run those
   ALTER statements a second time.
5. Open model/db.php and update the MySQL host, username, password and database
   name if your local settings are different.
6. Visit http://localhost/ClubSphere_MVC/ and register/login as usual.

Updated Features
- Dashboard: live member count, calculated fund balance and upcoming events.
- Members: existing add/view/edit/delete features, CSV import and export, plus
  a downloadable CSV template. CSV headers must be Name, Email, Phone, Role, Status.
- Events: existing CRUD with expandable detail rows using the plus control.
- Recruitment: redesigned to use the same sidebar, management panel, form fields,
  spacing and typography as the other management pages; recruitment cards show
  session details and expandable notes.
- Fund & Accounting: income/expense ledger, balance/income/expense summaries,
  product/item name, quantity, unit price and automatically calculated line total,
  expandable transaction details, and a four-function quick calculator.
- Inventory: existing CRUD with expandable notes/details using the plus control.
- Settings: change username, reset password and upload a profile picture (JPG,
  PNG or WEBP, maximum 3 MB). Profile image is stored in assets/uploads and shown
  in the dashboard admin identity area.
- UI: subtle page/card/table animations, hover transitions, responsive refinements
  and reduced-motion accessibility support.

MVC Structure
- model/db.php: procedural MySQLi database connection.
- model/clubModel.php: procedural model functions and prepared statements.
- controller/clubController.php: request handling, validation, session messages,
  redirects and member CSV import/export.
- view/: PHP pages and HTML forms.
- assets/: CSS, JavaScript, images, CSV template and profile upload directory.
- database.sql: complete schema for fresh installs.
- database_updates.sql: one-time schema migration for existing installs.

Implementation Notes
- The project remains in the original procedural PHP MVC format; no framework or
  class-based rewrite was introduced.
- Existing members, events, inventory, recruitment sessions and fund transactions
  are preserved by the upgrade migration.
- Passwords use password_hash() and password_verify().
- Registration remains open for this academic demo. Restrict registration and
  review authorization before any public deployment.
- This is an academic project build, not a hardened production deployment.
