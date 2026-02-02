<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Hash;
use App\Models\UserProfile;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;


class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:super-admin|admin','permission:list-users|create-user|edit-user|delete-user']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.users.index');
    }

/**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function dataTable(){
        try {
            //code...
            $data = User::with('roles')->get();

            return DataTables::of($data)
            ->editColumn('created_at',function($data) {
                return $data->created_at->diffForHumans();
            })
            ->editColumn('status', function($data){
                if ($data->status == 1) {
                    # code...
                    return '<span class="badge badge-success">Active</span>';
                } elseif ($data->status == 2) {
                    # code...
                    return '<span class="badge badge-warning">Suspended</span>';
                } elseif ($data->status == 3) {
                    # code...
                    return '<span class="badge badge-danger">Disabled</span>';
                }else{
                    return '<span class="badge badge-secondary">Suspend</span>';
                }
            })->editColumn('verified', function($data){
                if ($data->verified == 1) {
                    # code...
                    return '<span class="badge badge-success">Verified</span>';
                } else{
                    # code...
                    return '<span class="badge badge-light">Unverfied</span>';
                }

            })->addColumn('actions',function($data) {
                $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="'.route('admin.users.show',$data->id).'"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href="'.route('admin.users.edit',$data->id).'"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="'.route('admin.users.delete', $data->id).'"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';


                return $actions;
            })
            ->rawColumns(['status','actions','verified'])
            ->make(true);

        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'],500);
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
        try{
            $roles = Role::all();
            return view('admin.users.create', compact('roles'));

        }catch(Exception $ex){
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
        //
        try {
           // return response()->json([ 'data' => $request->all()],200);
            //code...
            $validator = Validator($request->all(),
            [
                'email' => ['required','email','unique:users'],
            ]);
            if($validator->fails()){
                return response()->json(['message' =>'Validation Errors', 'errorBag' => $validator->errors()->getMessages(),'status' =>'warning']);
            }else{
                $status = 0;

                $defaultPassword = '111111';

                $user = new User();
                $user->email = $request->email;
                $user->cellphone = $request->cellphone;
                $user->password = Hash::make($defaultPassword);
                $user->verified = 1;

                if($request->status == 'on'){
                    //account is activate
                    $status = 1;
                }else{
                    $status = 0;
                }
                $user->status = $status;

                if($user->save()){

                    $userprofile = new UserProfile();
                    $userprofile->user_id = $user->id;
                    $userprofile->firstname = $request->firstname;
                    $userprofile->lastname = $request->lastname;
                    $userprofile->nationality = $request->nationality;
                    $userprofile->date_of_birth = Carbon::parse($request->date_of_birth)->format('Y-m-d');
                    $userprofile->gender = $request->gender;

                    $roles = Role::get();
                    $user->assignRole($roles->role = $request->role);

                    $userprofile->save();
                    return response()->json(['message' => 'User created','status' => 'success' ],200);
                    //return back()->with('success','Item created successfully!');
                }else{
                    return response()->json(['message' => 'Something went wrong, please try again later',' status' => 'warning' ],400);
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' =>'error'], 500);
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
        //return view('admin.users.view');
        try{
            $user =  User::find($id);
            return view('admin.users.view', compact('user'));

        }catch(Exception $ex){
            return redirect()->back()->with('error', $ex->getMessage());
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
        //
        try{
            $user = User::with('roles')->findorFail($id);

            $userRoles = $user->roles;

            $assignedRolesId = array();

            foreach ($userRoles as $role) {
                # code...
                array_push($assignedRolesId,$role->id);

            }

            $roles = Role::all();
            return view('admin.users.edit', compact('user','roles','assignedRolesId'));

        }catch(Exception $ex){
            return redirect()->back();
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @param $id
     */
    public function update(Request $request,$id)
    {
        //
        try {
            //return response()->json($request->all());
            //code...
            $validator = Validator($request->all(),
            [
                'email' => ['required','email'],

            ]);
            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }else{
                $status = 0;

               // $defaultPassword = '111111';

                $user = User::find($id);
                $user->email = $request->email;
                $user->cellphone = $request->cellphone;
                if($request->status == 'on'){
                    //account is activate
                    $status = 1;
                }else{
                    $status = 0;
                }
                $user->status = $status;

                if($user->save()){

                    $userprofile = UserProfile::find($user->profile->id);
                    $userprofile->firstname = $request->firstname;
                    $userprofile->lastname = $request->lastname;
                    $userprofile->nationality = $request->nationality;
                    $userprofile->date_of_birth = $request->date_of_birth;
                    $userprofile->date_of_birth = Carbon::parse($request->date_of_birth)->format('Y-m-d');
                    $userprofile->gender = $request->gender;

                    $selectedRoles = $request->roles;
                    $user->syncRoles($selectedRoles);
                    $userprofile->save();
                    return redirect()->route('admin.users.index')->with(['success' => 'User account updated','status' => 'success' ],200);
                    //return back()->with('success','Item created successfully!');
                }else{
                    return redirect()->back()->with(['warning' => 'Something went wrong, please try again later',' status' => 'warning' ],400);
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->back()->with(['error' => $ex->getMessage(), 'status' =>'error'], 500);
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
            try{
                $user = User::find($id);

                if($user->delete()){
                    return response()->json(['message' => 'recorded deleted','status' =>'success'],200);
                }else{
                    return response()->json(['message' => 'failed to delete record', 'status' => 'failed'],404);
                }

        }catch(Exception $ex){
            return response()->json(['message' => $ex->getMessage(), 'statusText' => 'error' ],500);

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function closeAccount($id){
        try{
            $user = User::find($id);
            $user->status = 3;

            if($user->save()){
                $userProfile = UserProfile::where('user_id',$user->id)->first();
                return response()->json(['message' => 'User Account Suspend','status' =>'success'],200);
            }else{
                return response()->json(['message' => 'failed to suspend user', 'status' => 'failed'],404);
            }

        }catch(Exception $ex){
            return response()->json(['message' => $ex->getMessage(), 'statusText' => 'error' ],500);

        }
    }

    public function blockUser($id){
        try{
            $user = User::find($id);
            $user->status = 3;

            if($user->save()){
                return response()->json(['message' => 'User Account Blocked','status' =>'success'],200);
            }else{
                return response()->json(['message' => 'failed to block user access', 'status' => 'failed'],404);
            }

        }catch(Exception $ex){
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error' ],500);

        }
    }

    public function verifyAccount(Request $request,$id){
        try{
            $status = 0;

            $user = User::find($id);
            $user->status = 0;
            $user->verified = 1;

            if($request->status == 'on'){
                //account is activate
                $status = 1;
            }else{
                $status = 0;
            }
            $user->status = $status;
            //return $user;

            if($user->save()){
                return redirect()->route('admin.users.index')->with(['success' => 'User account verified','status' => 'success' ],200);
            }else{
                return redirect()->back()->with(['message' => 'User account not Verified', 'status' => 'failed'],404);
            }

        }catch(Exception $ex){
            return redirect()->back()->with(['warning' => 'Something went wrong, please try again later',' status' => 'warning' ],400);

        }
    }

    public function suspendUser($id){
        try{
            $user = User::find($id);
            $user->status = 2;

            if($user->save()){
                return redirect()->route('admin.users.index')->with(['success' => 'User account suspended','status' => 'success' ],200);
            }else{
                return redirect()->back()->with(['message' => 'failed to suspend user account', 'status' => 'failed'],404);
            }

        }catch(Exception $ex){
            return redirect()->back()->with(['message' => $ex->getMessage(), 'status' => 'error' ],500);

        }
    }


    public function unsuspendUser($id){
        try{
            $user = User::find($id);
            $user->status = 0;

            if($user->save()){
                return redirect()->route('admin.users.index')->with(['success' => 'User account suspended','status' => 'success' ],200);
            }else{
                return redirect()->back()->with(['message' => 'failed to suspend user account', 'status' => 'failed'],404);
            }

        }catch(Exception $ex){
            return redirect()->back()->with(['message' => $ex->getMessage(), 'status' => 'error' ],500);

        }
    }
}
