<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\KycDocuments;
use App\Models\BusinessComplianceDocument;
use App\Models\Business;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;


class KYCController extends Controller
{
    //

    /**
     * show user kyc
     * @method ['GET']
     * @param $id
     * @return View
     */
    public function index()
    {
        try {
            //code...
            return view('admin.kyc.index');
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->back()->with('warning', $ex->getMessage());
        }
    }

    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function dataTable()
    {
        try {

            //code...
            // $data = KycDocuments::all();
            $data = Business::with(['businessComplianceDocument'])->where('user_id', auth()->user()->id)->get();

            //return $data;
            return DataTables::of($data)
                ->editColumn('uploaded_at', function ($data) {
                    if ($data->businessComplianceDocument != null) {
                        return $data->businessComplianceDocument->created_at->diffForHumans();
                    } else {
                        return 'N/A';
                    }
                })
                /* ->editColumn('auth_by', function($data){
                return $data->auth_by;
                //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
              })*/
                ->editColumn('cipa_doc', function ($data) {
                    //return $data->agent->profile->firstname .' '. $data->agent->profile->lastname;\
                    if ($data->businessComplianceDocument != null) {
                        if ($data->businessComplianceDocument->cipa_doc != null) {
                            return '<span class="badge badge-success">uploaded</span>';
                        } else {
                            return '<span class="badge badge-dark">not available</span>';
                        }
                    } else {
                        return '<span class="badge badge-dark">not available</span>';
                    }
                })
                ->editColumn('affidavit', function ($data) {
                    //return $data->agent->profile->firstname .' '. $data->agent->profile->lastname;
                    if ($data->businessComplianceDocument != null) {
                        if ($data->businessComplianceDocument->affidavit != null) {
                            return '<span class="badge badge-success">uploaded</span>';
                        } else {
                            return '<span class="badge badge-dark">not available</span>';
                        }
                    } else {
                        return '<span class="badge badge-dark">not available</span>';
                    }
                })
                ->editColumn('verification_status', function ($data) {
                    //return $data->agent->profile->firstname .' '. $data->agent->profile->lastname;
                    if ($data->businessComplianceDocument != null) {
                        if ($data->businessComplianceDocument->verification_status == 1) {

                            return '<span class="badge badge-success">verified</span>';
                        } else {
                            return '<span class="badge badge-dark">not verified</span>';
                        }
                    } else {
                        return '<span class="badge badge-dark">not verified</span>';
                    }
                })

                ->addColumn('actions', function ($data) {
                    $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="' . route('user-kyc.view', $data->id) . '"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href="' . route('business.profile', $data->uuid) . '"><i class="dw dw-edit2"></i> Edit</a>
                        </div>
                    </div>';


                    return $actions;
                })
                ->rawColumns(['name', 'cipa_doc', 'affidavit', 'verification_status', 'actions'])
                ->make(true);
        } catch (Exception $ex) {
            //throw $th;
        }
    }
    // calling index and view for kyc documents
    public function documents()
    {
        //$data = Business::with(['businessComplianceDocument'])->where('user_id',auth()->user()->id)->get();
        //return $data;
        return view('kycdocuments.index');
    }

    public function view($id)
    {
        $business = Business::with(['businessComplianceDocument'])->find($id);

        return view('kycdocuments.view', compact('business'));
    }
    /**
     * show user kyc
     * @method ['GET']
     * @param $id
     * @return View
     */
    public function show($id)
    {
        try {
            //code...
            return view('admin.kyc.show');
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->back()->with('warning', $ex->getMessage());
        }
    }
}
