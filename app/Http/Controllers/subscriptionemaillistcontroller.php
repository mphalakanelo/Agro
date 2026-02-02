<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionEmailList;
use App\Models\User;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SubscriptionEmailListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('subcriptions.index');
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
            $data = SubscriptionEmailList::all();
            //return $data;
            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->diffForHumans();
                })
                ->editColumn('status', function ($data) {
                    if ($data->status == 1) {
                        # code...
                        return '<span class="badge badge-success">Active</span>';
                    } else {
                        # code...
                        return '<span class="badge badge-secondary">Disabled</span>';
                    }
                })
                /* ->editColumn('user_id', function($data){
                return $data->user_id;
                //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
              }) */
                ->addColumn('actions', function ($data) {
                    $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href="#"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="' . route('subscriptions.delete', $data->id) . '"><i class="dw dw-delete-3"></i> Delete</a>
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
        try {
            //return response()->json(['data' => $request->all()],200);
            //code...
            $validator = Validator(
                $request->all(),
                [
                    'email' => ['required', 'email'],
                ]
            );

            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Errors', 'errorBag' => $validator->errors()->getMessages(), 'status' => 'warning']);
            } else {

                $status = 1;

                $subscriptionEmailList = new SubscriptionEmailList();
                $subscriptionEmailList->email = $request->email;
                $subscriptionEmailList->status = $status;
                if ($subscriptionEmailList->save()) {
                    return response()->json(['message' => 'You will recieve news and notifications about Botswana Services', 'status' => 'success'], 200);
                } else {
                    return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SubscriptionEmailList  $subscriptionEmailList
     * @return \Illuminate\Http\Response
     */
    public function show(SubscriptionEmailList $subscriptionEmailList)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SubscriptionEmailList  $subscriptionEmailList
     * @return \Illuminate\Http\Response
     */
    public function edit(SubscriptionEmailList $subscriptionEmailList)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SubscriptionEmailList  $subscriptionEmailList
     * @return \Illuminate\Http\Response
     */
    public function updatePreference(Request $request, $email)
    {
        try {
            //
            //
            $users = SubscriptionEmailList::where('email', $email)->get();

            //check if business exits
            if ($users) {
                //delete all istances of this email
                foreach ($users as $user) {

                    $subscriptionEmailList = SubscriptionEmailList::findorFail($user['id']);
                    $subscriptionEmailList->delete();
                }
                //create  just one
                $subscriptionEmailList = new SubscriptionEmailList();
                $subscriptionEmailList->email = $email;
                $subscriptionEmailList->status = $request->status;
                $subscriptionEmailList->save();
                return response()->json(['message' => 'Preferences updated', 'status' => 'success'], 200);
            } else {
                $subscriptionEmailList = new SubscriptionEmailList();

                $subscriptionEmailList->email = $email;
                $subscriptionEmailList->status = $request->status;

                $subscriptionEmailList->save();

                return response()->json(['message' => 'Preferences updated', ' status' => 'success'], 200);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $email, 'status' => 'error'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SubscriptionEmailList  $subscriptionEmailList
     * @return \Illuminate\Http\Response
     */
    public function destroy(SubscriptionEmailList $subscriptionEmailList, $id)
    {
        //
        {
            try {
                $subscriptionEmailList = SubscriptionEmailList::find($id);

                if ($subscriptionEmailList->delete()) {
                    return response()->json(['message' => 'recorded deleted', 'status' => 'success'], 200);
                } else {
                    return response()->json(['message' => 'failed to delete record', 'status' => 'failed'], 404);
                }
            } catch (Exception $ex) {
                return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
            }
        }
    }
}
