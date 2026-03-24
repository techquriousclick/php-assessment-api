# Employee Management API — Assessment Starter Project (PHP)

A simple REST API built with **plain PHP** (no framework) using an **in-memory data store**.
No database, no Composer setup required. Just start a PHP server and code.

---

## Quick Start

### Option 1 — PHP Built-in Server (Recommended)

```bash
# 1. Clone the repository
git clone <repo-url>
cd php-assessment-api

# 2. Start the built-in PHP development server
php -S localhost:5000 -t public/
```

Server runs at: `http://localhost:5000`

### Option 2 — XAMPP / WAMP / MAMP

1. Copy the project folder into your `htdocs` (XAMPP) or `www` (WAMP) directory
2. Make sure `mod_rewrite` is enabled in Apache
3. Access via `http://localhost/php-assessment-api/public/api/employees`

---

## Project Structure

```
php-assessment-api/
├── public/
│   ├── index.php              # Entry point — router lives here
│   └── .htaccess              # Apache rewrite rules (for XAMPP/WAMP)
├── controllers/
│   └── employee_controller.php  # Request handling & response logic
├── data/
│   └── employee_store.php     # In-memory data store (no DB needed)
├── .gitignore
└── README.md
```

> **Note:** Data resets every time the server restarts. This is expected behaviour for this assessment.

---

## Existing API Endpoints

These endpoints are already implemented and working. **Do not modify their existing behaviour.**

| Method | Endpoint                  | Description                 |
|--------|---------------------------|-----------------------------|
| GET    | `/api/employees`          | Get all employees           |
| GET    | `/api/employees/{id}`     | Get a single employee       |
| POST   | `/api/employees`          | Create a new employee       |
| PUT    | `/api/employees/{id}`     | Update an existing employee |
| DELETE | `/api/employees/{id}`     | Delete an employee          |

---

### Sample Requests

**Create Employee**
```http
POST /api/employees
Content-Type: application/json

{
  "name": "Vikram Shah",
  "email": "vikram.shah@example.com",
  "department": "Engineering",
  "salary": 50000
}
```

**Update Employee**
```http
PUT /api/employees/1
Content-Type: application/json

{
  "name": "Vikram Shah",
  "salary": 55000
}
```

---

### Response Format

All API responses follow this consistent structure:

```json
{
  "success": true,
  "message": "Optional message here",
  "data": {}
}
```

Error responses:
```json
{
  "success": false,
  "message": "Descriptive error message here"
}
```

---

## Seed Data

The following employees are pre-loaded when the server starts:

| ID | Name          | Department  | Salary |
|----|---------------|-------------|--------|
| 1  | Aisha Patel   | Engineering | 45000  |
| 2  | Rohan Mehta   | Marketing   | 38000  |
| 3  | Sneha Joshi   | Design      | 42000  |

---

## Your Assessment Tasks

You are required to extend this API by implementing the features described in the assessment document provided to you.

**Where to add your code:**
- New handler functions → `controllers/employee_controller.php`
- New route definitions → `public/index.php` (in the router section marked with TODO)
- Data structure changes → `data/employee_store.php`

**General guidelines:**
- Keep existing APIs working — do not break them
- Follow the existing folder and file structure
- Use meaningful variable and function names
- Return consistent JSON responses (follow the format above)
- Handle edge cases and invalid inputs with proper error messages

---

## Tech Stack

- **Language:** PHP 8.x
- **Framework:** None (plain PHP)
- **Data Store:** In-memory (PHP array)
- **Server:** PHP built-in development server

---

## Notes

- You do **not** need to set up any database
- You do **not** need Composer or any external packages
- You **are** allowed to use the internet for syntax reference
- You **are** allowed to use Postman or any API client for testing
- Focus on logic, structure, and clean code — not just making it work
