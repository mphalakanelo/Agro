<?php

namespace App\Http\Controllers;

use App\Models\Leads;
//use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;


class LeadsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:super-admin|admin|agent']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data = Leads::all();/*
        return $data; */
        return view('lead.index');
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
            $data = Leads::all();
            //return $data;
            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->diffForHumans();
                })
                ->editColumn('user_id', function ($data) {
                    return $data->user_id;
                    //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
                })
                ->addColumn('actions', function ($data) {
                    $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href="' . route('lead.edit', $data->id) . '"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="' . route('lead.delete', $data->id) . '"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';


                    return $actions;
                })
                ->rawColumns(['status', 'actions'])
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
        //
        try {
            return view('lead.create');
        } catch (Exception $ex) {

            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function saveFromGoogleSheets(Request $request)
    {
        return $request->all();
        //
        try {
            //code...
            $validator = Validator(
                $request->all(),
                [
                    'firstname' => ['required', 'string', 'max:255'],
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {

                $leads = new Leads();
                $leads->user_id = auth()->user()->id;
                $leads->firstname = $request->firstname;
                $leads->email = $request->email;
                $leads->cellnumber = $request->cellnumber;
                $leads->businessname = $request->businessname;
                $leads->location = $request->location;

                if ($leads->save()) {

                    return redirect()->route('lead.index')->with('success', 'Lead has been created successfully.');
                } else {

                    return redirect()->route('lead.index')->with('warning', 'something went wrong, please try again.');
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    public function store(Request $request)
    {
        //
        try {
            //return response()->json(['data' => $request->all()],200);
            //code...
            $validator = Validator(
                $request->all(),
                [
                    'firstname' => ['required', 'string', 'max:255'],
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {

                $leads = new Leads();
                $leads->user_id = auth()->user()->id;
                $leads->firstname = $request->firstname;
                $leads->email = $request->email;
                $leads->cellnumber = $request->cellnumber;
                $leads->businessname = $request->businessname;
                $leads->location = $request->location;

                if ($leads->save()) {

                    return redirect()->route('lead.index')->with('success', 'Lead has been created successfully.');
                } else {

                    return redirect()->route('lead.index')->with('warning', 'something went wrong, please try again.');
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
        //
        try {

            $leads = Leads::findorFail($id);
            return view('lead.edit', compact('leads'));
        } catch (Exception $ex) {

            return redirect()->back()->with('error', $ex->getMessage());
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
        //
        try {
            //return response()->json(['data' => $request->all()],200);
            //code...
            $validator = Validator(
                $request->all(),
                [
                    'firstname' => ['required', 'string', 'max:255'],
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {

                $leads = Leads::findorFail($id);
                $leads->user_id = auth()->user()->id;
                $leads->firstname = $request->firstname;
                $leads->email = $request->email;
                $leads->cellnumber = $request->cellnumber;
                $leads->businessname = $request->businessname;
                $leads->location = $request->location;

                if ($leads->save()) {

                    return redirect()->route('lead.index')->with('success', 'Lead has been created successfully.');
                } else {

                    return redirect()->route('lead.index')->with('warning', 'something went wrong, please try again.');
                }
            }
        } catch (Exception $ex) {
            //throw $th;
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
        //
        try {

            $leads = Leads::find($id);

            if ($leads->delete()) {
                return response()->json(['message' => 'recorded deleted', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'], 404);
            }
        } catch (\Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'statusText' => 'error'], 500);
        }
    }
}
