<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebController extends Controller
{
    public function index()
    {
        return view('welcome');
    }
    
    public function dashboard()
    {
        $tables = DB::select('SHOW TABLES');
        $tableCount = count($tables);
        
        // Get sample data for demonstration
        $users = DB::table('users')->take(5)->get();
        $orders = DB::table('orders')->take(5)->get();
        $products = DB::table('products')->take(5)->get();
        
        return view('dashboard', compact('tables', 'tableCount', 'users', 'orders', 'products'));
    }
    
    public function repl()
    {
        return view('repl');
    }
}