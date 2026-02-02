<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreImage;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;
use Exception;
use Yajra\DataTables\Facades\DataTables;

class UploadsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('uploads.index');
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
            $data = Image::all();
            //return $data;
            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->diffForHumans();
                })
                ->editColumn('auth_by', function ($data) {
                    return $data->auth_by;
                    //return $data->user->profile->firstname .' '. $data->user->profile->lastname;
                })
                ->addColumn('actions', function ($data) {
                    $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                            <a class="dropdown-item" href="' . route('uploads.edit', $data->id) . '"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-url="' . route('uploads.delete', $data->id) . '"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';


                    return $actions;
                })
                ->rawColumns(['status', 'actions'])
                ->make(true);
        } catch (Exception $ex) {
            //throw $th;
        }
    }

    private $image;
    public function __construct(Image $image)
    {
        $this->image = $image;
    }

    public function getImages()
    {
        return view('images')->with('images', auth()->user()->images);
    }

    public function postUpload(StoreImage $request)
    {
        $path = Storage::disk('s3')->put('images/originals', $request->file);
        $request->merge([
            'path' => $path
        ]);


        $this->image->create($request->only('path', 'size'));
        return back()->with('success', 'Image Successfully Saved');
    }

    public function postUploadprofile(StoreImage $request)
    {
        $path = Storage::disk('s3')->put('images/profilepicture', $request->file);
        $request->merge([
            'path' => $path
        ]);


        $this->image->create($request->only('path', 'size'));
        return back()->with('success', 'Image Successfully Saved');
    }

    public function edit($id)
    {
        //
        try {

            $images = Image::findorFail($id);
            return view('uploads.edit', compact('images'));
        } catch (Exception $ex) {

            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    public function destroy($id)
    {
        //
        try {

            $images = Image::find($id);

            if ($images->delete()) {
                return response()->json(['message' => 'recorded deleted', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'], 404);
            }
        } catch (\Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'statusText' => 'error'], 500);
        }
    }
}
