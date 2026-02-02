<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\BusinessComplianceDocument;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use App\Models\UserProfile;
use App\Services\ImageService;
use Storage;

use function Symfony\Component\VarDumper\Dumper\esc;

class BusinessComplianceController extends Controller
{
    //

    public function index()
    {

        return view('admin.business_compliance.index');
    }

    public function view($id)
    {
        $business = Business::with(['businessComplianceDocument'])->find($id);
        return view('admin.business_compliance.view', compact('business'));
    }

    public function dataTable()
    {
        try {
            //code...

            $data = Business::with(['businessComplianceDocument'])->get();

            return DataTables::of($data)
                ->editColumn('uploaded_at', function ($data) {
                    if ($data->businessComplianceDocument != null) {
                        return $data->businessComplianceDocument->created_at->diffForHumans();
                    } else {
                        return 'N/A';
                    }
                })

                ->editColumn('cipa_doc', function ($data) {
                    //return $data->agent->profile->firstname .' '. $data->agent->profile->lastname;\
                    if ($data->businessComplianceDocument != null) {
                        if ($data->businessComplianceDocument->cipa_doc != null) {
                            return '<span class="badge badge-success">uploaded</span>';
                        } else {
                            return '<span class="badge badge-dark">not available</span>';
                        }
                    } else {
                        return '<span class="badge badge-dark">not available</span>';
                    }
                })
                ->editColumn('affidavit', function ($data) {
                    //return $data->agent->profile->firstname .' '. $data->agent->profile->lastname;
                    if ($data->businessComplianceDocument != null) {
                        if ($data->businessComplianceDocument->affidavit != null) {
                            return '<span class="badge badge-success">uploaded</span>';
                        } else {
                            return '<span class="badge badge-dark">not available</span>';
                        }
                    } else {
                        return '<span class="badge badge-dark">not available</span>';
                    }
                })
                ->editColumn('verification_status', function ($data) {
                    //return $data->agent->profile->firstname .' '. $data->agent->profile->lastname;
                    if ($data->businessComplianceDocument != null) {
                        if ($data->businessComplianceDocument->verification_status == 1) {

                            return '<span class="badge badge-success">verified</span>';
                        } else {
                            return '<span class="badge badge-dark">not verified</span>';
                        }
                    } else {
                        return '<span class="badge badge-dark">not verified</span>';
                    }
                })

                ->addColumn('actions', function ($data) {

                    $actionsWithDropDown = '<div class="dropdown">
                                            <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                                                <i class="dw dw-more"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                                <a class="dropdown-item" href="' . route('business_compliance.view', $data->id) . '"><i class="dw dw-eye"></i> View</a>
                                            </div>
                                        </div>';

                    $actions = '<div class="dropdown">
                                <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                                    <i class="dw dw-more"></i>
                                </a>
                            </div>';
                    if ($data->businessComplianceDocument != null) {
                        return $actionsWithDropDown;
                    } else {
                        return $actions;
                    }
                })
                ->rawColumns(['name', 'cipa_doc', 'affidavit', 'verification_status', 'actions'])
                ->make(true);
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }
    public function uploadAffidavit(Request $request, $id)
    {
        try {

            $businessExists = Business::where('uuid', $id)->first();
            $business = Business::find($businessExists->id);

            if ($business->complianceExists()) {

                if ($request->hasFile('affidavit')) {
                    $file =  $request->file('affidavit');
                    $extension = $file->getClientOriginalExtension();
                    $deleteCurrentFile = $this->clearAffidavit($id);
                    $s3FilePath = 'business/business-compliances/business-' . $id;
                    $fileName = base64_encode($business->id) . '-' . time() . '.' . $extension;
                    $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName, 'public');
                }

                $complianceDoc = $business->businessComplianceDocument->update(
                    ['affidavit' => $uploadResult]
                );
                return response()->json(['message' => 'Sucessfully uploaded affidavit', 'data' => $complianceDoc, 'statusText' => 'success'], 200);
            } else {

                //create new BusinessComplianceDocument

                if ($request->hasFile('affidavit')) {
                    $file =  $request->file('affidavit');
                    $extension = $file->getClientOriginalExtension();
                    $deleteCurrentFile = $this->clearAffidavit($id);
                    $s3FilePath = 'business/business-compliances/business-' . $id;
                    $fileName = base64_encode($business->id) . '-' . time() . '.' . $extension;
                    $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName, 'public');
                }

                $document = BusinessComplianceDocument::create([
                    'user_id' => auth()->user()->id,
                    'business_id' => $business->id,
                    'affidavit' => $uploadResult,
                ]);

                $document->save();

                return response()->json(['message' => 'Sucessfully uploaded affidavit', 'data' => $document, 'statusText' => 'success'], 200);
            }
        } catch (Exception $ex) {
            //throw exception
            return response()->json(['statusText' => 'error', 'message' => $ex->getMessage()], 500);
        }
    }

    public function uploadCipaDocument(Request $request, $id)
    {
        //
        try {

            $businessExists = Business::where('uuid', $id)->first();
            $business = Business::find($businessExists->id);

            if ($business->complianceExists()) {

                /* return response()->json(['message' => $business,'statusText' =>'success'],200);
                */
                if ($request->hasFile('cipa')) {
                    $file =  $request->file('cipa');
                    $extension = $file->getClientOriginalExtension();
                    $deleteCurrentFile = $this->clearCipa($id);
                    $s3FilePath = 'business/business-compliances/business-' . $id;
                    $fileName = base64_encode($business->name) . '-' . time() . '.' . $extension;
                    $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName, 'public');

                    $complianceDoc = $business->businessComplianceDocument->update(
                        ['cipa_doc' => $uploadResult]
                    );

                    return response()->json(['message' => 'Successfully uploaded CIPA Document', 'statusText' => 'success'], 200);
                }
            } else {

                //create new BusinessComplianceDocument

                if ($request->hasFile('cipa')) {
                    $file =  $request->file('cipa');
                    $extension = $file->getClientOriginalExtension();
                    $deleteCurrentFile = $this->clearCipa($id);
                    $s3FilePath = 'business/business-compliances/business-' . $id;
                    $fileName = base64_encode($business->name) . '-' . time() . '.' . $extension;
                    $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName, 'public');
                }

                $complianceDoc = BusinessComplianceDocument::create([
                    'user_id' => auth()->user()->id,
                    'business_id' => $business->id,
                    'cipa_doc' => $uploadResult,
                ]);

                $complianceDoc->save();

                return response()->json(['message' => 'Successfully uploaded CIPA Document', 'data' => $complianceDoc, 'statusText' => 'success'], 200);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error']);
        }
    }

    public function clearAffidavit($id)
    {

        $businessExists = Business::where('uuid', $id)->first();
        $business = Business::find($businessExists->id);

        if (is_string($business->businessComplianceDocument->affidavit)) {
            $deleteFromCloudStorage =  ImageService::removeFileFromCloudStorage($business->businessComplianceDocument->affidavit);
            if ($deleteFromCloudStorage) {
                $result = $business->businessComplianceDocument()->update([
                    'affidavit' => null
                ]);
                return ['status' => 'success', 'data' => $result, 'message' => 'File deleted on Storage'];
            } else {
                $result =  $business->businessComplianceDocument()->update([
                    'affidavit' => null
                ]);
                return ['status' => 'success', 'data' => $result, 'message' => 'No file to delete on Storage'];
            }
        } else {
            $result = $business->businessComplianceDocument()->update([
                'affidavit' => null
            ]);
            return ['status' => 'success', 'data' => $result, 'message' => 'File Path is null,nothing to remove'];
        }
    }

    public function clearCipa($id)
    {

        $businessExists = Business::where('uuid', $id)->first();
        $business = Business::find($businessExists->id);

        if (is_string($business->businessComplianceDocument->cipa_doc)) {
            $deleteFromCloudStorage =  ImageService::removeFileFromCloudStorage($business->businessComplianceDocument->cipa_doc);
            if ($deleteFromCloudStorage) {
                $result = $business->businessComplianceDocument()->update([
                    'cipa_doc' => null
                ]);
                return ['status' => 'success', 'data' => $result, 'message' => 'File deleted on Storage'];
            } else {
                $result = $business->businessComplianceDocument()->update([
                    'cipa_doc' => null
                ]);
                return ['status' => 'success', 'data' => $result, 'message' => 'No file to delete on Storage'];
            }
        } else {
            $result = $business->businessComplianceDocument()->update([
                'cipa_doc' => null
            ]);
            return ['status' => 'success', 'data' => $result, 'message' => 'File Path is null,nothing to remove'];
        }
    }

    public function verifyComplianceDocument($id)
    {
        try {
            $business = BusinessComplianceDocument::find($id);

            $verification_status = 1;
            if ($business) {
                $data = ['verification_status' => $verification_status];

                if ($business->update($data)) {
                    return response()->json(['message' => 'Business compliance document verified', 'data' => $data, 'statusText' => 'success'], 200);
                } else {
                    return response()->json(['message' => 'Business compliance document not verified', 'data' => $data, 'statusText' => 'warning'], 404);
                }
            } else {
                return response()->json(['message' => 'Business compliance document not found', 'statusText' => 'warning'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error']);
        }
    }
}
