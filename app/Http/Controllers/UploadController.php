<?php

namespace App\Http\Controllers;

use App\Models\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class UploadController extends Controller
{
    public function list()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $data = [
                'title' => 'NSUBILI MWAIPOPO-MINISTRY',
                'header' => 'Upload Books',
            ];

        return view('backend.uploads.list', compact('data'));
    }

    public function listView(Request $request)
    {
        $data = Uploads::query()
            ->where('archive', '=', 0)
            ->orderBy('id', 'desc')
            ->get();

        return view('backend.uploads.list_view', compact('data'));
    }
    public function saveUpload(Request $request)
    {
        try {

            $request->validate([
                'title'       => 'required|string|max:255',
                'description' => 'required|string',
                'selling_price' => 'required|numeric',
                'discount'      => 'required|numeric|min:0',
                'attachment'  => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
                'book_status' => 'required|in:0,1',
                'hidden_id'   => 'nullable',
            ]);

            DB::beginTransaction();

            $hidden_id   = $request->input('hidden_id');
            $title       = $request->input('title');
            $description = $request->input('description');
            $selling_price = $request->input('selling_price');
            $discount = $request->input('discount');
            $book_status = $request->input('book_status');
            $user_id     = Auth::id();
            $attachment  = null;

            if ($request->hasFile('attachment')) {
                $attachment = $request->file('attachment')->store('uploads/updates', 'public');
            }

            if ($discount > 0) {
                $selling_price = $selling_price - $discount;
            }

            if (empty($hidden_id)) :
                $data = Uploads::create([
                    'title'       => $title,
                    'description' => $description,
                    'selling_price' => $selling_price,
                    'discount' => $discount,
                    'attachment'  => $attachment,
                    'status'      => $book_status,
                    'created_by'  => $user_id,
                    'updated_by'  => $user_id,
                ]);
    
                $message = 'Upload saved successfully';

            else:

                $id = Crypt::decrypt($hidden_id);
                $updateData = [
                    'title'       => $title,
                    'description' => $description,
                    'selling_price' => $selling_price,
                    'discount' => $discount,
                    'attachment'  => $attachment,
                    'status'      => $book_status,
                    'updated_by'  => $user_id,
                    'updated_at'  => now(),
                ];
    
                if ($attachment) {
                    $updateData['attachment'] = $attachment;
                }
    
                $affected = Uploads::where(['id' => $id, 'archive' => 0])->update($updateData);
    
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
    public function editUpload($id)
    {
        $data = Uploads::findOrFail($id);

        return response()->json(['data'=>$data, 'id'=>Crypt::encrypt($id)]);
    }
    public function deleteUpload($id)
    {
        try {
            $data = Uploads::where('id', $id)->update(['archive' => 1]);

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
