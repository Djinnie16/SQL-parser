<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SQL REPL - RDBMS Playground</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/theme/dracula.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/sql/sql.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/addon/edit/matchbrackets.min.js"></script>
</head>
<body class="bg-gray-900">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-gray-800 text-white shadow-lg">
            <div class="container mx-auto px-4 py-3">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-terminal text-2xl"></i>
                        <h1 class="text-2xl font-bold">SQL REPL</h1>
                    </div>
                    <div class="space-x-4">
                        <a href="/" class="hover:text-blue-300 font-medium">Home</a>
                        <a href="/dashboard" class="hover:text-blue-300 font-medium">Dashboard</a>
                        <a href="/repl" class="text-blue-300 font-medium border-b-2 border-blue-300">REPL</a>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Panel - Tables & History -->
                <div class="lg:col-span-1 space-y-6">
                    <!-- Database Tables -->
                    <div class="bg-gray-800 rounded-lg shadow-lg p-4">
                        <h3 class="text-lg font-bold text-white mb-4 flex items-center">
                            <i class="fas fa-database mr-2"></i> Database Tables
                        </h3>
                        <div id="tablesList" class="space-y-2">
                            <!-- Tables will be loaded here -->
                            <div class="text-gray-300">Loading tables...</div>
                        </div>
                    </div>
                    
                    <!-- Query History -->
                    <div class="bg-gray-800 rounded-lg shadow-lg p-4">
                        <h3 class="text-lg font-bold text-white mb-4 flex items-center">
                            <i class="fas fa-history mr-2"></i> Query History
                        </h3>
                        <div id="queryHistory" class="space-y-2 max-h-60 overflow-y-auto">
                            <!-- History will be populated here -->
                        </div>
                    </div>
                    
                    <!-- Quick Examples -->
                    <div class="bg-gray-800 rounded-lg shadow-lg p-4">
                        <h3 class="text-lg font-bold text-white mb-4">Quick Examples</h3>
                        <div class="space-y-3">
                            <button onclick="loadExample('select')" class="w-full text-left bg-gray-700 hover:bg-gray-600 text-white p-3 rounded transition duration-200">
                                <div class="font-medium">SELECT Query</div>
                                <div class="text-sm text-gray-400 mt-1">SELECT * FROM users LIMIT 5;</div>
                            </button>
                            <button onclick="loadExample('join')" class="w-full text-left bg-gray-700 hover:bg-gray-600 text-white p-3 rounded transition duration-200">
                                <div class="font-medium">JOIN Query</div>
                                <div class="text-sm text-gray-400 mt-1">SELECT users.name, orders.* FROM users JOIN orders...</div>
                            </button>
                            <button onclick="loadExample('create')" class="w-full text-left bg-gray-700 hover:bg-gray-600 text-white p-3 rounded transition duration-200">
                                <div class="font-medium">CREATE TABLE</div>
                                <div class="text-sm text-gray-400 mt-1">CREATE TABLE products (...);</div>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Right Panel - SQL Editor & Results -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- SQL Editor -->
                    <div class="bg-gray-800 rounded-lg shadow-lg">
                        <div class="p-4 border-b border-gray-700">
                            <h3 class="text-lg font-bold text-white flex items-center">
                                <i class="fas fa-code mr-2"></i> SQL Editor
                            </h3>
                        </div>
                        <div class="p-2">
                            <textarea id="sqlEditor" class="w-full h-64 bg-gray-900 text-white font-mono p-4 rounded" 
                                      placeholder="Enter your SQL query here...">SELECT * FROM users LIMIT 5;</textarea>
                        </div>
                        <div class="p-4 border-t border-gray-700 flex justify-between items-center">
                            <div class="text-gray-300 text-sm">
                                Press <kbd class="px-2 py-1 bg-gray-700 rounded">Ctrl+Enter</kbd> to execute
                            </div>
                            <div class="space-x-3">
                                <button onclick="formatSql()" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded transition duration-200">
                                    <i class="fas fa-align-left mr-2"></i>Format
                                </button>
                                <button onclick="clearEditor()" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded transition duration-200">
                                    <i class="fas fa-eraser mr-2"></i>Clear
                                </button>
                                <button onclick="executeQuery()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-bold transition duration-200">
                                    <i class="fas fa-play mr-2"></i>Execute
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Results Panel -->
                    <div class="bg-gray-800 rounded-lg shadow-lg">
                        <div class="p-4 border-b border-gray-700 flex justify-between items-center">
                            <h3 class="text-lg font-bold text-white flex items-center">
                                <i class="fas fa-table mr-2"></i> Results
                            </h3>
                            <div id="executionTime" class="text-sm text-gray-400"></div>
                        </div>
                        <div class="p-4">
                            <div id="resultsContainer" class="overflow-x-auto">
                                <div class="text-gray-300 text-center py-8">Results will appear here after executing a query</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize CodeMirror
        const editor = CodeMirror.fromTextArea(document.getElementById('sqlEditor'), {
            mode: 'text/x-sql',
            theme: 'dracula',
            lineNumbers: true,
            matchBrackets: true,
            autofocus: true,
            extraKeys: {
                'Ctrl-Enter': executeQuery,
                'Cmd-Enter': executeQuery
            }
        });

        // Load tables on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadTables();
            loadHistory();
        });

        function loadTables() {
            fetch('/api/tables')
                .then(response => response.json())
                .then(tables => {
                    const tablesList = document.getElementById('tablesList');
                    tablesList.innerHTML = '';
                    
                    tables.forEach(table => {
                        const tableElement = document.createElement('div');
                        tableElement.className = 'bg-gray-700 hover:bg-gray-600 p-3 rounded cursor-pointer transition duration-200';
                        tableElement.innerHTML = `
                            <div class="flex justify-between items-center">
                                <div class="flex items-center">
                                    <i class="fas fa-table text-blue-300 mr-2"></i>
                                    <span class="text-white font-medium">${table}</span>
                                </div>
                                <button onclick="showSchema('${table}')" class="text-gray-400 hover:text-white">
                                    <i class="fas fa-info-circle"></i>
                                </button>
                            </div>
                        `;
                        tableElement.addEventListener('click', () => insertTableName(table));
                        tablesList.appendChild(tableElement);
                    });
                });
        }

        function showSchema(tableName) {
            fetch(`/api/table/${tableName}`)
                .then(response => response.json())
                .then(schema => {
                    alert(`Schema for ${tableName}:\n\nColumns: ${JSON.stringify(schema.columns, null, 2)}\n\nIndexes: ${JSON.stringify(schema.indexes, null, 2)}`);
                });
        }

        function insertTableName(tableName) {
            const currentValue = editor.getValue();
            if (currentValue.trim() === '') {
                editor.setValue(`SELECT * FROM ${tableName} LIMIT 10;`);
            } else {
                editor.setValue(currentValue + ' ' + tableName);
            }
            editor.focus();
        }

        function executeQuery() {
            const sql = editor.getValue().trim();
            if (!sql) return;
            
            // Add to history
            addToHistory(sql);
            
            // Show loading
            const resultsContainer = document.getElementById('resultsContainer');
            resultsContainer.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-blue-400 text-2xl"></div>';
            
            fetch('/api/sql/execute', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ sql: sql })
            })
            .then(response => response.json())
            .then(data => {
                const executionTime = document.getElementById('executionTime');
                executionTime.textContent = `Executed in ${data.execution_time}`;
                
                if (data.success) {
                    displayResults(data.result);
                } else {
                    displayError(data.error);
                }
            })
            .catch(error => {
                displayError('Network error: ' + error.message);
            });
        }

        function displayResults(result) {
            const resultsContainer = document.getElementById('resultsContainer');
            
            if (!result || (Array.isArray(result) && result.length === 0)) {
                resultsContainer.innerHTML = '<div class="text-green-400 text-center py-8">Query executed successfully. No rows returned.</div>';
                return;
            }
            
            if (typeof result === 'string') {
                resultsContainer.innerHTML = `<div class="bg-green-900 text-green-100 p-4 rounded">${result}</div>`;
                return;
            }
            
            if (Array.isArray(result)) {
                if (result.length === 0) {
                    resultsContainer.innerHTML = '<div class="text-green-400 text-center py-8">Query executed successfully. 0 rows returned.</div>';
                    return;
                }
                
                // Create HTML table
                let html = '<table class="min-w-full divide-y divide-gray-700">';
                
                // Table header
                html += '<thead class="bg-gray-900"><tr>';
                const headers = Object.keys(result[0]);
                headers.forEach(header => {
                    html += `<th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">${header}</th>`;
                });
                html += '</tr></thead>';
                
                // Table body
                html += '<tbody class="bg-gray-800 divide-y divide-gray-700">';
                result.forEach(row => {
                    html += '<tr>';
                    headers.forEach(header => {
                        const value = row[header];
                        html += `<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">${value !== null ? value : '<span class="text-gray-500">NULL</span>'}</td>`;
                    });
                    html += '</tr>';
                });
                html += '</tbody></table>';
                
                // Add row count
                html += `<div class="mt-4 text-gray-400 text-sm">${result.length} row(s) returned</div>`;
                
                resultsContainer.innerHTML = html;
            } else {
                resultsContainer.innerHTML = `<pre class="text-gray-300 overflow-x-auto">${JSON.stringify(result, null, 2)}</pre>`;
            }
        }

        function displayError(error) {
            const resultsContainer = document.getElementById('resultsContainer');
            resultsContainer.innerHTML = `
                <div class="bg-red-900 border border-red-700 text-red-100 px-4 py-3 rounded">
                    <div class="font-bold mb-2">Error:</div>
                    <div>${error}</div>
                </div>
            `;
        }

        function formatSql() {
            // Simple SQL formatting
            let sql = editor.getValue();
            
            // Basic formatting rules
            sql = sql.replace(/SELECT/gi, '\nSELECT');
            sql = sql.replace(/FROM/gi, '\nFROM');
            sql = sql.replace(/WHERE/gi, '\nWHERE');
            sql = sql.replace(/JOIN/gi, '\nJOIN');
            sql = sql.replace(/ORDER BY/gi, '\nORDER BY');
            sql = sql.replace(/GROUP BY/gi, '\nGROUP BY');
            sql = sql.replace(/HAVING/gi, '\nHAVING');
            sql = sql.replace(/LIMIT/gi, '\nLIMIT');
            sql = sql.replace(/;/gi, ';\n');
            
            editor.setValue(sql.trim());
        }

        function clearEditor() {
            editor.setValue('');
            editor.focus();
        }

        function loadExample(type) {
            let example = '';
            
            switch(type) {
                case 'select':
                    example = `SELECT users.name, users.email, orders.amount, orders.order_date 
FROM users 
LEFT JOIN orders ON users.id = orders.user_id 
WHERE orders.amount > 50 
ORDER BY orders.order_date DESC 
LIMIT 10;`;
                    break;
                case 'join':
                    example = `SELECT 
    users.id as user_id,
    users.name,
    COUNT(orders.id) as total_orders,
    SUM(orders.amount) as total_spent
FROM users 
LEFT JOIN orders ON users.id = orders.user_id 
GROUP BY users.id, users.name
HAVING total_orders > 0
ORDER BY total_spent DESC;`;
                    break;
                case 'create':
                    example = `CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    manager_id INT,
    budget DECIMAL(15, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_manager (manager_id)
);`;
                    break;
            }
            
            editor.setValue(example);
            editor.focus();
        }

        function addToHistory(sql) {
            let history = JSON.parse(localStorage.getItem('sqlHistory') || '[]');
            history.unshift({
                sql: sql,
                timestamp: new Date().toISOString()
            });
            
            // Keep only last 20 queries
            history = history.slice(0, 20);
            localStorage.setItem('sqlHistory', JSON.stringify(history));
            
            loadHistory();
        }

        function loadHistory() {
            const history = JSON.parse(localStorage.getItem('sqlHistory') || '[]');
            const historyContainer = document.getElementById('queryHistory');
            
            if (history.length === 0) {
                historyContainer.innerHTML = '<div class="text-gray-500 text-center py-4">No query history yet</div>';
                return;
            }
            
            historyContainer.innerHTML = '';
            history.forEach(item => {
                const historyItem = document.createElement('div');
                historyItem.className = 'bg-gray-700 hover:bg-gray-600 p-3 rounded cursor-pointer transition duration-200';
                historyItem.innerHTML = `
                    <div class="text-gray-300 text-sm font-mono truncate">${item.sql}</div>
                    <div class="text-gray-500 text-xs mt-1">${new Date(item.timestamp).toLocaleTimeString()}</div>
                `;
                historyItem.addEventListener('click', () => {
                    editor.setValue(item.sql);
                    editor.focus();
                });
                historyContainer.appendChild(historyItem);
            });
        }
    </script>
</body>
</html>