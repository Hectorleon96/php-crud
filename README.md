# PHP Task Manager

A simple Task Manager application built with **plain PHP**, without using a framework or external libraries.

This project was created as a practical exercise to understand how a PHP web application works internally before moving on to a framework such as Laravel.

## About the Project

The application implements a basic CRUD for tasks using a manually structured MVC pattern.

The main goal was not to build a production-ready application, but to understand the responsibilities and communication between the different parts of a web application:

- Routing
- Controllers
- Models
- Views
- Database access
- Sessions
- Form handling
- HTTP redirects
- POST/Redirect/GET (PRG)
- Basic JavaScript integration
- Prepared SQL statements

## Features

- List all tasks
- Create tasks
- Edit tasks
- Delete tasks
- Form validation
- Preserve form data after validation errors
- Success and error messages using sessions
- POST/Redirect/GET pattern
- Delete confirmation using the native HTML `<dialog>` element
- MySQL database integration through PDO
- Prepared statements for database queries

## Technologies

- PHP
- MySQL
- PDO
- HTML
- CSS
- Vanilla JavaScript
- Apache
- XAMPP

No PHP framework or frontend framework is used in this project.

## Project Structure

```text
crud/
├── assets/
│   ├── css/
│   └── js/
├── controller/
│   └── TaskController.php
├── model/
│   ├── Connection.php
│   └── Task.php
├── view/
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   └── tasks/
│       ├── create.php
│       ├── edit.php
│       └── index.php
├── config.php
└── index.php
```

## Architecture

The application follows a simple MVC structure:

```text
Request
   ↓
index.php
   ↓
TaskController
   ↓
Task Model
   ↓
MySQL
```

The controller is responsible for handling the request and coordinating the application flow, while the model handles database operations and the views are responsible for rendering the UI.

The project also uses the **POST/Redirect/GET** pattern for form submissions. Temporary responses are stored in the PHP session and consumed after the redirect.

## Database

The application uses a MySQL database with a `tasks` table.

Example structure:

```sql
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT
);
```

Database configuration is defined in `config.php`.

## Running the Project

This project was developed using XAMPP.

1. Start **Apache** and **MySQL** from XAMPP.
2. Place the project inside the XAMPP `htdocs` directory.
3. Create the MySQL database and `tasks` table.
4. Update the database configuration in `config.php`.
5. Open the application in your browser.

Example:

```text
http://localhost/php/crud/
```

## Purpose

This project was built to understand the fundamentals behind PHP web applications without relying on a framework.

After completing this project, the next step is to explore **Laravel** and compare its abstractions with the concepts implemented manually here.

## Status

**Completed**

This project is intentionally small and educational. It is not intended to represent a production-ready architecture or a complete security implementation.
