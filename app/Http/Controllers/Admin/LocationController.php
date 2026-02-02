<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use Yajra\DataTables\Facades\DataTables;

//use phpDocumentor\Reflection\Location as ReflectionLocation;

class LocationController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:list-locations|create-location|edit-location|delete-location']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.location.index');
    }

    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function dataTable(){
        try {
            //code...
            $data = Location::all();
            //return $data;
            return DataTables::of($data)
            ->editColumn('created_at',function($data) {
                return $data->created_at->diffForHumans();
            })
            ->editColumn('status', function($data){
                if ($data->status == 1) {
                    # code...
                    return '<span class="badge badge-success">Active</span>';
                } else {
                    # code...
                    return '<span class="badge badge-secondary">Disabled</span>';
                }
            })
            ->editColumn('user_id', function($data){
                //return $data->user_id;
                if($data->user != null){
                    if(isset($data->user->profile)){
                        return $data->user->profile->firstname .' '. $data->user->profile->lastname;
                    }else{
                        return  '<span class="badge badge-dark">Owner not found</span>';
                    }
                }else{
                    return '<span class="badge badge-dark">Owner not found</span>';
                }
              })
              ->addColumn('actions',function($data) {
                $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href="'.route('admin.location.edit',$data->id).'"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="'.route('admin.location.delete', $data->id).'"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';


                return $actions;
            })
            ->rawColumns(['status','user_id','actions'])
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
            return view('admin.location.create');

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
    public function store(Request $request){
        //
        try {

            $validator = Validator($request->all(),
            [
                'name' => ['required', 'string', 'max:255','unique:locations'],
            ]);


            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }else{
                $duplicate = Location::where('name', $request->name)->first();
                if($duplicate){
                    return redirect()->back()->with('warning','duplicate name entry');
                }else{
                    $status = 0;
                    $location = new Location();
                    $location->user_id = auth()->user()->id;
                    $location->name = strtolower($request->name);

                    if($request->status == 'on'){
                        $status = 1;
                    }else{
                        $status = 0;
                    }
                    $location->status = $status;

                    if($location->save()){
                        return redirect()->route('admin.location.index')->with('success','location created successfully.');
                        //return back()->with('success','Item created successfully!');
                    }else{
                        return redirect()->route('admin.location.index')->with('warning','something went wrong, please try again.');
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
        //
        try{
            $location = Location::findorFail($id);
            return view('admin.location.edit', compact('location'));

        }catch(Exception $ex){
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
            $validator = Validator($request->all(),
            [
                'name' => ['required', 'string', 'max:255'],
            ]);

            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }else{
                $status = 0;
                $location =  Location::findorFail($id);
                $location->user_id = auth()->user()->id;
                $location->name = strtolower($request->name);

                if($request->status == 'on'){
                    $status = 1;
                }else{
                    $status = 0;
                }

                $location->status = $status;
                if($location->save()){
                    return redirect()->route('admin.location.index')->with('success','location updated successfully.');
                }else{
                    return redirect()->route('admin.location.index')->with('warning','something went wrong, please try again.');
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
        try{
            $location = Location::find($id);

            if($location->delete()){
                return response()->json(['message' => 'recorded deleted','status' =>'success'],200);
            }else{
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'],404);
            }

       }catch(\Exception $ex){
        return response()->json(['message' => $ex->getMessage(), 'statusText' => 'error' ],500);
       }
    }
}
