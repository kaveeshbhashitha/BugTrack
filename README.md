# QA Test Case & Bug Manager

Lightweight internal QA tool built with plain PHP, Bootstrap 5, JavaScript-ready UI, and MySQL.

## Features
- Project management
- Test case CRUD, filters, bulk status update, detail page
- CSV import for test cases (project-wise)
- Bug CRUD, severity/status filters, linked test case
- Evidence upload (`png/jpg/jpeg/pdf`) to `uploads/`
- Dashboard with execution and bug metrics
- Export for test cases and bugs: CSV, Excel (`.xlsx`), PDF, HTML
- Simple login with session auth and roles

## Folder Structure
- `config/`
- `models/`
- `controllers/`
- `views/`
- `uploads/`
- `exports/`

## Setup
1. Create DB and tables:
   - Import `database.sql`
2. Update DB credentials in `config/database.php`.
3. Install dependencies:
   - `composer install`
4. Serve app:
   - `php -S localhost:8000`
5. Open:
   - `http://localhost:8000/index.php?route=login`

## Default Login
- Email: `admin@local.test`
- Password: `admin123`

## Test Case CSV Import
- Go to `Test Cases` -> `Import Test Cases from CSV`.
- Select a target project and upload a `.csv`.
- Expected headers:
  - `title,description,preconditions,steps,expected_result,actual_result,status,priority`
- Allowed statuses:
  - `New`, `Testing`, `Pass`, `Fail`
