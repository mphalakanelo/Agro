<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImage;
use App\Models\Image;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\UserProfile;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Exception;
use Facade\FlareClient\Http\Response;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;
use App\Models\SubscriptionEmailList;

class UserProfileController extends Controller
{

    public function updateProfilePicture()
    {
        try {

            $userprofile = UserProfile::where('user_id', auth()->user()->id)->first();
            $image = Image::where('auth_by', auth()->user()->id)->first();
            return view('userprofile.profile', compact('userprofile', 'images'));
        } catch (Exception $ex) {
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    public function profile()
    {
        try {

            $userprofile = UserProfile::where('user_id', auth()->user()->id)->first();

            return view('userprofile.profile', compact('userprofile'));
        } catch (Exception $ex) {
            return redirect()->back()->with('error', $ex->getMessage());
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
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function subcriptionStore(Request $request)
    {
        try {
            //return response()->json(['data' => $request->all()],200);
            //code...
            $validator = Validator(
                $request->all(),
                [
                    'email' => ['required', 'email'],
                ]
            );

            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Errors', 'errorBag' => $validator->errors()->getMessages(), 'status' => 'warning']);
            } else {

                $status = 0;
                $subscriptionEmailList = new SubscriptionEmaillist();
                //$subscriptionEmailList->id = auth()->user()->id;
                $subscriptionEmailList->email = $request->email;

                if ($request->status == 'on') {
                    $status = 1;
                } else {
                    $status = 0;
                }
                $subscriptionEmailList->status = $status;

                if ($subscriptionEmailList->save()) {
                    return response()->json(['message' => 'You will recieve news and notifications about Botswana Services', 'status' => 'success'], 200);
                } else {
                    return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
                }
            }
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
        try {
            $userprofile = UserProfile::findorFail($id);
            $users =  User::all();
            $roles = Role::all();
            return view('userprofile.profile', compact('userprofile', 'users', 'roles', 'subscriptionemaillist'));
        } catch (Exception $ex) {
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
    public function update(Request $request, $uuid)
    {
        try {


            /* $user = User::find(auth()->user()->id);
                    $user->cellphone = $request->cellphone;
                    $user->email = $request->email;
                    $user->save(); */
            $result = auth()->user()->update([
                'cellphone' => $request->cellphone,
                'email' => $request->email
            ]);

            $profileResult = auth()->user()->profile->update([
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'nationality' =>  $request->nationality,
                'date_of_birth' => Carbon::parse($request->date_of_birth)->format('Y-m-d'),
                'gender' =>  $request->gender,
            ]);

            if ($profileResult) {
                return response()->json(['message' => 'Your profile has been updated.', 'data' => $profileResult, 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
            }
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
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
        try {

            $userProfile = UserProfile::find($id);

            if ($userProfile->delete()) {
                return response()->json(['message' => 'recorded deleted', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'], 404);
            }
        } catch (\Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'statusText' => 'error'], 500);
        }
    }
}
