<?php

namespace App\Http\Controllers\Admin\Support;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Admin\Support\CaseStatus;
use App\Models\Admin\Support\CaseColor;
use Exception;
use Yajra\DataTables\Facades\DataTables;



class CaseStatusController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware(['permission:list-case-status|create-case-status|update-case-status|delete-case-status']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        //$casestatus = CaseStatus::all();
        //return $casestatus;
        return view('admin.support.casestatus.index');
    }

    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */

    public function dataTable()
    {
        try {
            $data = CaseStatus::all();

            //return response()->json(['message' => $data, 'status' => 'error']);
            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at;
                })

                ->editColumn('name', function ($data) {
                    return $data->name;
                    //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
                })

                ->editColumn('user_id', function ($data) {
                    // return $data->user_id;
                    if ($data->user_id == null) {

                        return 'not assigned';
                    } else {
                        if (isset($data->user->profile)) {

                            return $data->user->profile->firstname . ' ' . $data->user->profile->lastname;
                        } else {
                            return 'user not available';
                        }
                    }
                })

                ->addColumn('actions', function ($data) {
                    $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href="' . route('admin.support.case-status.edit', $data->id) . '"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="' . route('admin.support.case-status.delete', $data->id) . '"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';


                    return $actions;
                })
                ->rawColumns(['user_id', 'actions',])
                ->make(true);
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try {

            $colors = Casecolor::all();
            $statusColors = CaseStatus::all();
            $selectedColors = $statusColors->pluck('color_id')->toArray();
            return view('admin.support.casestatus.create', compact('selectedColors', 'colors'));
        } catch (Exception $ex) {
            return redirect()->back()->with('warning', $ex->getMessage());
        }
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            //return response()->json($request->all());
            //code...
            $validator = Validator(
                $request->all(),
                [
                    'name' => ['required', 'string', 'max:255', 'unique:case_status'],
                    'color_id' =>  ['required', 'string', 'max:255', 'unique:case_status'],
                ]
            );
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                //if duplicate return error
                $duplicate = CaseStatus::where('name', $request->name)->first();
                if ($duplicate) {
                    return redirect()->back()->with('warning', 'case status already exits');
                    //return response()->json(['message' => 'duplicate name entry', 'status' => 'failed'],404);
                } else {

                    $caseStatus = new CaseStatus();
                    $caseStatus->user_id = auth()->user()->id;  //
                    $caseStatus->name = strtolower($request->name);
                    $caseStatus->color_id = strtolower($request->color_id);
                    // $caseStatus->color_name = strtolower($request->color_name);



                    if ($caseStatus->save()) {

                        return redirect()->route('admin.support.case-status.index')->with('success', 'Case Status created successfully.');
                        //return response()->json(['message' => 'caseStatus created successfully.','status' =>'success'],200);
                    } else {
                        return redirect()->back()->with('warning', 'something went wrong, please try again.');
                        //return response()->json(['message' => 'something went wrong, please try again.', 'status' => 'failed'],404);
                    }
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $caseStatus = CaseStatus::findorFail($id);
            $caseColor = Casecolor::all();
            return view('admin.support.casestatus.edit', compact('caseStatus', 'caseColor'));
        } catch (Exception $ex) {
            return redirect()->back();
        }
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            // return $request->all();

            //return $request;
            //code...
            $validator = Validator(
                $request->all(),
                [
                    'color_id' =>  ['required', 'unique:case_status'],
                    'name' => ['required', 'string', 'max:255',],
                ]
            );

            if ($validator->fails()) {

                return redirect()->back()->withErrors($validator)->withInput();
            } else {

                $caseStatus =  CaseStatus::findorFail($id);
                $caseStatus->user_id = auth()->user()->id;
                $caseStatus->name = strtolower($request->name);
                $caseStatus->color_id = strtolower($request->color_id);

                if ($caseStatus->save()) {
                    return redirect()->route('admin.support.case-status.index')->with('success', 'Case Status updated successfully.');
                } else {
                    return redirect()->back()->with('warning', 'Something went wrong, please try again.');
                }
            }
        } catch (Exception $ex) {
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $caseStatus = CaseStatus::find($id);

            if ($caseStatus->delete()) {
                return response()->json(['message' => 'recorded deleted', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }
}
