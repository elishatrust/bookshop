<?php

namespace App\Http\Controllers;

use App\Models\Updates;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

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

    public function saveUpdate(Request $request)
    {
        try {

            $request->validate([
                'title'       => 'required|string|max:255',
                'description' => 'required|string',
                'attachment'  => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
                'show_status' => 'required|in:0,1',
                'hidden_id'   => 'nullable',
            ]);

            DB::beginTransaction();

            $hidden_id   = $request->input('hidden_id');
            $title       = $request->input('title');
            $description = $request->input('description');
            $show_status = $request->input('show_status');
            $user_id     = Auth::id();
            $attachment  = null;

            if ($request->hasFile('attachment')) {
                $attachment = $request->file('attachment')->store('uploads/updates', 'public');
            }

            if (empty($hidden_id)) :
                $data = Updates::create([
                    'title'       => $title,
                    'description' => $description,
                    'attachment'  => $attachment,
                    'status'      => $show_status,
                    'created_by'  => $user_id,
                    'updated_by'  => $user_id,
                ]);
    
                $message = 'Update saved successfully';

            else:

                $id = Crypt::decrypt($hidden_id);
                $updateData = [
                    'title'       => $title,
                    'description' => $description,
                    'status'      => $show_status,
                    'updated_by'  => $user_id,
                    'updated_at'  => now(),
                ];
    
                if ($attachment) {
                    $updateData['attachment'] = $attachment;
                }
    
                $affected = Updates::where(['id' => $id, 'archive' => 0])->update($updateData);
    
                if (!$affected) {
                    throw new \Exception("Record not found or archived");
                }
    
                $message = 'Update modified successfully';
    
            endif;

            DB::commit();

            return response()->json(['status' => 200, 'message' => $message]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function editUpdate($id)
    {
        $data = Updates::findOrFail($id);

        return response()->json(['data'=>$data, 'id'=>Crypt::encrypt($id)]);
    }

    public function deleteUpdate($id)
    {
        try {
            $data = Updates::where('id', $id)->update(['archive' => 1]);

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
