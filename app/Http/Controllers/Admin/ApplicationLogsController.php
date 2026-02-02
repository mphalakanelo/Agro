<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\EmailLog;
use App\Models\User;
use Illuminate\Http\Request;
use Exception;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\DataTables;

class ApplicationLogsController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware(['role:super-admin','permission:list-activity_logs']);
    }

    public function index(){
        $activityLogs = Activity::get();
        return view('admin.system.activity-log',compact('activityLogs'));
    }

    public function emailLogs(){

        return view('admin.system.email-log');
    }

    public function dataTables(){
        try {
            //code...
            $data = Activity::all();
            return DataTables::of($data)
            ->editColumn('causer_id', function($data){
                $user = User::find($data->causer_id);
                if($user){
                   // return $user->id;
                    return $user->profile->firstname .' '. $user->profile->lastname;
                }else{
                    return 'n/a';
                }

            });

        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['error'=>$ex->getMessage()],500);
        }
    }

public function emailLogDataTables(){
        try {
            //code...
            $data = EmailLog::all();
            return DataTables::of($data)->make(true);

        } catch (Exception $ex) {
            return response()->json(['error'=>$ex->getMessage()],500);
        }
    }
}
