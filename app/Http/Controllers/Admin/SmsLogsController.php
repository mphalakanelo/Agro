<?php

namespace App\Http\Controllers\Admin;
use App\Models\Image;
use App\Http\Controllers\Controller;
use Exception;
use App\Models\Admin\SmsLogs;
use Yajra\DataTables\Facades\DataTables;

class SmsLogsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:super-admin']);
    }
    //

    public function index()
    {
        //
        return view('admin.smslogs.index');
    }

    public function dataTable(){
        try {
            //code...
            $data = SmsLogs::all();
            //return $data;
            return DataTables::of($data)
            ->editColumn('created_at',function($data) {
                return $data->created_at->diffForHumans();
            })
            ->editColumn('message_id', function($data){
                //return $data->agent->profile->firstname .' '. $data->agent->profile->lastname;
                if($data->message_id != null){
                    return $data->message_id;
                    //return $data->assigned_agent_id = 'none';
                }else{
                    return 'n/a';
                }
            })

              ->addColumn('actions',function($data) {
                $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href=""><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url=""><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';


                return $actions;
            })
            ->rawColumns(['status','message_id','user_id','actions'])
            ->make(true);

        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'],500);
        }
    }

}
