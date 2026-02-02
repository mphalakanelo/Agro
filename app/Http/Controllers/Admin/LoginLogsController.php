<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\UserLogins;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Exception;


class LoginLogsController extends Controller
{

     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.loginlogs.index');
    }

    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
     public function dataTable(){
        try {
            //code...
            $data = UserLogins::orderBy('created_at', 'desc')->get();
            //return $data;
            return DataTables::of($data)
            ->editColumn('created_at',function($data) {
                return $data->created_at->diffForHumans();
            })
            ->rawColumns(['auth_field','ip_address','operating_system_name','browser_name','location'])
            ->make(true);

        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'],500);
        }
    }

}

