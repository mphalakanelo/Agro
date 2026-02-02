<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin\SubCategory;
use App\Models\Admin\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use Yajra\DataTables\Facades\DataTables;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.subcategory.index');
    }

   /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function dataTable(){
        try {

            //code...
            //$data = Category::with(['subCategory'])->get();
            $data = SubCategory::all();
            return DataTables::of($data)
            ->editColumn('category_id', function($data){
                return $data->category_id;
                //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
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
            ->editColumn('user_id', function($data){
                return $data->user_id;
                //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
              })

              ->addColumn('actions',function($data) {
                $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href="'.route('admin.subcategory.edit',$data->id).'"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="'.route('admin.subcategory.delete', $data->id).'"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';


                return $actions;
            })
            ->rawColumns(['status','category_id','user_id','actions'])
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
       return redirect()->back();

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createnewsubcategory()
    {
        //
       //return redirect()->back();
       try{
        $categories =  Category::all();
        return view('admin.subcategory.create', compact('categories'));

        }catch(Exception $ex){
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    public function createsubcategory($id)
    {
        //
        try{
            $category =  Category::findOrFail($id);
            return view('admin.subcategory.createsubcategory', compact('category'));

        }catch(Exception $ex){
            return redirect()->back()->with('error', $ex->getMessage(''));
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
        //return redirect()->back();
        try {
            //return response()->json($request->all());
            //code...
            $validator = Validator($request->all(),
            [
                'name' => ['required', 'string', 'max:255','unique:sub_categories'],
            ]);

            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }else{

                $duplicate = SubCategory::where('name', $request->name)->first();
                if($duplicate){
                    return redirect()->back()->with('warning','duplicate name entry');
                }else{
                    $status = 0;


                    $subcategory = new SubCategory();
                    $subcategory->user_id = auth()->user()->id;
                    $subcategory->category_id = $request->category;
                    $subcategory->name = $request->name;

                    if($request->status == 'on'){
                        $status = 1;
                    }else{
                        $status = 0;
                    }
                    $subcategory->status = $status;

                    if($subcategory->save()){
                        return redirect()->route('admin.subcategory.index')->with('success','category created successfully.');
                    }else{
                        return redirect()->route('admin.subcategory.index')->with('warning','something went wrong, please try again.');
                    }
                }



            }
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }


    public function storesubcategory(Request $request,$id)
    {
        //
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

                $subcategory = new SubCategory();
                $subcategory->user_id = auth()->user()->id;
                $subcategory->category_id = $id;
                $subcategory->name = $request->name;

                if($request->status == 'on'){
                    $status = 1;
                }else{
                    $status = 0;
                }

                $subcategory->status = $status;
                if($subcategory->save()){
                    return redirect()->route('admin.subcategory.index')->with('success','category updated successfully.');
                }else{
                    return redirect()->route('admin.subcategory.index')->with('warning','something went wrong, please try again.');
                }


            }
        } catch (Exception $ex) {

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
            $subcategory =  Subcategory::find($id);
            $categories =  Category::all();
            return view('admin.subcategory.edit', compact('subcategory','categories'));

        }catch(Exception $ex){
            return redirect()->back()->with('error', $ex->getMessage(""));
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
        //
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
                $subcategory =  SubCategory::findorFail($id);
                $subcategory->user_id = auth()->user()->id;
                $subcategory->category_id = $request->category;
                $subcategory->name = $request->name;

                if($request->status == 'on'){
                    $status = 1;
                }else{
                    $status = 0;
                }

                $subcategory->status = $status;
                if($subcategory->save()){
                    return redirect()->route('admin.subcategory.index')->with('success','category updated successfully.');
                }else{
                    return redirect()->route('admin.subcategory.index')->with('warning','something went wrong, please try again.');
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
        try{
            $subcategory = Subcategory::find($id);

            if($subcategory->delete()){
                return response()->json(['message' => 'recorded deleted','status' =>'success'],200);
            }else{
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'],404);
            }

       }catch(\Exception $ex){
        return response()->json(['message' => $ex->getMessage(), 'statusText' => 'error' ],500);

       }
    }
}
