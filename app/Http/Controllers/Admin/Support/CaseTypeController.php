<?php

namespace App\Http\Controllers\Admin\Support;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Support\CaseType;

use App\Models\Admin\Support\CaseColor;
use Exception;
use Yajra\DataTables\Facades\DataTables;

use function Complex\sec;

class CaseTypeController extends Controller
{

    public function index()
    {
        //
        return view('admin.support.casetype.index');
    }

    public function __construct()
    {
        $this->middleware(['permission:list-case-type|create-case-type|edit-case-type|delete-case-type|view-support-module']);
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
            $data = CaseType::all();

            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->diffForHumans();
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
                        <div class="dropdown-menu dropdown-menu-left dropdown-menu-icon-list">
                            <a class="dropdown-item" href="' . route('admin.support.case-type.edit', $data->id) . '"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="' . route('admin.support.case-type.delete', $data->id) . '"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';
                    return $actions;
                })
                ->rawColumns(['user_id', 'actions'])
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
            $colors = CaseColor::all();
            $caseColors = CaseType::all();
            $selectedColors = $caseColors->pluck('color_id')->toArray();

            return view('admin.support.casetype.create', compact('colors', 'selectedColors'));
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

            $validator = Validator(
                $request->all(),
                [
                    'color_id' =>  ['required', 'unique:case_type'],
                    'name' => ['required', 'string', 'max:255'],
                    'description' =>  ['required'],

                ]
            );
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                //if duplicate return error
                $duplicate = CaseType::where('name', $request->name)->first();
                if ($duplicate) {
                    return redirect()->back()->with('warning', 'case type already exits');
                    //return response()->json(['message' => 'duplicate name entry', 'status' => 'failed'],404);
                } else {

                    $caseType = new CaseType();
                    $caseType->user_id = auth()->user()->id;  //
                    $caseType->name = strtolower($request->name);
                    $caseType->color_id = strtolower($request->color_id);
                    $caseType->description = strtolower($request->description);

                    if ($caseType->save()) {

                        return redirect()->route('admin.support.case-type.index')->with('success', 'Case type created successfully.');
                    } else {
                        return redirect()->back()->with('warning', 'something went wrong, please try again.');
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

            $caseType = CaseType::findorFail($id);
            $colors = CaseColor::all();


            return view('admin.support.casetype.edit', compact('caseType', 'colors'));
        } catch (Exception $ex) {
            return redirect()->back()->with('warning', $ex->getMessage());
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
            //code...
            $validator = Validator(
                $request->all(),
                [

                    'color_id' =>  ['required', 'unique:case_type'],
                    'name' => ['required', 'string', 'max:255'],

                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {


                $caseType =  CaseType::findorFail($id);
                $caseType->user_id = auth()->user()->id;  //
                $caseType->name = strtolower($request->name);
                $caseType->color_id = strtolower($request->color_id);
                $caseType->description = strtolower($request->description);

                if ($caseType->save()) {
                    return redirect()->route('admin.support.case-type.index')->with('success', 'Case Type updated successfully.');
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
            $caseType = CaseType::find($id);

            if ($caseType->delete()) {
                return response()->json(['message' => 'recorded deleted', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }
}
