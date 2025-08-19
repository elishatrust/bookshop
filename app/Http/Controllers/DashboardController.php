<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $data = [
            'title' => 'NSUBILI MWAIPOPO-MINISTRY',
            'header' => 'Dashboard',
        ];

        $userRole = Auth::user()->role;

        if ($userRole == '1') 
        {
            $user = User::where('archive','=',0)->count();
            // $inactiveUser = User::getCountableInactive();
            // $product = ProductModel::getCountable();
            // $category = CategoryModel::getCountable();
            // $warehouse = WarehouseModel::getCountable();
            // $sales = SaleModel::getCountable();    
            return view('backend.dashboard.admin_dashboard', compact('data','user'));
        } 
        elseif ($userRole == '2') 
        {
            $warehouse = $product = $category = null;
            return view('backend.dashboard.user_dashboard', compact('data', 'warehouse', 'product', 'category'));
        } 
        else 
        {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }

    }
}
