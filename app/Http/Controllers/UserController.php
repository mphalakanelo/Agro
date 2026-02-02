<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Image;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Exception;
use Yajra\DataTables\Facades\DataTables;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
    // function for user to change password
    public function storePassword(Request $request)
    {
        try {
            //return response(['date'=>$request->all()]);
            $validator = Validator(
                $request->all(),
                [
                    'current_password' => ['required', new MatchOldPassword],
                    'password' => ['required', 'min:6', 'max:15', 'confirmed'],
                    'password_confirmation' => ['required', 'min:6', 'max:15'],
                ]
            );
            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Errors', 'errorBag' => $validator->errors()->getMessages(), 'status' => 'warning']);
            } else {


                $user = User::find(auth()->user()->id);
                $user->password = Hash::make($request->password);

                if ($user->save()) {
                    return response()->json(['message' => 'Password updated', 'status' => 'success'], 200);
                } else {
                    return redirect()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
                }
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function deleteAccount()
    {
        DB::beginTransaction();
        try {
            //code...
            $userId = auth()->user()->id;

            //delete profile, business,remove logo,remove profile picture
            $user = User::find($userId);

            if ($user) {


                $userProfile = UserProfile::find($user->profile->id);
                if (is_string($user->profile->profile_picture)) {
                    $deleteProfilePicture = Image::removeFileFromCloudStorage($user->profile->profile_picture);
                    $userProfile->delete();
                } else {
                    $userProfile->delete();
                }
                $userBusiness = Business::where('user_id', $user->id)->get();

                if ($userBusiness) {
                    foreach ($userBusiness as $business) {

                        if (is_array($business->categories)) {
                            foreach ($business->categories as $category) {
                                DB::table('business_categories')->where('id', $category->pivot->id)->delete();
                            }
                        }

                        if (is_array($business->branches)) {
                            foreach ($business->branches as $branch) {
                                DB::table('business_addresses')->where('id', $branch->id)->delete();
                            }
                        }

                        if (is_array($business->operatingHours)) {
                            foreach ($business->operatingHours as $operatingHours) {
                                DB::table('business_operating_hours')->where('id', $operatingHours->id)->delete();
                            }
                        }

                        if (is_array($business->pageView)) {
                            foreach ($business->pageView as $view) {
                                DB::table('page_views')->where('id', $view->id)->delete();
                            }
                        }
                        if (is_array($business->businessRating)) {
                            foreach ($business->businessRating as $rating) {
                                DB::table('business_rating')->where('id', $rating->id)->delete();
                            }
                        }

                        $business->contacts->delete();

                        $business->postalAddress->delete();

                        $business->socialMedia->delete();

                        if (is_string($business->logo)) {
                            $deleteLogo = Image::removeFileFromCloudStorage($business->logo);
                        }
                        $business->delete();
                    }
                }

                if ($user->delete()) {
                    DB::commit();
                    Auth::logout();
                    return redirect()->route('login');
                } else {
                    DB::rollback();
                    return redirect()->back()->with(['warning' => 'failed to delete business', 'status' => 'failed'], 400);
                }
            }
        } catch (\Exception $ex) {
            //throw $th;
            DB::rollback();
            return redirect()->back()->with(['error' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function checkIfCellphoneExits(Request $request)
    {
        try {

            $result = User::checkIfCellphoneExists($request->cellphone);

            if ($result['value'] == true) {
                return response()->json(['message' => $result['message'], 'status' => 'success', 'data' => $result['value']], 200);
            } else {
                return response()->json(['message' => $result['message'], 'status' => 'success', 'data'  => $result['value']], 202);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }
}
