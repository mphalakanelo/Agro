<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\AdminNotification;
use App\Services\ImageService;
use Illuminate\Support\Facades\Validator;
use Exception;
use Storage;
use Yajra\DataTables\Facades\DataTables;

class AdminNotificationsController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:list-categories|create-category|edit-category|delete-category']);
    }

    public function index()
    {
        # code...

        /* $data = AdminNotification::with(['user'])->get();
        return $data; */
        return view('admin.admin_notifications.index');
    }

    public function dataTable()
    {
        # code...adminNotification
        try {
            //code...
            $data = AdminNotification::with(['user'])->get();
            //return $data;
            return DataTables::of($data)
            ->editColumn('created_at',function($data) {
                return $data->created_at->diffForHumans();
            })
            ->editColumn('user_id', function($data){
                if($data->user_id ==null){
                    return 'not assigned';
                }
                else{
                    if($data->user->profile){

                        return $data->user->profile->firstname .' '. $data->user->profile->lastname;
                    }
                    else{
                        return 'user not available';
                    }
                }
           })
            ->editColumn('content', function($data){
                if($data->content ==null){
                    return 'not assigned';
                }else{
                    return $data->content;
                }

              })

              ->editColumn('title', function($data){
                if($data->title ==null){
                    return 'not assigned';
                }else{
                    return $data->title;
                }

              })

              ->addColumn('actions',function($data) {
                $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="'.route('admin.notifications.edit',$data->id).'"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="'.route('admin.notifications.delete', $data->id).'"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';


                return $actions;
            })
            ->rawColumns(['status','user_id','actions'])
            ->make(true);
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'],500);
        }
    }
    public function createView()
    {
        # code...

        return view('admin.admin_notifications.create');
    }
    public function store(Request $request)
    {
        # code...
        try {

            $validator = Validator($request->all(),
            [
                'title' =>  ['required', 'string'],
                'content' => ['required', 'string', 'max:255'],
            ]);
            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();

            }else{
                //if duplicate return error

                $notification = new AdminNotification();
                $notification->user_id = auth()->user()->id;  //
                $notification->title = strtolower($request->title);
                $notification->content = strtolower($request->content);

                if($notification->save()){

                    return redirect()->route('admin.notifications.index')->with('success','Case type created successfully.');

                }else{
                    return redirect()->back()->with('warning','something went wrong, please try again.');
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    public function editView($id)
    {
        # code...
        $notification = AdminNotification::find($id);

        return view('admin.admin_notifications.edit', compact('notification'));

    }
    public function update(Request $request, $id)
    {
        # code...
        try{
            $notification = AdminNotification::find($id);

            $notification->user_id = auth()->user()->id;  //
            $notification->title = strtolower($request->title);
            $notification->content = strtolower($request->content);

            if($notification->save()){
                return redirect()->route('admin.notifications.index')->with('success','Case Type updated successfully.');
            }else{
                return redirect()->back()->with('warning','Something went wrong, please try again.');
            }

        } catch (Exception $ex) {
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }
    public function delete($id)
    {
        # code...
        try{
            $notification = AdminNotification::find($id);

            if($notification->delete()){
                return response()->json(['message' => 'recorded deleted','status' =>'success'],200);
            }else{
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'],404);
            }

       }catch(Exception $ex){
        return response()->json(['message' => $ex->getMessage(), 'status' => 'error' ],500);

       }
    }
}
