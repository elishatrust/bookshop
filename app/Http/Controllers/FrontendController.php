<?php

namespace App\Http\Controllers;
// use App\Http\Models\SiteVisitor;

use App\Models\Prayers;
use App\Models\SiteVisitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
    public function save_prayer_request(Request $request)
    {
        try {
                $request->validate([
                    'full_name' => 'required|string|max:255',
                    'phone_number' => 'required|digits:10',
                    'message' => 'nullable',
                ]);  

                DB::beginTransaction();

                $full_name = $request->input('full_name');
                $phone_number = $request->input('phone_number');
                $message = $request->input('message');

                $inputs = [
                    'full_name' => $full_name,
                    'phone_number' => $phone_number,
                    'message' => $message,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                
                $data = Prayers::create($inputs);

                if($data) $message='Message sent successfully';               

                DB::commit();

                return response()->json(['status' => 200, 'message' => $message]);

            } catch (\Exception $e) {

            DB::rollback();

            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }
}
