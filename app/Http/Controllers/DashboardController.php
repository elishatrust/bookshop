<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\Prayers;
use App\Models\Updates;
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

            $prayer_requests = Prayers::query()
                ->where('archive', 0)
                ->orderBy('id', 'desc')
                ->limit(5)
                ->get();
            $users = User::where('archive','=',0)->count();
            $prayers = Prayers::where('archive','=',0)->count();
            $updates = Updates::where('archive','=',0)->count();
            $orders = Updates::where('archive','=',0)->count();
            return view('backend.dashboard.admin_dashboard', compact('data','prayer_requests','users','prayers','updates','orders'));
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
