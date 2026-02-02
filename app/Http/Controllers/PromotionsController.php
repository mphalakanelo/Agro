<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreImage;
use App\Services\ImageService;
use App\Models\Image;
//use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Business;
use App\Models\Promotions;
use App\Models\PromotionsImages;
use Yajra\DataTables\Facades\DataTables;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Storage;


use function Symfony\Component\VarDumper\Dumper\esc;


class PromotionsController extends Controller
{
    public function index()
    {

        return view('promotions.index');
    }

    public function dataTable()
    {
        try {

            //code...
            // $data = Promotions::all();
            $data = Promotions::with(['business'])->get();

            // $data = Promotions::with(['business'])->get();

            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->diffForHumans();
                })
                //->editColumn('business_id', function($data){
                //  return $data->business_id;
                //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
                //})
                ->editColumn('validity', function ($data) {
                    return $data->validity;
                    //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
                })

                ->editColumn('image', function ($data) {
                    if (is_string($data->image)) {
                        # code...
                        return '<span class="badge badge-info">image available</span>';
                    } else {
                        # code...
                        return '<span class="badge badge-dark">no image</span>';
                    }
                })
                ->editColumn('user_id', function ($data) {
                    // return $data->user_id;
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
                            <a class="dropdown-item" href="' . route('promotions.edit', $data->id) . '"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="' . route('promotions.delete', $data->id) . '"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';

                    return $actions;
                })
                ->rawColumns(['name', 'image', 'user_id', 'actions'])
                ->make(true);
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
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
        try {
            //$promotionExists = Promotions::where('uuid',$id)->first();

            $file =  $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $name = $request->business_id;
            $fileName = time() . $name . '.' . $extension;
            $s3FilePath = 'business/promotions/';
            $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName);

            $promptions = new Promotions();
            $promptions->user_id = auth()->user()->id;
            $promptions->business_id = $request->business_id;
            $promptions->image = $s3FilePath . $fileName;
            $promptions->validity = $request->validity;

<<<<<<< HEAD
            if($promptions->save()){
                return response()->json(['message' => 'Promotion added.','status' =>'success'],200);
            }else{
                return response()->json(['message' => 'Something went wrong please try again later.', 'status' => 'failed'],404);
=======
            if ($promptions->save()) {
                return response()->json(['message' => 'Promotion added.', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'Something went wrong please try again later.', 'status' => 'failed'], 404);
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
            }
        } catch (Exception $ex) {
            return response()->json(['statusText' => 'error', 'message' => $ex->getMessage()], 500);
        }
    }

    public function create()
    {
        try {
            $business = Business::all();
            return view('promotions.deal', compact('business'));
        } catch (Exception $ex) {
            return redirect()->back()->with('warning', $ex->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $promotions = Promotions::findorFail($id);
            return view('promotions.edit', compact('promotions'));
        } catch (Exception $ex) {
            return redirect()->back();
        }
    }


    public function update(Request $request, $id)
    {
        try {
            //code...
            $validator = Validator(
                $request->all(),
                [
                    'businessname' => ['required', 'string', 'max:255'],
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                $promptions =  Promotions::findorFail($id);
                $promptions->user_id = auth()->user()->id;
                $promptions->businessname = strtolower($request->businessname);


                if ($promptions->save()) {
                    return redirect()->route('promotions.index')->with('success', 'Promotion updated successfully.');
                } else {
                    return redirect()->route('promotions.index')->with('warning', 'something went wrong, please try again.');
                }
            }
        } catch (Exception $ex) {

            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $promption = Promotions::with(['promotionsImage'])->find($id);

            if (is_string($promption->image)) {
                $deleteImageInS3 = ImageService::removeFileFromCloudStorage($promption->image);
            }

            if ($promption->delete()) {
                return response()->json(['message' => 'recorded deleted', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }
}
