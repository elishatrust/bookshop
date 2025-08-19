<?php

namespace App\Http\Controllers;

use App\Models\Prayers;
use App\Models\Updates;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class UpdateController extends Controller
{
    public function list()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $data = [
                'title' => 'NSUBILI MWAIPOPO-MINISTRY',
                'header' => 'Updates & Events',
            ];

        return view('backend.updates.list', compact('data'));
    }

    public function listView(Request $request)
    {
        $data = Updates::query()
            ->where('archive', '=', 0)
            ->orderBy('id', 'desc')
            ->get();

            return view('backend.updates.list_view', compact('data'));
    }

    // public function saveUpdate(Request $request)
    // {
    //     try {

    //         $request->validate([
    //             'full_name' => 'required|string|max:255',
    //             'username' => 'required|string|max:255',
    //             'user_email' => 'required|email',
    //             'location' => 'required|string|max:255',
    //             'password' => 'nullable|string|min:3',
    //             'phone' => 'required|digits:10',
    //             'user_role' => 'required|string',
    //             'user_status' => 'required|in:0,1',
    //             'hidden_id' => 'nullable',
    //         ]);  

    //         DB::beginTransaction();

    //         $hidden_id = $request->input('hidden_id');
    //         $full_name = $request->input('full_name');
    //         $username = $request->input('username');
    //         $phone = $request->input('phone');
    //         $email = $request->input('user_email');
    //         $location = $request->input('location');
    //         $password = $request->input('password');
    //         $role = $request->input('user_role');
    //         $user_status = $request->input('user_status');
    //         $user_id = Auth::user()->id;   

    //         if(empty($hidden_id)):
    //             $saveData = [
    //                 'name' => $full_name,
    //                 'username' => $username,
    //                 'phone' => $phone,
    //                 'email' => $email,
    //                 'location' => $location,
    //                 'role' => $role,
    //                 'password' => Hash::make($password),
    //                 'status' => $user_status,
    //                 'created_by' => $user_id,
    //                 'updated_by' => $user_id,
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ];

    //             ## Save data
    //             DB::table('users')->insertGetId($saveData);
    //             $message='User saved successfully';

    //         else:

    //             // if($password==null)$password=$password : Hash::make($password);
    //             $saveData = [
    //                 'name' => $full_name,
    //                 'username' => $username,
    //                 'phone' => $phone,
    //                 'email' => $email,
    //                 // 'password' => Hash::make($password),
    //                 'location' => $location,
    //                 'role' => $role,
    //                 'status' => $user_status,
    //                 'updated_by' => $user_id,
    //             ];

    //             $condition=[
    //                 'id'=>Crypt::decrypt($hidden_id),
    //                 'archive'=>0
    //             ];

    //             ## Save data
    //             DB::table('users')->where($condition)->update($saveData);
    //             $message='Updated successfully';

    //         endif;

    //         DB::commit();

    //         return response()->json(['status' => 200, 'message' => $message]);
    //     } catch (\Exception $e) {
    //         DB::rollback();

    //         return response()->json(['status' => 500, 'message' => $e->getMessage()]);
    //     }
    // }

    public function editUpdate($id)
    {
        $data = Prayers::findOrFail($id);

        return response()->json(['data'=>$data, 'id'=>Crypt::encrypt($id)]);
    }

    public function deleteUpdate($id)
    {
        try {
            $data = Updates::where('id', '=', $id)->update(['archive' => 1]);

            if($data)
            {
                $message='Deleted successfully';
                return response()->json(['status' => 200, 'message' => $message]);
            }else{
                $message='Something went wrong. Try again!';
                return response()->json(['status' => 450, 'message' => $message]);
            }

        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }

    }


}
