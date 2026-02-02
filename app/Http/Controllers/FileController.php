<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\KycDocuments;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\UserProfile;
use App\Services\ImageService;
use Exception;
use Storage;
use Illuminate\Support\Facades\Validator;

class FileController extends Controller
{

    //
    //TODO A function to tet the upload functionality
    public function testUploadFunctionality()
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     *
     * @return \Illuminate\Http\Response
     */
    public function updateProfilePicture(Request $request)
    {
        try {
            $messages = [
                'avatar.required' => 'please select an image.',
                'avatar.mimes' => 'your image type should be [jpeg,png,jpg,gif,svg,ico].',
                'avatar.max' => 'maximum file size is 2mb :)',
                'avatar.dimensions' => 'image should be at least be 600*600',
            ];

            //code...\
            $validator = Validator::make($request->all(), [
                'avatar' => ['required', 'mimes:jpeg,png,jpg,gif,svg,ico', 'max:2048', 'dimensions:max_width=600,max_height=600'],

            ], $messages);

            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Error', 'errorBag' => $validator->getMessageBag()->toArray(), 'statusText' => 'warning'], 202);
            } else {

                if ($request->hasFile('avatar')) {
                    $file =  $request->file('avatar');
                    $extension = $file->getClientOriginalExtension();
                    $deleteCurrentFile = $this->clearProfilePicture();
                    $fileName = strtolower(auth()->user()->profile->firstname) . '-' . strtolower(auth()->user()->profile->lastname) . '-' . 'avatar' . '-' . time() . '.' . $extension;
                    $s3FilePath = 'users/files/user-' . base64_encode(auth()->user()->id);
                    $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName, 'public');

                    if ($uploadResult) {
                        $result = auth()->user()->profile->update([
                            'profile_picture' => $uploadResult
                        ]);
                        return response()->json(['statusText' => 'success', 'message' => 'Profile Picture uploaded', 'data' => $result], 200);
                    } else {
                        return response()->json(['statusText' => 'failed', 'message' => 'Failed to upload Profile Picture', 'data' => null, 404]);
                    }
                } else {
                    return response()->json(['message' => 'Failed to upload profile picture', 'statusText' => 'failed'], 404);
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['statusText' => 'error', 'message' => $ex->getMessage()], 500);
        }
    }


    //TODO business logo upload
    public function uploadLogo(Request $request, $uuid)
    {
        try {

            $messages = [
                'logo.required' => 'Please attach an image.',
                'logo.mimes' => 'We only support jpeg,jpg,gif,svg,ico file types.',
                'logo.dimensions' => 'image should be at least be 600*600',
            ];
            //code...\
            $validator = Validator::make($request->all(), [
                'logo' => ['required', 'mimes:jpeg,png,jpg,gif,svg,ico', 'max:2048', 'dimensions:max_width=600,max_height=600'],

            ], $messages);

            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Error', 'errorBag' => $validator->getMessageBag()->toArray(), 'statusText' => 'warning'], 202);
            } else {

                if ($request->hasFile('logo')) {
                    $file =  $request->file('logo');

                    $extension = $file->getClientOriginalExtension();
                    $business = Business::where('uuid', $uuid)->first();
                    $deleteCurrentFile = $this->clearLogo($business->uuid);
                    $fileName = strtolower($business->name) . '-' . 'logo' . '-' . time() . '.' . $extension;
                    $s3FilePath = 'business/files/uuid-' . $business->uuid;
                    $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName, 'public');
                    //return response()->json(['data' => $uploadResult],200);

                    if ($uploadResult) {
                        $business->logo_url = $uploadResult;
                        $business->save();
                        return response()->json(['statusText' => 'success', 'message' => 'Business logo updated', 'data' => $business], 200);
                    } else {
                        return response()->json(['statusText' => 'failed', 'message' => 'Failed to upload Business logo', 'data' => null, 404]);
                    }
                } else {
                    return response()->json(['message' => 'Failed to logo', 'statusText' => 'failed'], 404);
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['statusText' => 'error', 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }


    public function clearProfilePicture()
    {

        if (is_string(auth()->user()->profile->profile_picture)) {
            $deleteFromCloudStorage =  ImageService::removeFileFromCloudStorage(auth()->user()->profile->profile_picture);
            if ($deleteFromCloudStorage) {
                $result = auth()->user()->profile->update([
                    'profile_picture' => null
                ]);
                return ['status' => 'success', 'data' => $result, 'message' => 'File deleted on Storage'];
            } else {
                $result = auth()->user()->profile->update([
                    'profile_picture' => null
                ]);
                return ['status' => 'success', 'data' => $result, 'message' => 'No file to delete on Storage'];
            }
        } else {
            $result = auth()->user()->profile->update([
                'profile_picture' => null
            ]);
            return ['status' => 'success', 'data' => $result, 'message' => 'File Path is null,nothing to remove'];
        }
    }

    public function clearLogo($uuid)
    {
        $business = Business::where('uuid', $uuid)->first();
        if (isset($business->logo_url)) {
            $deleteFromCloudStorage = ImageService::removeFileFromCloudStorage($business->logo_url);
            if ($deleteFromCloudStorage) {
                $business->logo_url = null;
                $business->save();
                return ['status' => 'success', 'data' => $business, 'message' => 'Your business logo has been removed.'];
            } else {
                $business->logo_url = null;
                $business->save();
                return ['status' => 'success', 'data' => $business, 'message' => 'Logo has been updated'];
            }
        } else {
            $business->logo_url = null;
            $business->save();
            return ['status' => 'success', 'data' => $business, 'message' => 'Logo has been updated.'];
        }
    }

    public function uploadOmang(Request $request)
    {
        try {
            // return response()->json(['message' => 'Successfully Uploaded KYC document','statusText' => 'success'],200);
            $messages = [
                'omang.required' => 'Please attach an image.',
                'omang.mimes' => 'We only support jpeg,jpg,png file types.',
            ];
            //code...\
            $validator = Validator::make($request->all(), [
                'omang' => ['required', 'mimes:jpeg,png,jpg,', 'max:2048', 'dimensions:max_width=800,max_height=800'],

            ], $messages);

            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Error', 'errorBag' => $validator->getMessageBag()->toArray(), 'statusText' => 'warning'], 202);
            } else {

                if (auth()->user()->checkifUserKycExists()) {

                    //update omang file path
                    if ($request->hasFile('omang')) {
                        $file =  $request->file('omang');
                        $extension = $file->getClientOriginalExtension();
                        $fileName = strtolower(auth()->user()->profile->firstname) . '-' . strtolower(auth()->user()->profile->lastname) . '-' . 'omang' . '-' . time() . '.' . $extension;
                        $s3FilePath = 'users/files/user-' . base64_encode(auth()->user()->id) . '/kyc-documents';
                        $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName, 'public');
                        if ($uploadResult) {
                            auth()->user()->kycdocuments->update([
                                'omang' => $uploadResult,
                            ]);
                            return response()->json(['message' => 'successfully uploaded omang', 'data' => $uploadResult, 'statusText' => 'success'], 200);
                        } else {
                            return response()->json(['message' => 'failed to upload omang', 'data' => $uploadResult, 'statusText' => 'warning'], 400);
                        }
                    } else {
                        return response()->json(['message' => 'no file selected', 'statusText' => 'warning'], 200);
                    }
                } else {
                    //create new kyc document

                    if ($request->hasFile('omang')) {
                        $file =  $request->file('omang');
                        $extension = $file->getClientOriginalExtension();
                        $fileName = strtolower(auth()->user()->profile->firstname) . '-' . strtolower(auth()->user()->profile->lastname) . '-' . 'omang' . '-' . time() . '.' . $extension;
                        $s3FilePath = 'users/files/user-' . base64_encode(auth()->user()->id) . '/kyc-documents';
                        $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName, 'public');
                        if ($uploadResult) {
                            $kyc = new KycDocuments();
                            $kyc->user_id = auth()->user()->id;
                            $kyc->omang = $uploadResult;
                            $kyc->save();
                            return response()->json(['message' => 'successfully uploaded omang', 'data' => $kyc, 'statusText' => 'success'], 200);
                        } else {
                            $kyc = new KycDocuments();
                            $kyc->user_id = auth()->user()->id;
                            $kyc->save();
                            return response()->json(['message' => 'failed to upload omang', 'data' => $kyc, 'statusText' => 'warning'], 400);
                        }
                    } else {
                        return response()->json(['message' => 'no file selected', 'statusText' => 'warning'], 200);
                    }
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['statusText' => 'error', 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }

    public function uploadPassport(Request $request)
    {
        try {
            // return response()->json(['message' => 'Successfully Uploaded KYC document','statusText' => 'success'],200);
            $messages = [
                'passport.required' => 'Please attach an image.',
                'passport.mimes' => 'We only support jpeg,jpg,png file types.',
            ];
            //code...\
            $validator = Validator::make($request->all(), [
                'passport' => ['required', 'mimes:jpeg,png,jpg,', 'max:2048', 'dimensions:max_width=800,max_height=800'],

            ], $messages);

            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Error', 'errorBag' => $validator->getMessageBag()->toArray(), 'statusText' => 'warning'], 202);
            } else {

                if (auth()->user()->checkifUserKycExists()) {
                    //return response()->json(['message' => 'kyc relation available', 'data' => auth()->user()->kycdocuments,'statusText' => 'success'],200);
                    //update omang file path
                    if ($request->hasFile('passport')) {
                        $file =  $request->file('passport');
                        $extension = $file->getClientOriginalExtension();
                        $fileName = auth()->user()->profile->firstname . '-' . auth()->user()->profile->lastname . '-' . 'passport' . '-' . time() . '.' . $extension;
                        $s3FilePath = 'users/files/user-' . base64_encode(auth()->user()->id) . '/kyc-documents';
                        $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName, 'public');
                        if ($uploadResult) {
                            auth()->user()->kycdocuments->update([
                                'passport' => $uploadResult,
                            ]);
                            return response()->json(['message' => 'successfully uploaded passport', 'data' => $uploadResult, 'statusText' => 'success'], 200);
                        } else {
                            return response()->json(['message' => 'failed to upload passport', 'data' => $uploadResult, 'statusText' => 'warning'], 400);
                        }
                    } else {
                        return response()->json(['message' => 'no file selected', 'statusText' => 'warning'], 200);
                    }
                } else {
                    //create new kyc document

                    if ($request->hasFile('passport')) {
                        $file =  $request->file('passport');
                        $extension = $file->getClientOriginalExtension();
                        $fileName = auth()->user()->profile->firstname . '-' . auth()->user()->profile->lastname . '-' . 'passport' . '-' . time() . '.' . $extension;
                        $s3FilePath = 'users/files/user-' . base64_encode(auth()->user()->id) . '/kyc-documents';
                        $uploadResult = Storage::disk('s3')->putFileAs($s3FilePath, $file, $fileName, 'public');
                        if ($uploadResult) {
                            $kyc = new KycDocuments();
                            $kyc->user_id = auth()->user()->id;
                            $kyc->omang = $uploadResult;
                            $kyc->save();
                            return response()->json(['message' => 'successfully uploaded passport', 'data' => $kyc, 'statusText' => 'success'], 200);
                        } else {
                            $kyc = new KycDocuments();
                            $kyc->user_id = auth()->user()->id;
                            $kyc->save();
                            return response()->json(['message' => 'failed to upload passport', 'data' => $kyc, 'statusText' => 'warning'], 400);
                        }
                    } else {
                        return response()->json(['message' => 'no file selected', 'statusText' => 'warning'], 200);
                    }
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['statusText' => 'error', 'message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
