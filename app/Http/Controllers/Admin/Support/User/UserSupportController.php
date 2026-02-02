<?php

namespace App\Http\Controllers\Admin\Support\User;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Support\CaseType;
use App\Models\Admin\Support\SupportCase;
use App\Models\Admin\Support\CaseMessage;
use App\Models\Admin\Support\UserCase;
use Exception;
use Yajra\DataTables\Facades\DataTables;

use Illuminate\Support\Facades\DB;
use function Complex\sec;
use function PHPUnit\Framework\returnSelf;

class UserSupportController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     */
    //


    public function index()
    {
        //
        /* $id = auth()->user()->id;
        $data = SupportCase::where('user_id' , $id)->get();
        */
        return view('admin.support.user.index');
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
            $id = auth()->user()->id;
            $data = SupportCase::with(['caseType', 'caseStatus', 'caseMessage'])->where('user_id', $id)->get();

            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->diffForHumans();
                })
                ->editColumn('user_id', function ($data) {
                    if ($data->user_id == null) {
                        return 'Not assigned';
                    } else {
                        if (isset($data->user->profile)) {
                            return $data->user->profile->firstname . ' ' . $data->user->profile->lastname;
                        } else {
                            return 'User not available';
                        }
                    }
                })
                ->editColumn('case_status.name', function ($data) {

                    if ($data->caseStatus == null) {
                        return 'Not assigned';
                    } else {
                        return $data->caseStatus->name;
                    }
                })

                ->addColumn('actions', function ($data) {
                    $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-left dropdown-menu-icon-list">
                            <a class="dropdown-item" href="' . route('user-support.details', base64_encode($data->id)) . '"><i class="dw dw-eye"></i> View</a>
                        </div>
                    </div>';
                    return $actions;
                })
                ->rawColumns(['user_id', 'actions'])
                ->make(true);
        } catch (Exception $ex) {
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
            $caseTypes = CaseType::all();

            return view('admin.support.user.create', compact('caseTypes'));
        } catch (Exception $ex) {
            return redirect()->back()->with('warning', $ex->getMessage());
        }
    }



    public function details($id)
    {
        //

        $decodedId = base64_decode($id);

        $supportCase = SupportCase::with(['caseType', 'caseStatus', 'caseMessage'])->where('id', $decodedId)->first();

        return view('admin.support.user.details', compact('supportCase'));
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
            DB::beginTransaction();

            $validator = Validator(
                $request->all(),
                [
                    'type' =>  ['required'],
                    'subject' =>  ['required'],
                ]
            );
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                $status = 1;
                $supportCase = SupportCase::create([
                    'user_id' => auth()->user()->id,
                    'case_type_id' => strtolower($request->type),
                    'case_status_id' => $status,
                    'subject' => strtolower($request->subject),
                ]);


                if ($supportCase->save()) {

                    UserCase::create([
                        'user_id' => auth()->user()->id,
                        'case_id' => $supportCase->id,
                    ]);

                    CaseMessage::create([
                        'support_case_id' => $supportCase->id,
                        'content' => strtolower($request->description),
                        'from' => auth()->user()->id,
                    ]);
                    DB::commit();
                    return redirect()->route('user-support.index')->with('success', 'Case type created successfully.');
                } else {
                    DB::rollBack();
                    return redirect()->back()->with('warning', 'something went wrong, please try again.');
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }



    public function sendMessage(Request $request, $id)
    {
        try {
            $decodedId = base64_decode($id);

            $supportCase = SupportCase::find($decodedId);

            if ($supportCase) {
                $message = CaseMessage::create([
                    'support_case_id' => $decodedId,
                    'content' => strtolower($request->content),
                    'from' => auth()->user()->id,
                    'to' => $supportCase->agent_id,
                ]);

                if ($message->save()) {
                    return response()->json(['message' => 'Message Sent', 'status' => 'success'], 200);
                } else {
                    return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
                }
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }


    public function getMessages(Request $request, $id)
    {
        try {
            //code...
            $decodedId = base64_decode($id);
            $messages = CaseMessage::with(['sender', 'receiver'])->where('support_case_id', $decodedId)->orderBy('id', 'asc')->get();

            $output =  view('admin.support.components.messages', ['messages' => $messages])->render();

            return response()->json(['htmlOutput' => $output, 'data' => $messages], 200);
        } catch (\Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }



    public function resolve(Request $request, $id)
    {
        try {
            $resolution = SupportCase::find($id);

            if ($resolution->case_status_id == 2) {
                $status = 1;

                $resolveData = ['case_status_id' => $status];
                $resolution->update($resolveData);
                if ($resolution->save()) {
                    return response()->json(['message' => 'Case opened', 'status' => 'success'], 200);
                } else {
                    return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
                }
            } else {
                $status = 2;

                $reopenData = ['case_status_id' => $status];
                $resolution->update($reopenData);

                if ($resolution->save()) {
                    return response()->json(['message' => 'Case Resolved', 'status' => 'success'], 200);
                } else {
                    return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
                }
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function status(Request $request, $id)
    {
        try {
            $resolution = SupportCase::with(['caseType', 'caseStatus', 'caseMessage'])->find($id);

            $output =  view('admin.support.components.statusbuttons', ['resolution' => $resolution])->render();

            return response()->json(['htmlOutput' => $output], 200);
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }
}
