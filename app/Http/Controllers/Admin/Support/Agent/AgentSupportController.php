<?php

namespace App\Http\Controllers\Admin\Support\Agent;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Admin\Support\Agent\AgentCaseList;
use App\Models\Admin\Support\CaseMessage;
use App\Models\Admin\Support\CaseStatus;
use App\Models\Admin\Support\CaseType;
use App\Models\Admin\Support\CasePriority;
use App\Models\Admin\Support\SupportCase;
use Exception;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class AgentSupportController extends Controller
{
    //
    public function __construct()
    {
        // $this->middleware(['permission:list-agentlist|create-agentlist|edit-agentlist|delete-delete']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.support.agent.index');
    }

    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */

    public function dataTable()
    {
        try {
            $data = SupportCase::with(['caseType', 'caseStatus', 'casePriority', 'agent', 'user'])->where('agent_id', auth()->user()->id)->get();

            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->diffForHumans();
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
                            <a class="dropdown-item" href="' . route('admin.support.agent.show', $data->id) . '"><i class="dw dw-edit2"></i> Details</a>
                        </div>
                    </div>';


                    return $actions;
                })
                ->rawColumns(['agent_id', 'actions'])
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
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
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
        $supportCase = SupportCase::with(['caseType', 'caseStatus', 'casePriority', 'agent', 'user'])->find($id);
        return view('admin.support.agent.show', compact('supportCase'));
    }

    public function sendMessage(Request $request, $id)
    {

        try {

            //  return response()->json(['data' => $request->all()]);
            $supportCase = SupportCase::find($id);

            if ($supportCase) {

                $message = CaseMessage::create([
                    'support_case_id' => $id,
                    'content' => strtolower($request->content),
                    'from' => auth()->user()->id,
                    'to' => $supportCase->user_id,
                ]);
                return response()->json(['data' => $message]);

                $message->save();

                return response()->json(['message' => 'Response sent sucessfully', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 404);
            }
        } catch (Exception $ex) {

            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function getMessages(Request $request, $id)
    {
        try {
            //code...
            $messages = CaseMessage::with(['sender', 'receiver'])->where('support_case_id', $id)->orderBy('id', 'asc')->get();

            $output =  view('admin.support.components.messages', ['messages' => $messages])->render();

            return response()->json(['htmlOutput' => $output, 'data' => $messages], 200);
        } catch (\Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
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
