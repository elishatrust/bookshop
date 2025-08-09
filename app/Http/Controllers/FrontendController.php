<?php

namespace App\Http\Controllers;
// use App\Http\Models\SiteVisitor;

use App\Models\SiteVisitor;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    
    public function log_visit(Request $request)
    {
        $ipAddress = $request->ip();
                
        SiteVisitor::create([
            'ip_address' => $ipAddress,
            'visited_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }
    public function count_visitor()
    {
        $data = SiteVisitor::distinct('ip_address')->count('ip_address');        
        return response()->json(['data' => $data]);
    }
}
