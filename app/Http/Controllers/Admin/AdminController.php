<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TestAmazonSes;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Business;
use Yajra\DataTables\DataTables;
use App\Services\Sms;
use Illuminate\Support\Facades\Hash;
use Exception;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin\FlaggedEmails;
class AdminController extends Controller
{

    public function __construct()
    {
        $this->middleware(['role:super-admin|admin']);
    }

    public function testMailServices(){

        $mailTo = 'tumisangmogotsi@outlook.com';
        $content = 'testing email service is working fine';
         //no send policy

        $isEmailFlagged = FlaggedEmails::where('email_address', $mailTo)->exists();
        if($isEmailFlagged){
        }else{
            $sendMail = Mail::to($mailTo)->send(new TestAmazonSes($content));
            return $sendMail;
        }
    }
    public function resetDefultPassword(){

        $defaultPassword = '111111';

        User::find(auth()->user()->id)->update(['password'=> Hash::make($defaultPassword)]);

        return "password Updated";

    }

    //function to drop the Application Logs Table in mysql2
    public function dropApplicationLogs(){
        try {
            //code...
            $drop  = Schema::connection(config('activitylog.database_connection'))->dropIfExists(config('activitylog.table_name'));
            if($drop){
                return 'Aplication Logs Table Dropped';
            }else{
                return 'Something, went wrong either the table has alread been dropped or you have a mysql error';
            }
        } catch (Exception $ex) {
            //throw $th;
            return $ex->getMessage();
        }
    }

    public function testSmsMessage(){
        try {
            //code...
            $cellphone = '76710242';
            $contents = 'Hello this is a test message from System';
            $user_id = '2';

            $data = [
            'cellphone' => $cellphone,
            'contents' => $contents,
            'user_id' => $user_id,
           ];


           $response = Sms::sendText($data);

            return $response;
        } catch (Exception $ex) {
            //throw $th;
            return response()->json($ex->getMessage());
        }

    }


    public function allBusinesses(){

        return view('business.all-business');
    }

    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
     public function businessDataTable(){
        try {

            $data = Business::with(['user'])->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
            ->editColumn('created_at',function($data) {
                return $data->created_at;
            })
            ->editColumn('user_id', function($data){
                if($data->user != null){
                    if(isset($data->user->profile)){
                        return $data->user->profile->firstname .' '. $data->user->profile->lastname;
                    }else{
                        return  '<span class="badge badge-dark">Owner not found</span>';
                    }
                }else{
                    return '<span class="badge badge-dark">Owner not found</span>';
                }

              })
              ->editColumn('assigned_agent_id', function($data){

                if($data->assigned_agent_id != null){
                    if(isset($data->agent->profile)){
                        return $data->agent->profile->firstname .' '. $data->agent->profile->lastname;
                    }
                    else{
                        return null;
                    }
                }else{
                    return $data->assigned_agent_id = 'None Assigned';
                }
            })
              ->addColumn('actions',function($data) {
                  $actions =
                    '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list" role="menu">
                            <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href="'.route('agents.edit',$data->id).'"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="'.route('business.deleteBusiness', base64_encode($data->id)).'"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';
                return $actions;
            })
            ->rawColumns(['status','user_id','actions','name'])
            ->make(true);
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'],500);
        }
    }
}
