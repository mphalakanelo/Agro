<?php

namespace App\Http\Controllers\Admin\Support;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Support\CaseColor;
use Exception;
use Yajra\DataTables\Facades\DataTables;


class CaseColorController extends Controller
{
    //
    //TODOD Permission for create case colors
    public function __construct()
    {
        $this->middleware(['permission:list-case-color|create-case-color|edit-case-color|delete-case-color']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.support.casecolor.index');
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
            $data = CaseColor::all();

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
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href="' . route('admin.support.case-color.edit', $data->id) . '"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="' . route('admin.support.case-color.delete', $data->id) . '"><i class="dw dw-delete-3"></i> Delete</a>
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
            return view('admin.support.casecolor.create');
        } catch (Exception $ex) {
            return redirect()->back();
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
                    'name' => ['required', 'string', 'max:255', 'unique:case_color'],
                    'color_code' =>  ['required', 'string', 'max:255', 'unique:case_color'],
                ]
            );
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                //if duplicate return error
                $duplicate = CaseColor::where('name', $request->name)->first();
                if ($duplicate) {
                    return redirect()->back()->with('warning', 'color code already exits');
                    //return response()->json(['message' => 'duplicate name entry', 'status' => 'failed'],404);
                } else {

                    $caseColor = new CaseColor();
                    $caseColor->user_id = auth()->user()->id;  //
                    $caseColor->name = strtolower($request->name);
                    $caseColor->color_code = strtolower($request->color_code);

                    if ($caseColor->save()) {

                        return redirect()->route('admin.support.case-color.index')->with('success', 'Case Color created successfully.');
                        //return response()->json(['message' => 'CaseColor created successfully.','status' =>'success'],200);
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
            $caseColor = CaseColor::findorFail($id);
            return view('admin.support.casecolor.edit', compact('caseColor'));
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
            //code...
            $validator = Validator(
                $request->all(),
                [
                    'name' => ['required', 'string', 'max:255', 'unique:case_color'],
                    'color_code' =>  ['required', 'string', 'max:255', 'unique:case_color'],
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {

                $caseColor =  CaseColor::findorFail($id);
                $caseColor->user_id = auth()->user()->id;  //
                $caseColor->name = strtolower($request->name);
                $caseColor->color_code = strtolower($request->color_code);

                if ($caseColor->save()) {
                    return redirect()->route('admin.support.case-color.index')->with('success', 'Case Color updated successfully.');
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
            $caseColor = CaseColor::find($id);

            if ($caseColor->delete()) {
                return response()->json(['message' => 'recorded deleted', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }
}
