<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;

class AdminController extends Controller
{
    public function dashboard()
{
$users = User::count();
$products = Product::count();
return view('pages.admin.index', compact('users', 'products'));
}
}
