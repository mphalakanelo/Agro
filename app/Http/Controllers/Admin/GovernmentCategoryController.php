<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\GovernmentCategory;
use Illuminate\Support\Facades\Validator;
use Exception;
use Yajra\DataTables\Facades\DataTables;



class GovernmentCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:list-categories|create-category|edit-category|delete-category']);
    }

     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.governmentcategory.index');
    }

    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function dataTable(){
        try {

            //code...
            $data = GovernmentCategory::all();

            return DataTables::of($data)
            ->editColumn('created_at',function($data) {
                return $data->created_at->diffForHumans();
            })

            ->editColumn('user_id', function($data){
                // return $data->user_id;
                 if($data->user_id ==null){

                     return 'not assigned';

                 }
                 else{
                     if(isset($data->user->profile)){

                         return $data->user->profile->firstname .' '. $data->user->profile->lastname;

                     }
                     else{
                         return 'user not available';
                     }


                 }
               })

              ->addColumn('actions',function($data) {
                $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="'.route('admin.governmentcategory.edit',$data->id).'"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="'.route('admin.governmentcategory.delete', $data->id).'"><i class="dw dw-delete-3"></i> Delete</a>

                        </div>
                    </div>';


                return $actions;
            })
            ->rawColumns(['user_id','actions'])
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
    public function create(){
        try{
            return view('admin.governmentcategory.create');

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
        try {
            //return response()->json($request->all());
            //code...
            $validator = Validator($request->all(),
            [
                'name' => ['required', 'string', 'max:255','unique:government_category'],
            ]);

            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
                //return response()->json(['message' => 'failed to validate', 'status' => 'failed'],404);
            }else{
                //if duplicate return error
                $duplicate = GovernmentCategory::where('name', $request->name)->first();
                if($duplicate){
                    return redirect()->back()->with('warning','duplicate name entry');
                    //return response()->json(['message' => 'duplicate name entry', 'status' => 'failed'],404);
                }else{
                   // $status = 0;

                    $governmentcategory = new GovernmentCategory();
                    $governmentcategory->user_id = auth()->user()->id;  // for now will be changed to auth()->user->id;
                    $governmentcategory->name = strtolower($request->name);
                  /*  if($request->status == 'on'){
                        $status = 1;
                    }else{
                        $status = 0;
                    }
                    $governmentcategory->status = $status;*/

                    if($governmentcategory->save()){
                        return redirect()->route('admin.governmentcategory.index')->with('success','category created successfully.');
                        //return response()->json(['message' => 'category created successfully.','status' =>'success'],200);
                    }else{
                        return redirect()->route('admin.governmentcategory.index')->with('warning','something went wrong, please try again.');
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
            $governmentcategory = GovernmentCategory::findorFail($id);
            return view('admin.governmentcategory.edit', compact('governmentcategory'));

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
              //  $status = 0;
                $governmentcategory =  GovernmentCategory::findorFail($id);
                $governmentcategory->user_id = auth()->user()->id;
                $governmentcategory->name = strtolower($request->name);

              /*  if($request->status == 'on'){
                    $status = 1;
                }else{
                    $status = 0;
                }

                $governmentcategory->status = $status;*/
                if($governmentcategory->save()){
                    return redirect()->route('admin.governmentcategory.index')->with('success','category updated successfully.');
                }else{
                    return redirect()->route('admin.governmentcategory.index')->with('warning','something went wrong, please try again.');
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
            $governmentcategory = GovernmentCategory::find($id);

            if($governmentcategory->delete()){
                return response()->json(['message' => 'recorded deleted','status' =>'success'],200);
            }else{
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'],404);
            }

       }catch(Exception $ex){
        return response()->json(['message' => $ex->getMessage(), 'status' => 'error' ],500);

       }
    }


}
