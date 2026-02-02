<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Exception;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:super-admin']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.permissions.index');
    }

      /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function dataTable(){
        try {
            //code...
            $data = Permission::with('roles')->get();
            return DataTables::of($data)
                ->editColumn('created_at',function($data) {
                    if($data->created_at == null){
                        return '';
                    }
                    else{
                    return $data->created_at->diffForHumans();
                    }
                })
                ->addColumn('actions',function($data) {
                    $actions = '<div class="dropdown">
                                    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                                        <i class="dw dw-more"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                        <a class="dropdown-item" href="'.route('admin.permission.assignPermissionToRole',$data->id).'"><i class="dw dw-lock"></i> Assign To Role</a>
                                        <a class="dropdown-item" href="'.route('admin.permission.edit',$data->id).'"><i class="dw dw-edit2"></i> Edit</a>
                                        <a class="dropdown-item confirm-delete" data-url="'.route('admin.permission.delete', $data->id).'"><i class="dw dw-delete-3"></i> Delete</a>
                                    </div>
                                </div>';

                    return $actions;
                })
                ->rawColumns(['actions'])
                ->make(true);
        } catch (\Exception $ex) {
            //throw $th;
            return response()->json($ex->getMessage());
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
        $roles = Role::get();
        return view('admin.permissions.create',compact('roles'));
    }

    public function assignPermissionToRole($id)
    {
        //
        $permission = Permission::with('roles')->find($id);
        $roles = Role::get();
        $assignedRoles = [];
        $seletedRolesObjects = $permission->roles->toArray();

        foreach($seletedRolesObjects as $value){
            array_push($assignedRoles,$value["id"]);
        }
        return view('admin.permissions.assign-to-role',compact('permission', 'roles','assignedRoles'));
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
            //code...
            //code...
           // return response()->json($request->all());
            $validate = Validator::make($request->all(), [
                'name' => ['required', 'string','unique:permissions', 'max:255'],
            ]);
            if($validate->fails()){
                return redirect()->back()->withErrors($validate)->withInput();
            }else{
                //if duplicate return error
                $duplicate = Permission::where('name', $request->name)->first();
                if($duplicate){
                    return redirect()->back()->with('warning','duplicate name entry');
                }else{
                    //create the permission
                    $permission = new Permission();
                    $permission->name = strtolower($request->name);

                    if($permission->save()){ //save the role to the db
                        $assigntoroles = $request->roles;// array of roles
                        if(!empty($assigntoroles)){
                            foreach ($assigntoroles as $roleId) {
                                # code...

                                $permission->assignRole($roleId); //
                            }
                            return redirect()->route('admin.permission.index')->with('success','Permission created successfully.');

                        }else{
                            return redirect()->route('admin.permission.index')->with('success','Permission updated successfully.');
                        }

                    }else{
                        return redirect()->route('admin.permission.index')->with('warning','something went wrong, please try again.');
                    }

                }

            }
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->route('admin.permission.index')->with('error',$ex->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     * Update the roles for this permissions
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function permissionAssignedToRole(Request $request,$id)
    {
        try {

            $permission = Permission::findById($id);

            $assigntoroles = $request->roles;
            if(!empty($assigntoroles)){
                $permission->syncRoles($assigntoroles);

                return redirect()->route('admin.permission.index')->with('success','Permission assigned to roles successfully.');

            }else{
                return redirect()->route('admin.permission.index')->with('warning','No roles selected.');
            }
        }catch (Exception $ex) {
            //throw $th;
            return redirect()->route('admin.permission.index')->with('error',$ex->getMessage());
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
        $permission = Permission::with('roles')->find($id);
        $roles = Role::get();
        $assignedRoles = [];
        $seletedRolesObjects = $permission->roles->toArray();
        foreach($seletedRolesObjects as $value){
            array_push($assignedRoles,$value["id"]);
        }

        //return $assignedRoles;

        return view('admin.permissions.edit',compact('roles','permission','assignedRoles'));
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
            //code...
            //return response()->json($request->all());
            $validate = Validator::make($request->all(), [
                'name' => ['required', 'string','unique:permissions', 'max:255'],
            ]);
            if($validate->fails()){
                return redirect()->back()->withErrors($validate)->withInput();
            }else{
                $duplicate = Permission::where('name', $request->name)->first();
                if($duplicate){
                    return redirect()->back()->with('warning','duplicate name entry');
                }else{
                    $permission = Permission::find($id);
                    $permission->name = strtolower($request->name);

                    if($permission->save()){
                        $assigntoroles = $request->roles;
                        if(!empty($assigntoroles)){
                            $permission->syncRoles($assigntoroles);
                            return redirect()->route('admin.permission.index')->with('success','Permission updated successfully.');
                        }else{
                            return redirect()->route('admin.permission.index')->with('success','Permission updated successfully.');
                        }

                    }else{
                        return redirect()->route('admin.permission.index')->with('warning','something went wrong, please try again.');
                    }

                }

            }
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->route('admin.permission.index')->with('error',$ex->getMessage());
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
            //code...

            $permission = Permission::with('roles')->find($id);

            $roles = $permission->roles;

            foreach ($roles as $key => $role) {
                $permission->removeRole($role->id);
            }
            if($permission->delete()){
                return response()->json(['message' => 'recorded deleted','status' =>'success'],200);
            }else{
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'],404);
            }

        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error' ],500);

        }
    }
}
