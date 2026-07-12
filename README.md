# RentLet Blog

A secure PHP and MySQL-based blog application that allows users to register, log in, and manage blog posts with role-based access control.

## Features

- User Registration and Login
- Secure Password Hashing
- Role-Based Access Control (Admin, Editor, User)
- Create, Read, Update and Delete (CRUD) Blog Posts
- Search Posts
- Pagination
- My Account Management
- Manage Users (Admin Only)
- Server-Side Form Validation
- SQL Injection Protection using Prepared Statements
- Responsive User Interface using Bootstrap

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- Bootstrap 5
- XAMPP
- Git & GitHub

## Project Structure

```
rentletblog/
│── account.php
│── auth.php
│── config.php
│── create.php
│── dashboard.php
│── database.sql
│── delete.php
│── edit.php
│── index.php
│── login.php
│── logout.php
│── manage_users.php
│── navbar.php
│── register.php
│── style.css
│── README.md
```

## Installation

1. Clone the repository

```bash
git clone https://github.com/keerthana-n-5/rentletblog.git
```

2. Copy the project into the XAMPP `htdocs` folder.

3. Start Apache and MySQL using XAMPP.

4. Open phpMyAdmin.

5. Create a database named:

```
blog
```

6. Import the `database.sql` file.

7. Open the project in your browser:

```
http://localhost/rentletblog/login.php
```

## Default Demo Accounts

| Username | Role |
|----------|------|
| admin | Admin |
| editor1 | Editor |
| editor2 | Editor |
| user1 | User |
| user2 | User |
| user3 | User |

> Update the passwords as required after importing the database.

## Security Features

- Password Hashing using `password_hash()`
- Password Verification using `password_verify()`
- Prepared Statements (MySQLi)
- Session-Based Authentication
- Role-Based Authorization
- Server-Side Input Validation

## Learning Outcomes

This project helped me understand:

- PHP Authentication
- CRUD Operations
- MySQL Database Design
- Session Management
- Role-Based Access Control
- Secure Coding Practices
- Git and GitHub Version Control

## Author

**Keerthana N**

GitHub: https://github.com/keerthana-n-5
=====