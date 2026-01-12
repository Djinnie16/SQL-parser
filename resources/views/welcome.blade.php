<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Playground - RDBMS Demonstration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-blue-600 text-white shadow-lg">
            <div class="container mx-auto px-4 py-3">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-database text-2xl"></i>
                        <h1 class="text-2xl font-bold">SQL Playground</h1>
                    </div>
                    <div class="space-x-4">
                        <a href="/" class="hover:text-blue-200 font-medium">Home</a>
                        <a href="/dashboard" class="hover:text-blue-200 font-medium">Dashboard</a>
                        <a href="/repl" class="hover:text-blue-200 font-medium">SQL REPL</a>
                        <a href="/demo" class="hover:text-blue-200 font-medium">Demo</a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-20">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-5xl font-bold mb-6">Interactive RDBMS Playground</h2>
                <p class="text-xl mb-8 max-w-3xl mx-auto">
                    A demonstration of relational database concepts using Laravel and MariaDB.
                    Experience SQL operations, table management, indexing, and JOINs in an interactive environment.
                </p>
                <div class="space-x-4">
                    <a href="/repl" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold text-lg hover:bg-gray-100 transition duration-300">
                        <i class="fas fa-terminal mr-2"></i>Try SQL REPL
                    </a>
                    <a href="/dashboard" class="bg-transparent border-2 border-white px-8 py-3 rounded-lg font-bold text-lg hover:bg-white hover:text-blue-600 transition duration-300">
                        <i class="fas fa-chart-bar mr-2"></i>View Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-16">
            <div class="container mx-auto px-4">
                <h3 class="text-3xl font-bold text-center mb-12 text-gray-800">RDBMS Features Demonstrated</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Feature 1 -->
                    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                        <div class="text-blue-500 mb-4">
                            <i class="fas fa-table text-4xl"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-3 text-gray-800">Table Management</h4>
                        <p class="text-gray-600">
                            Create, alter, and drop tables with various data types including VARCHAR, INT, DECIMAL, BOOLEAN, and DATE.
                        </p>
                    </div>
                    
                    <!-- Feature 2 -->
                    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                        <div class="text-green-500 mb-4">
                            <i class="fas fa-key text-4xl"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-3 text-gray-800">Keys & Indexing</h4>
                        <p class="text-gray-600">
                            Implement primary keys, unique constraints, and indexes for performance optimization and data integrity.
                        </p>
                    </div>
                    
                    <!-- Feature 3 -->
                    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                        <div class="text-purple-500 mb-4">
                            <i class="fas fa-exchange-alt text-4xl"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-3 text-gray-800">JOIN Operations</h4>
                        <p class="text-gray-600">
                            Perform INNER, LEFT, and RIGHT JOINs between tables to combine related data from multiple sources.
                        </p>
                    </div>
                    
                    <!-- Feature 4 -->
                    <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                        <div class="text-red-500 mb-4">
                            <i class="fas fa-code text-4xl"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-3 text-gray-800">SQL REPL</h4>
                        <p class="text-gray-600">
                            Interactive SQL Read-Eval-Print Loop for executing queries and seeing immediate results with syntax highlighting.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Examples -->
        <div class="bg-gray-100 py-16">
            <div class="container mx-auto px-4">
                <h3 class="text-3xl font-bold text-center mb-12 text-gray-800">Try These Example Queries</h3>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-gray-800 text-gray-100 p-6 rounded-lg">
                        <h4 class="text-xl font-bold mb-4 text-green-400">CREATE TABLE Example</h4>
                        <pre class="text-sm overflow-x-auto"><code class="sql">
CREATE TABLE employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    salary DECIMAL(10, 2),
    hire_date DATE,
    department_id INT,
    INDEX idx_department (department_id),
    INDEX idx_hire_date (hire_date)
);
                        </code></pre>
                    </div>
                    
                    <div class="bg-gray-800 text-gray-100 p-6 rounded-lg">
                        <h4 class="text-xl font-bold mb-4 text-yellow-400">JOIN Query Example</h4>
                        <pre class="text-sm overflow-x-auto"><code class="sql">
SELECT users.name, orders.amount, orders.order_date
FROM users
INNER JOIN orders ON users.id = orders.user_id
WHERE orders.amount > 100
ORDER BY orders.order_date DESC
LIMIT 10;
                        </code></pre>
                    </div>
                </div>
                
                <div class="text-center mt-8">
                    <a href="/repl" class="inline-flex items-center bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-play-circle mr-2"></i> Run These Queries in REPL
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8">
            <div class="container mx-auto px-4 text-center">
                <p class="mb-4">Demonstration RDBMS built with Laravel & MariaDB</p>
                <p class="text-gray-400 text-sm">
                    This project demonstrates core RDBMS concepts: table creation, CRUD operations, indexing, constraints, and JOINs.
                </p>
            </div>
        </footer>
    </div>
</body>
</html>