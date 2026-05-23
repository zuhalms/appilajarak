<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Fungsi ini bertugas memanggil file dashboard.blade.php di folder views/admin
        return view('admin.dashboard');
    }
}