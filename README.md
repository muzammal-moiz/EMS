# Employee Management System

A modern employee management system built with Laravel and Vue.js, featuring role-based access control and a beautiful UI.

## Features

- User authentication with Laravel Sanctum
- Role-based access control (Admin, Manager, Employee)
- Department management
- Employee management
- Modern UI with Tailwind CSS
- Real-time notifications with Vue Toastification
- Responsive design

## Requirements

- PHP 8.1 or higher
- Node.js 16 or higher
- Composer
- MySQL 5.7 or higher

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd employee-management-system
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install JavaScript dependencies:
```bash
npm install
```

4. Copy the environment file:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Configure your database in the `.env` file:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

7. Run migrations and seeders:
```bash
php artisan migrate --seed
```

8. Start the development server:
```bash
php artisan serve
```

9. In a separate terminal, start the Vite development server:
```bash
npm run dev
```

## Default Users

After running the seeders, you'll have the following users:

1. Admin
   - Email: admin@example.com
   - Password: password

2. Manager
   - Email: manager@example.com
   - Password: password

3. Employee
   - Email: employee@example.com
   - Password: password

## API Documentation

### Authentication

- POST /api/register - Register a new user
- POST /api/login - Login user
- POST /api/logout - Logout user
- GET /api/user - Get authenticated user

### Departments

- GET /api/departments - List all departments
- POST /api/departments - Create a new department
- GET /api/departments/{id} - Get department details
- PUT /api/departments/{id} - Update department
- DELETE /api/departments/{id} - Delete department

### Employees

- GET /api/employees - List all employees
- POST /api/employees - Create a new employee
- GET /api/employees/{id} - Get employee details
- PUT /api/employees/{id} - Update employee
- DELETE /api/employees/{id} - Delete employee

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
