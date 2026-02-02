<?php

namespace App\Http\Controllers\Admin\Support\AdminSupport;

use App\Http\Controllers\Controller;
use App\Models\Admin\Support\CaseMessage;
use App\Models\Admin\Support\SupportCase;
use App\Models\Admin\Support\CasePriority;
use App\Models\Admin\Support\CaseStatus;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Exception;
use Symfony\Component\HttpKernel\Profiler\Profile;
use Yajra\DataTables\Facades\DataTables;

class AdminSupportController extends Controller
{

    //TODOD Permission for create support Case
    public function __construct()
    {
        //$this->middleware(['permission:list-categories|create-AdminSupport|edit-AdminSupport|delete-AdminSupport']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //

        return view('admin.support.admin.index');
    }

    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */

    public function dataTable()
    {
        try {

            $data = SupportCase::with(['caseStatus', 'user', 'casePriority', 'caseType'])->get();

            return DataTables::of($data)
                ->editColumn('updated_at', function ($data) {
                    return $data->updated_at->diffForHumans();
                })

                ->editColumn('case_priority.name', function ($data) {
                    if ($data->casePriority == null) {
                        return 'unassigned';
                    } else {
                        return $data->casePriority->name;
                    }
                })
                ->editColumn('case_status.name', function ($data) {

                    if ($data->caseStatus == null) {
                        return 'Not assigned';
                    } else {
                        return $data->caseStatus->name;
                    }
                })
                ->editColumn('user_id', function ($data) {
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
                        <a class="dropdown-item" href="' . route('admin.support.support-case.show', $data->id) . '"><i class="dw dw-eye"></i> View</a>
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
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        $casePriorities = CasePriority::all();
        $caseStatuses = CaseStatus::all();
        $agents =  User::role('agent')->get();
        $supportCase = SupportCase::with(['caseStatus', 'user', 'casePriority', 'caseType'])->where('id', $id)->first();
        return view('admin.support.admin.show', compact('supportCase', 'casePriorities', 'caseStatuses', 'agents'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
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
            //return $request;
            //code...
            $validator = Validator(
                $request->all(),
                [
                    'case_priority_id' =>  ['required'],
                    'case_status_id' =>  ['required'],
                    'agent_id' =>  ['required'],
                ]
            );

            if ($validator->fails()) {

                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                //return $request->all();
                $supportCase =  SupportCase::with('caseMessage')->findorFail($id);
                $supportCase->case_priority_id = $request->case_priority_id;
                $supportCase->case_status_id = $request->case_status_id;
                $supportCase->agent_id = $request->agent_id;
                $supportCase->assigned_by = auth()->user()->id;

                foreach ($supportCase->caseMessage as $message) {

                    $message->to = $request->agent_id;
                    $message->update();
                }

                if ($supportCase->save()) {
                    return redirect()->route('admin.support.support-case.index')->with('success', 'The assigned case has been updated successfully.');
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
        //
    }
}
