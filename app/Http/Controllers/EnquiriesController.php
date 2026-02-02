<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
use Exception;
use App\Models\Admin\EnquiryType;
use App\Models\Enquiries;
use Illuminate\Support\Facades\DB;

use Yajra\DataTables\Facades\DataTables;

class EnquiriesController extends Controller
{
    public function index()
    {


        return view('enquiries.index');
    }

    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function dataTable()
    {
        try {
            $data = Enquiries::with(['enquiryType']);
            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->diffForHumans();
                })
                ->editColumn('status', function ($data) {
                    if ($data->status == 1) {
                        # code...
                        return '<span class="badge badge-success">Responded</span>';
                    } else {
                        # code...
                        return '<span class="badge badge-secondary">Not responded</span>';
                    }
                })
                ->editColumn('enquiry_type_id', function ($data) {
                    if ($data->enquiryType == null) {
                        return 'Not assigned';
                    } else {
                        return $data->enquiryType->name;
                    }
                })
                ->addColumn('actions', function ($data) {
                    $actions = '<div class="dropdown">
                    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <i class="dw dw-more"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                        <a class="dropdown-item" href="' . route('enquiries.view', $data->id) . '"><i class="dw dw-eye"></i> View</a>
                        <a class="dropdown-item" href="#"><i class="dw dw-edit2"></i> Edit</a>
                    </div>
                </div>';


                    return $actions;
                })
                ->rawColumns(['status', 'name', 'enquiry_type_id', 'actions'])
                ->make(true);
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }


    public function enquiryStore(Request $request)
    {
        //
        //return response()->json([ 'data' => $request->all()],200);
        try {

            //return response()->json($request->all());
            //code...

            $validator = Validator(
                $request->all(),
                [
                    'email' => ['required', 'email'],
                    'captcha' => ['required', 'captcha']
                ]
            );
            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Error', 'errorBag' => $validator->getMessageBag()->toArray(), 'statusText' => 'warning'], 202);
            } else {


                $enquiry = new Enquiries();
                //$advertype->user_id = 1;  // for now will be changed to auth()->user->id;
                $enquiry->firstname = $request->firstname;
                $enquiry->lastname = $request->lastname;
                $enquiry->email = $request->email;
                $enquiry->subject = $request->subject;
                $enquiry->message = $request->message;
                $enquiry->enquiry_type_id = $request->enquiry_type_id;


                if ($enquiry->save()) {
                    return response()->json(['message' => 'We will reply your message in a bit.', 'status' => 'success'], 200);
                } else {

                    return response()->json(['message' => 'Something went wrong please try again later.', 'status' => 'failed'], 404);
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function refreshCaptcha()
    {
        return response()->json(['captcha' => captcha_img('flat')]);
    }

    public function view($id)
    {
        $enquiries = Enquiries::find($id);
        return view('enquiries.view', compact('enquiries'));
    }
}
