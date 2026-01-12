<?php

namespace App\Http\Controllers;

use App\Services\SqlParser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SqlController extends Controller
{
    private $parser;
    
    public function __construct(SqlParser $parser)
    {
        $this->parser = $parser;
    }
    
    public function execute(Request $request)
    {
        $request->validate([
            'sql' => 'required|string'
        ]);
        
        $sql = $request->input('sql');
        $startTime = microtime(true);
        
        try {
            $result = $this->parser->parse($sql);
            
            return response()->json([
                'success' => true,
                'result' => $result,
                'execution_time' => round((microtime(true) - $startTime) * 1000, 2) . 'ms'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'execution_time' => round((microtime(true) - $startTime) * 1000, 2) . 'ms'
            ]);
        }
    }
    
    public function getTables()
    {
        $tables = DB::select('SHOW TABLES');
        $tableNames = array_map(function($table) {
            return array_values((array)$table)[0];
        }, $tables);
        
        return response()->json($tableNames);
    }
    
    public function getTableSchema($table)
    {
        $columns = DB::select("DESCRIBE $table");
        $indexes = DB::select("SHOW INDEX FROM $table");
        
        return response()->json([
            'columns' => $columns,
            'indexes' => $indexes
        ]);
    }
}