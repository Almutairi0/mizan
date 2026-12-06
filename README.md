# Mizan: Personal Budget & Expense Tracker

SENG 362 Group Project, Option 2 (Banking).
Team: Abdullah Almutairi (202303334, [@Almutairi0](https://github.com/Almutairi0)), Abdulaziz Altamimi (202206021, [@mr9ala6h](https://github.com/mr9ala6h)).

Mizan (Arabic for "balance") is a responsive web app where a user logs in, records income and
expenses, sets a monthly budget for each category, and sees the month's balance.

## Features

- Register, log in, log out (bcrypt password hashes, session ID regenerated at login)
- Transactions: full create, read, update, delete, with filters by month, type, category and search
- Categories: create, read, update, delete, with an optional monthly budget for expense categories
- Dashboard: monthly income, expenses and balance, budget progress bars, recent transactions
- Validation in the browser (JavaScript) and again on the server (PHP)
- Responsive layout: on phones the menu collapses and tables turn into cards
- Security: PDO prepared statements, CSRF token on every POST, escaped output, per-user queries

## Tech stack

HTML5, CSS3, vanilla JavaScript, PHP 8.1+, MySQL 8 or MariaDB 10. No frameworks or Composer packages.

## Architecture (MVC)

```
public/                 Web root, the only folder the browser should reach
  index.php             Front controller: session, security headers, routing
  assets/css/style.css
  assets/js/validation.js
app/
  config/config.php     Database settings
  core/                 App (router), Controller (base), Database (PDO), support (Auth, Csrf, Flash, helpers)
  models/               User, Category, Transaction: all SQL and validation rules
  controllers/          Auth, Dashboard, Transaction, Category, Error
  views/                layouts/, auth/, dashboard/, transactions/, categories/, errors/
database/schema.sql     Creates the database, tables and demo data
tests/smoke_test.sh     16 automated HTTP tests
docs/                   Git workflow and Lighthouse improvement notes
```

URLs look like `index.php?page=transactions&action=edit&id=3`. The router only calls public methods
declared on a controller, so every page and action is explicit.

## Setup with XAMPP (Windows, macOS or Linux)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL** from the control panel.
2. Copy this project folder into `htdocs` and name it `mizan`
   (for example `C:\xampp\htdocs\mizan`).
3. Open <http://localhost/phpmyadmin>, choose the **Import** tab, select `database/schema.sql`, and click **Import**.
   This creates the `budget_tracker` database with demo data.
4. If your MySQL user is not `root` with an empty password, edit `app/config/config.php`.
5. Open <http://localhost/mizan/public/> (or just <http://localhost/mizan/>, which redirects there).
6. Log in with the demo account: **demo@mizan.test** / **Demo@1234**, or create a new account.

### Alternative: PHP built-in server

```bash
mysql -u root -p < database/schema.sql
php -S localhost:8000 -t public
```

Then open <http://localhost:8000>. Database settings can also come from environment variables
(`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`).

## Running the tests

Start the app, then run (Git Bash on Windows works):

```bash
BASE=http://localhost/mizan/public bash tests/smoke_test.sh
```

It prints PASS or FAIL for each of the 16 test cases (login, CRUD, validation, CSRF, XSS, data
isolation, logout). Re-import `database/schema.sql` for a clean run.

## Git workflow

- `main` only receives merged pull requests.
- One branch per feature, for example `feature/core-mvc` or `feature/js-validation`.
- The other team member reviews and approves each pull request before it is merged.
- Step-by-step commands, branch owners and file lists: [`docs/git-workflow.md`](docs/git-workflow.md).

## Database

| Table | Purpose |
| --- | --- |
| `users` | Accounts: name, unique email, password hash |
| `categories` | Each user's income and expense categories, optional `monthly_limit` |
| `transactions` | Amount (> 0), date, description, linked to a user and a category |

Deleting a user deletes their data (`ON DELETE CASCADE`). A category that still has
transactions cannot be deleted (`ON DELETE RESTRICT`, also checked in the app).
