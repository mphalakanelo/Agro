<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\EnquiryType;
use App\Models\Admin\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\UserProfile;
use Exception;
use Yajra\DataTables\Facades\DataTables;

class EnquiryTypeController extends Controller{

       public function index() {
            return view('admin.enquirytype.index');
        }

         /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(){
        try{
            return view('admin.enquirytype.create');

        }catch(Exception $ex){
            return redirect()->back();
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
            $enquirytype = EnquiryType::findorFail($id);
            return view('admin.enquirytype.edit', compact('enquirytype'));

        }catch(Exception $ex){
            return redirect()->back();
        }
    }

    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function dataTable(){
        try {
        $data = EnquiryType::all();
        return DataTables::of($data)
        ->editColumn('user_id', function($data){
            //return $data->user_id;
            //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
            if($data->user_id ==null){
                return 'Not assigned';
            }
            else{
                if(isset($data->user->profile)){
                    return $data->user->profile->firstname .' '. $data->user->profile->lastname;
                }
                else{
                    return 'User not available';
                }
            }
          })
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
        ->editColumn('name', function($data){
            return $data->name;
            //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
          })

          ->addColumn('actions',function($data) {
            $actions = '<div class="dropdown">
                    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <i class="dw dw-more"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                        <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                        <a class="dropdown-item" href="'.route('admin.enquirytype.edit',$data->id).'"><i class="dw dw-edit2"></i> Edit</a>
                        <a class="dropdown-item confirm-delete" data-url="'.route('admin.enquirytype.delete', $data->id).'"><i class="dw dw-delete-3"></i> Delete</a>
                    </div>
                </div>';


            return $actions;
        })
        ->rawColumns(['status','name','user_id','actions'])
        ->make(true);
    } catch (Exception $ex) {
        //throw $th;
        return response()->json(['message' => $ex->getMessage(), 'status' => 'error'],500);
    }
}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request){
        try {
            //return response()->json($request->all());
            //code...
            $validator = Validator($request->all(),
            [
                'name' => ['required', 'string', 'max:255','unique:categories'],
            ]);

            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
                //return response()->json(['message' => 'failed to validate', 'status' => 'failed'],404);
            }else{
                //if duplicate return error
                $duplicate = EnquiryType::where('name', $request->name)->first();
                if($duplicate){
                    return redirect()->back()->with('warning','duplicate name entry');
                    //return response()->json(['message' => 'duplicate name entry', 'status' => 'failed'],404);
                }else{
                    $status = 0;

                    $enquirytype = new EnquiryType();
                    $enquirytype->user_id = auth()->user()->id;  // for now will be changed to auth()->user->id;
                    $enquirytype->name = strtolower($request->name);
                    if($request->status == 'on'){
                        $status = 1;
                    }else{
                        $status = 0;
                    }
                    $enquirytype->status = $status;

                    if($enquirytype->save()){
                        return redirect()->route('admin.enquirytype.index')->with('success','Enquiry Type created successfully.');
                        //return response()->json(['message' => 'category created successfully.','status' =>'success'],200);
                    }else{
                        return redirect()->route('admin.enquirytype.index')->with('warning','something went wrong, please try again.');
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
                $enquirytype =  EnquiryType::findorFail($id);
                $enquirytype->user_id = auth()->user()->id;
                $enquirytype->name = strtolower($request->name);

                if($request->status == 'on'){
                    $status = 1;
                }else{
                    $status = 0;
                }

                $enquirytype->status = $status;
                if($enquirytype->save()){
                    return redirect()->route('admin.enquirytype.index')->with('success','Enquiry Type updated successfully.');
                }else{
                    return redirect()->route('admin.enquirytype.index')->with('warning','something went wrong, please try again.');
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
            $enquirytype = EnquiryType::find($id);

            if($enquirytype->delete()){
                return response()->json(['message' => 'recorded deleted','status' =>'success'],200);
            }else{
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'],404);
            }

       }catch(\Exception $ex){
        return response()->json(['message' => $ex->getMessage(), 'statusText' => 'error' ],500);
       }
    }
}







