<?php

namespace App\Services;

use App\Models\TableDefinition;
use App\Models\TableData;
use Illuminate\Support\Facades\DB;
use Exception;

class SqlParser
{
    private $keywords = [
        'CREATE', 'TABLE', 'SELECT', 'FROM', 'WHERE', 'INSERT', 'INTO', 'VALUES',
        'UPDATE', 'SET', 'DELETE', 'DROP', 'ALTER', 'ADD', 'COLUMN', 'PRIMARY',
        'KEY', 'UNIQUE', 'INDEX', 'JOIN', 'INNER', 'LEFT', 'RIGHT', 'ON',
        'ORDER', 'BY', 'GROUP', 'HAVING', 'LIMIT', 'OFFSET'
    ];

    public function parse($sql)
    {
        $sql = trim($sql);
        $upperSql = strtoupper($sql);
        
        if (str_starts_with($upperSql, 'CREATE TABLE')) {
            return $this->parseCreateTable($sql);
        } elseif (str_starts_with($upperSql, 'INSERT INTO')) {
            return $this->parseInsert($sql);
        } elseif (str_starts_with($upperSql, 'SELECT')) {
            return $this->parseSelect($sql);
        } elseif (str_starts_with($upperSql, 'UPDATE')) {
            return $this->parseUpdate($sql);
        } elseif (str_starts_with($upperSql, 'DELETE')) {
            return $this->parseDelete($sql);
        } elseif (str_starts_with($upperSql, 'DROP TABLE')) {
            return $this->parseDropTable($sql);
        } else {
            throw new Exception('Unsupported SQL statement');
        }
    }

    private function parseCreateTable($sql)
    {
        // Simple CREATE TABLE parser
        preg_match('/CREATE TABLE (\w+)\s*\((.*)\)/is', $sql, $matches);
        
        if (count($matches) < 3) {
            throw new Exception('Invalid CREATE TABLE syntax');
        }

        $tableName = $matches[1];
        $columnsPart = trim($matches[2]);
        
        $columns = [];
        $indexes = [];
        $constraints = [];
        
        $columnDefinitions = $this->splitByComma($columnsPart);
        
        foreach ($columnDefinitions as $def) {
            $def = trim($def);
            
            // Check for column-level UNIQUE first (e.g., "name VARCHAR(100) UNIQUE")
            if (preg_match('/UNIQUE$/i', $def)) {
                // Extract column name from UNIQUE column definition
                if (preg_match('/^(\w+)\s+/', $def, $colMatch)) {
                    $constraints['unique'][] = $colMatch[1];
                    // Remove UNIQUE keyword for column parsing
                    $def = preg_replace('/\s+UNIQUE$/i', '', $def);
                }
            }
            
            if (str_contains(strtoupper($def), 'PRIMARY KEY')) {
                $constraints['primary'] = $this->extractPrimaryKey($def);
            } elseif (str_contains(strtoupper($def), 'UNIQUE KEY') || str_contains(strtoupper($def), 'UNIQUE INDEX')) {
                $constraints['unique'][] = $this->extractUnique($def);
            } elseif (str_contains(strtoupper($def), 'INDEX')) {
                $indexes[] = $this->extractIndex($def);
            } elseif (str_contains(strtoupper($def), 'FOREIGN KEY')) {
                $constraints['foreign'][] = $def;
            } else {
                $column = $this->parseColumnDefinition($def);
                if ($column !== null) {
                    $columns[] = $column;
                }
            }
        }

        // Store table definition
        TableDefinition::create([
            'table_name' => $tableName,
            'columns' => $columns,
            'indexes' => $indexes,
            'constraints' => $constraints,
        ]);

        return "Table '$tableName' created successfully";
    }

    private function parseColumnDefinition($def)
    {
        $def = trim($def);
        
        // Skip if it's a foreign key constraint
        if (str_contains(strtoupper($def), 'FOREIGN KEY')) {
            return null;
        }
        
        // Remove AUTO_INCREMENT and DEFAULT clauses for parsing
        $defWithoutExtras = preg_replace('/\s+AUTO_INCREMENT/i', '', $def);
        $defWithoutExtras = preg_replace('/\s+DEFAULT\s+[^,]+/i', '', $defWithoutExtras);
        
        // Extract column name (first word)
        $pattern = '/^(\w+)\s+([^,]+)/i';
        if (!preg_match($pattern, $defWithoutExtras, $matches)) {
            return null;
        }
        
        $name = trim($matches[1], '`');
        $typePart = trim($matches[2]);
        
        // Extract type and length
        $type = strtolower($typePart);
        $length = null;
        
        // Handle types with parentheses
        if (preg_match('/^(\w+)\(([^)]+)\)$/i', $typePart, $typeMatch)) {
            $type = strtolower($typeMatch[1]);
            $length = $typeMatch[2];
        }
        
        // Check for NOT NULL constraint
        $nullable = !preg_match('/NOT\s+NULL/i', $def);
        
        $column = [
            'name' => $name,
            'type' => $type,
            'length' => $length,
            'nullable' => $nullable,
        ];
        
        return $column;
    }

