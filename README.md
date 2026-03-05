# Watch-Premium POS System

## Overview

**Watch-Premium** is a user-friendly **Point of Sale (POS)** system developed to simplify product sales and management processes.
The system is built using the **Laravel MVC architecture**, making the project structured, maintainable, and scalable.

The project focuses on providing a smooth and secure experience for users while maintaining a clean project structure and optimized database design.

---

## Key Features

* User-friendly POS interface
* Secure authentication system
* Google Login & GitHub Login integration
* Middleware protection for secure routes
* Organized MVC architecture
* Scalable database structure
* Product and sales management
* Fast and responsive interactions using jQuery

---

## Tech Stack

| Technology  | Description              |
| ----------- | ------------------------ |
| Laravel     | Backend Framework        |
| PHP         | Server-side programming  |
| MySQL       | Database management      |
| jQuery      | Frontend interactivity   |
| MVC Pattern | Application architecture |

---

## System Architecture

Below is the system architecture diagram of the project.

![Project Diagram](./project-diagram.png)

> The architecture follows the **Laravel MVC pattern**, where:
>
> * **Model** handles database operations
> * **View** manages the user interface
> * **Controller** processes business logic and application flow

---

## Security

Security is an important part of the system. The project includes:

* **Laravel Middleware** to protect application routes
* Authentication control for user access
* Secure login system
* OAuth authentication using **Laravel Socialite**

---

## Authentication

The system provides multiple login methods to make user access easier:

* Standard login system
* Google authentication
* GitHub authentication

These features are implemented using the **Laravel Socialite package**, allowing users to sign in quickly using their existing accounts.

---

## Database Design

The database structure is designed to:

* Store large amounts of data efficiently
* Maintain clear relationships between tables
* Support scalable POS operations

---

## Installation

Clone the repository:

```bash
git clone https://github.com/yourusername/watch-premium-pos.git
```

Move into the project folder:

```bash
cd watch-premium-pos
```

Install dependencies:

```bash
composer install
```

Copy environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Run migrations:

```bash
php artisan migrate
```

Start the development server:

```bash
php artisan serve
```

---

## Future Improvements

* Sales analytics dashboard
* Inventory alert system
* Receipt printing feature
* Advanced reporting system

---

## Author

Developed by **[Your Name]**

GitHub: https://github.com/yourusername
