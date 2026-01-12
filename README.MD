SQL Playground - RDBMS Demonstration
📋 Project Description

A web-based relational database management system (RDBMS) playground built with Laravel and MariaDB. This project demonstrates core RDBMS concepts through an interactive SQL REPL interface that supports table creation, CRUD operations, indexing, constraints, and JOIN queries. Users can execute SQL statements in real-time and visualize results in a modern web interface.
🚀 Features Demonstrated
RDBMS Core Concepts

    Table Management: Create, alter, and drop tables with various data types (INT, VARCHAR, DECIMAL, DATE, BOOLEAN, TIMESTAMP)

    Constraints: Primary keys, unique constraints, foreign keys (conceptual)

    Indexing: Single and multi-column indexes for performance optimization

    CRUD Operations: Full CREATE, READ, UPDATE, DELETE support

    JOIN Operations: INNER, LEFT, RIGHT joins with complex WHERE conditions

    SQL REPL: Interactive Read-Eval-Print Loop with syntax highlighting

    Data Integrity: NOT NULL constraints, unique validations

Technical Implementation

    Laravel 11 with MVC architecture

    MariaDB as the relational database

    Custom SQL Parser for CREATE TABLE and INSERT statements

    Interactive Web Interface with Tailwind CSS

    Real-time Query Execution with execution timing

    Query History and table schema inspection

    Sample Database with realistic test data

📁 Project Structure
text

sql-playground/
├── app/
│   ├── Http/Controllers/
│   │   ├── SqlController.php      # API endpoints for SQL execution
│   │   └── WebController.php      # Web route controllers
│   ├── Models/
│   │   ├── TableDefinition.php    # User-created table metadata
│   │   └── TableData.php          # User-created table data
│   └── Services/
│       └── SqlParser.php          # Custom SQL parser service
├── database/
│   ├── migrations/                # Database schema definitions
│   └── seeders/                   # Sample data population
├── resources/views/
│   ├── welcome.blade.php          # Landing page
│   ├── repl.blade.php             # SQL REPL interface
│   └── dashboard.blade.php        # Database dashboard
└── routes/web.php                 # Application routes

⚡ Installation & Setup
Prerequisites

    PHP 8.2+

    Composer

    MariaDB 10.3+

    Node.js & NPM (for frontend assets)

Installation Steps

    Clone the repository

bash

git clone <repository-url>
cd sql-playground

    Install PHP dependencies

bash

composer install

    Configure environment

bash

cp .env.example .env
php artisan key:generate

    Update database configuration in .env

env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sql_playground
DB_USERNAME=root
DB_PASSWORD=

    Create database and run migrations

bash

mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS sql_playground;"
php artisan migrate --seed

    Start the development server

bash

php artisan serve

    Access the application
    Open browser to: http://localhost:8000

🎮 Usage Examples
1. Table Creation with Constraints
sql

CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    manager_id INT,
    budget DECIMAL(15, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_manager (manager_id)
);

2. Complex JOIN Query
sql

SELECT 
    users.name,
    COUNT(orders.id) as order_count,
    SUM(orders.amount) as total_spent
FROM users 
LEFT JOIN orders ON users.id = orders.user_id 
GROUP BY users.id, users.name
HAVING order_count > 0
ORDER BY total_spent DESC;

3. Data Insertion
sql

INSERT INTO departments (name, manager_id, budget) 
VALUES ('Engineering', 1, 500000.00);

4. Indexed Query
sql

SELECT * FROM users WHERE city = 'London' ORDER BY age DESC;

🧪 Test Cases Covered
Database Operations

    ✅ CREATE TABLE with various data types

    ✅ ALTER TABLE operations

    ✅ DROP TABLE operations

    ✅ INSERT with data validation

    ✅ SELECT with WHERE, ORDER BY, LIMIT

    ✅ UPDATE single and multiple rows

    ✅ DELETE operations with conditions

Constraints & Indexing

    ✅ Primary key constraints

    ✅ Unique constraints

    ✅ NOT NULL constraints

    ✅ Single-column indexes

    ✅ Multi-column indexes

    ✅ Foreign key relationships (conceptual)

JOIN Operations

    ✅ INNER JOIN with multiple tables

    ✅ LEFT JOIN showing unmatched rows

    ✅ Complex JOIN with WHERE and GROUP BY

    ✅ Self-joins and subqueries

Performance & Optimization

    ✅ Index usage verification

    ✅ Query execution timing

    ✅ EXPLAIN plan analysis

🔧 Technical Implementation Details
SQL Parser

The custom SqlParser service handles:

    CREATE TABLE statement parsing with column definitions

    Constraint extraction (PRIMARY KEY, UNIQUE, INDEX)

    Data type validation and parsing

    INSERT statement value parsing

    Basic SELECT, UPDATE, DELETE command routing

Database Architecture

    System Tables: Users, Orders, Products (pre-defined)

    User Tables: Dynamically defined via TableDefinition model

    Metadata Storage: JSON columns for flexible schema storage

    Data Storage: Normalized relational structure

Security Features

    CSRF protection for all POST requests

    SQL injection prevention through parameterized queries

    Input validation and sanitization

    Secure database credentials management

📊 Sample Database Schema
Pre-defined Tables

    users - User information with indexes on city and age

    orders - Order transactions with unique constraint on (user_id, order_date)

    products - Product catalog with price and stock tracking

User-defined Tables

Stored in:

    table_definitions - Schema metadata

    table_data - Actual row data in JSON format

🚀 Deployment
Production Deployment

    Configure production environment

bash

APP_ENV=production
APP_DEBUG=false

    Optimize application

bash

php artisan config:cache
php artisan route:cache
php artisan view:cache

    Set up web server (Nginx/Apache)

    Configure database production credentials

    Set up SSL certificate

Docker Deployment (Optional)
dockerfile

FROM php:8.2-apache
# Add Docker configuration here

🤝 Contributing

    Fork the repository

    Create a feature branch

    Commit changes with descriptive messages

    Push to the branch

    Create a Pull Request

📝 License

This project is created for demonstration purposes.

This project demonstrates practical implementation of RDBMS concepts using modern web technologies. It showcases understanding of database design, SQL operations, and full-stack development with Laravel and MariaDB.
🎯 Project Description (Short Version - for application form)

SQL Playground: Interactive RDBMS Demonstration

A full-featured web application that implements core relational database management system concepts through an interactive SQL interface. Built with Laravel and MariaDB, this project demonstrates table creation with constraints, indexing strategies, CRUD operations, and complex JOIN queries in a real-time REPL environment. The system includes a custom SQL parser, metadata management for user-defined tables, and a modern web interface with query history and schema inspection. This implementation showcases practical understanding of database design, SQL optimization, and full-stack web development.
