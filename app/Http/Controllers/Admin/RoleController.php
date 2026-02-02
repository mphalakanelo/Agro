<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Exception;

class RoleController extends Controller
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
        return view('admin.roles.index');
    }

      /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function dataTable(){
        try {
            //code...
            $data = Role::with(['permissions'])->get();

            return DataTables::of($data)
                ->editColumn('created_at',function($data) {
                    return $data->created_at->diffForHumans();
                })
                ->addColumn('actions',function($data) {
                    $actions = '<div class="dropdown">
                                    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                                        <i class="dw dw-more"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                        <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                                        <a class="dropdown-item" href="'.route('admin.role.edit',$data->id).'"><i class="dw dw-edit2"></i> Edit</a>
                                        <a class="dropdown-item confirm-delete" data-url="'.route('admin.role.delete', $data->id).'"><i class="dw dw-delete-3"></i> Delete</a>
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
        return view('admin.roles.create');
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
            $validate = Validator::make($request->all(), [
                'name' => ['required', 'string','unique:roles', 'max:255'],
            ]);
            if($validate->fails()){
                return redirect()->back()->withErrors($validate)->withInput();
            }else{
                $duplicate = Role::where('name', $request->name)->first();
                if($duplicate){
                    return redirect()->back()->with('warning','Role duplicate name entry');
                }else{
                    $role = new Role();
                    $role->name = strtolower($request->name);
                    if($role->save()){
                        return redirect()->route('admin.role.index')->with('success','Role created successfully.');
                    }else{
                        return redirect()->route('admin.role.index')->with('warning','something went wrong, please try again.');
                    }

                }

            }
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->route('admin.role.index')->with('error',$ex->getMessage());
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
        try{
            $role = Role::find($id);
            return view('admin.roles.edit', compact('role'));

        }catch(Exception $ex){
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
        try {
            //code...
            $validate = Validator::make($request->all(), [
                'name' => ['required', 'string','unique:roles', 'max:255'],
            ]);
            if($validate->fails()){
                return redirect()->back()->withErrors($validate)->withInput();
            }else{
                $duplicate = Role::where('name', $request->name)->first();
                if($duplicate){
                    return redirect()->back()->with('warning','Role duplicate name entry');
                }else{
                    $role =  Role::find($id);
                    $role->name = strtolower($request->name);
                    if($role->save()){
                        return redirect()->route('admin.role.index')->with('success','Role updated successfully.');
                    }else{
                        return redirect()->route('admin.role.index')->with('warning','something went wrong, please try again.');
                    }

                }

            }
        } catch (\Exception $ex) {
            //throw $th;
            return redirect()->route('admin.role.index')->with('error',$ex->getMessage());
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
            //find all users and permissions with this role id
            $role =  Role::with(['users','permissions'])->find($id);

                $users = $role->users;
                $permissions = $role->permissions;

                if($users != null){
                    foreach ($users as $key => $user) {
                        $user->removeRole($role->id);
                    }
                }

                if($permissions != null){
                    foreach($permissions as $permission){
                        $role->revokePermissionTo($permission->name);
                    }

                }

                if($role->delete()){
                    return response()->json(['message' => 'recorded deleted','status' =>'success'],200);
                }else{
                    return response()->json(['message' => 'failed to delete record', 'status' => 'failed'],404);
                }
        } catch (\Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error' ],500);

        }
    }
}
