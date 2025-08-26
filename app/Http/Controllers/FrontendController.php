<?php

namespace App\Http\Controllers;
// use App\Http\Models\SiteVisitor;

use App\Models\Prayers;
use App\Models\SiteVisitor;
use App\Models\Updates;
use App\Models\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontendController extends Controller
{
    
    public function welcome(Request $request)
    {
        // $updates = Updates::query()
        //     ->where('archive', '=', 0)
        //     ->orderBy('id', 'desc')
        //     ->limit(4)
        //     ->get();

        $viewAll = $request->query('view') === 'all';

        $updates = Updates::query()
            ->where('archive', 0)
            ->orderBy('id', 'desc');
    
        if (!$viewAll) {
            $updates->limit(4);
        }
    
        $updates = $updates->get();
            
            

        $uploads = Uploads::query()
            ->where('archive', '=', 0)
            ->orderBy('id', 'desc')
            ->get();

        return view('welcome', compact('uploads','updates','viewAll'));
    }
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
    public function save_prayer_request(Request $request)
    {
        try {
            $request->validate([
                'full_name'    => 'required|string|max:255',
                'phone_number' => 'required|digits:10',
                'message'      => 'nullable|string',
            ]);

            DB::beginTransaction();

            $data = Prayers::create([
                'full_name'    => $request->input('full_name'),
                'phone_number' => $request->input('phone_number'),
                'message'      => $request->input('message'),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            if($data) $message='Message sent successfully';               

            DB::commit();

            return response()->json(['status' => 200, 'message' => $message]);

        } catch (\Throwable $e) { 
            
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'message' => 'Something went wrong. Please Try Again Later.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