    private function parseSelect($sql)
    {
        // For simplicity, we'll use Laravel's DB facade for SELECT queries
        try {
            $results = DB::select($sql);
            return $results;
        } catch (Exception $e) {
            // Fall back to our custom tables for user-defined tables
            return $this->executeCustomSelect($sql);
        }
    }

    private function executeCustomSelect($sql)
    {
        // Simplified SELECT parser for demonstration
        preg_match('/SELECT (.*) FROM (\w+)(.*)/i', $sql, $matches);
        
        if (count($matches) < 3) {
            throw new Exception('Invalid SELECT syntax');
        }

        $tableName = $matches[2];
        $tableDef = TableDefinition::where('table_name', $tableName)->first();
        
        if (!$tableDef) {
            throw new Exception("Table '$tableName' does not exist");
        }

        $data = TableData::where('table_name', $tableName)->get();
        
        return $data->map(function ($item) {
            return $item->row_data;
        });
    }

    private function splitByComma($string)
    {
        $parts = [];
        $current = '';
        $inParen = 0;
        
        for ($i = 0; $i < strlen($string); $i++) {
            $char = $string[$i];
            
            if ($char === '(') {
                $inParen++;
            } elseif ($char === ')') {
                $inParen--;
            } elseif ($char === ',' && $inParen === 0) {
                $parts[] = trim($current);
                $current = '';
                continue;
            }
            
            $current .= $char;
        }
        
        if (!empty($current)) {
            $parts[] = trim($current);
        }
        
        return $parts;
    }

    private function parseInsert($sql)
    {
        // Basic INSERT parser
        preg_match('/INSERT INTO (\w+)\s*\((.*?)\)\s*VALUES\s*\((.*)\)/i', $sql, $matches);
        
        if (count($matches) < 4) {
            throw new Exception('Invalid INSERT syntax');
        }

        $tableName = $matches[1];
        $columns = array_map('trim', explode(',', $matches[2]));
        $values = $this->parseValues($matches[3]);

        if (count($columns) !== count($values)) {
            throw new Exception('Column count doesn\'t match value count');
        }

        $rowData = array_combine($columns, $values);

        TableData::create([
            'table_name' => $tableName,
            'row_data' => $rowData,
        ]);

        return "1 row inserted into '$tableName'";
    }

    private function parseValues($valuesString)
    {
        $values = [];
        $current = '';
        $inQuotes = false;
        $quoteChar = '';
        
        for ($i = 0; $i < strlen($valuesString); $i++) {
            $char = $valuesString[$i];
            
            if (($char === "'" || $char === '"') && ($i === 0 || $valuesString[$i-1] !== '\\')) {
                if (!$inQuotes) {
                    $inQuotes = true;
                    $quoteChar = $char;
                } elseif ($char === $quoteChar) {
                    $inQuotes = false;
                }
                $current .= $char;
            } elseif ($char === ',' && !$inQuotes) {
                $values[] = trim($current);
                $current = '';
            } else {
                $current .= $char;
            }
        }
        
        if (!empty($current)) {
            $values[] = trim($current);
        }
        
        // Remove quotes from string values
        return array_map(function($value) {
            if (preg_match('/^[\'\"](.*)[\'\"]$/', $value, $matches)) {
                return $matches[1];
            }
            if (is_numeric($value)) {
                return $value + 0; // Convert to int or float
            }
            if (strtoupper($value) === 'NULL') {
                return null;
            }
            return $value;
        }, $values);
    }

    private function parseUpdate($sql)
    {
        return "UPDATE command not fully implemented in this demo";
    }

    private function parseDelete($sql)
    {
        return "DELETE command not fully implemented in this demo";
    }

    private function parseDropTable($sql)
    {
        preg_match('/DROP TABLE (\w+)/i', $sql, $matches);
        
        if (count($matches) < 2) {
            throw new Exception('Invalid DROP TABLE syntax');
        }

        $tableName = $matches[1];
        
        // Delete table definition and all its data
        TableDefinition::where('table_name', $tableName)->delete();
        TableData::where('table_name', $tableName)->delete();

        return "Table '$tableName' dropped successfully";
    }

    private function extractPrimaryKey($def)
    {
        preg_match('/PRIMARY KEY\s*\(([^)]+)\)/i', $def, $matches);
        return $matches[1] ?? null;
    }

    private function extractUnique($def)
    {
        // Handle column-level UNIQUE (e.g., "name VARCHAR(100) UNIQUE")
        if (preg_match('/^(\w+)\s+/', $def, $colMatch)) {
            return $colMatch[1];
        }
        
        // Handle UNIQUE KEY/INDEX syntax (e.g., "UNIQUE KEY unique_name (name)")
        preg_match('/UNIQUE\s*(?:KEY\s*)?\(([^)]+)\)/i', $def, $matches);
        return $matches[1] ?? null;
    }

    private function extractIndex($def)
    {
        preg_match('/INDEX\s*(\w*)\s*\(([^)]+)\)/i', $def, $matches);
        return [
            'name' => $matches[1] ?? null,
            'columns' => $matches[2] ?? null,
        ];
    }
}