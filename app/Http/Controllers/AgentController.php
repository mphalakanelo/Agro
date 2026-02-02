<?php

namespace App\Http\Controllers;

use App\Models\Admin\Location;
use App\Models\Admin\DaysOfTheWeek;
use App\Models\Business;
use App\Models\BusinessAddress;
use App\Models\BusinessCategory;
use App\Models\BusinessContact;
use App\Models\BusinessOperatingHours;
use App\Models\BusinessPostalAddress;
use App\Models\BusinessSocialMedia;
use App\Models\BusinessComplianceDocument;
use App\Models\BusinessSubCategory;
use App\Models\Admin\Category;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Leads;
use Yajra\DataTables\Facades\DataTables;

class AgentController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware(['role:super-admin|admin|agent']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('agents.index');
    }

    public function edit($id)
    {
        //
        $business = Business::find($id);
        $branch = BusinessAddress::find($id);
        $categories = Category::all();
        $businessCategories = BusinessCategory::select('*')->where('business_id', $id)->get();
        $locations = Location::all();
        $contactInformation = BusinessContact::find($id);
        $userProfile = UserProfile::find($id);
        $user = User::find($id);
        /*
        return $businessCategories[0]->category_id; */
        /* return $contactInformation; */
        return view('agents.business.edit', compact('businessCategories', 'business', 'branch', 'locations', 'categories', 'contactInformation', 'user', 'userProfile'));
    }

    public function createBusiness()
    {
        $locations = Location::all();
        $categories = Category::all();
        $daysOfTheWeek = DaysOfTheWeek::all();
        return view('agents.business.create', compact('locations', 'categories', 'daysOfTheWeek'));
    }

    /**
     * Function to convert '8: 00 am' string to mysql time accepted time value
     *
     * @param  string  $merediantimeString
     * @return string
     */

    public function convertMeridianTime($merediantimeString)
    {
        $time = strtotime($merediantimeString);
        $formatedTime = date("H:i:s", $time);
        return $formatedTime;
    }

    public function agentsLeadsDataTable()
    {
        try {

            $data = Leads::where('user_id', auth()->user()->id)->get();


            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at->diffForHumans();
                })
                ->addColumn('actions', function ($data) {
                    $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="#"><i class="dw dw-eye"></i> View</a>
                        </div>
                    </div>';
                    return $actions;
                })
                ->rawColumns(['status', 'actions'])
                ->make(true);
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 500);
        }
    }

    public function agentsBusinessDataTables()
    {
        try {
            //code...
            //code...
            $data = Business::orderBy('id', 'desc')->where('assigned_agent_id', auth()->user()->id)->get();

            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return $data->created_at;
                })
                ->editColumn('user_id', function ($data) {
                    return $data->user->profile->firstname . ' ' . $data->user->profile->lastname;
                })
                ->editColumn('assigned_agent_id', function ($data) {

                    return $data->agent->profile->firstname . ' ' . $data->agent->profile->lastname;
                })
                ->addColumn('actions', function ($data) {
                    $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-left dropdown-menu-icon-list">
                            <a class="dropdown-item" href="' . route('agents.edit', $data->id) . '"><i class="dw dw-edit2"></i> Edit</a>
                        </div>
                    </div>';
                    return $actions;
                })
                ->rawColumns(['status', 'actions'])
                ->make(true);
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 500);
        }
    }



    public function storeBusiness(Request $request)
    {
        DB::beginTransaction();
        try {

            $validator = Validator(
                $request->all(),
                [
                    'name' => ['required', 'string', 'max:120', 'unique:businesses'],
                    'description' => ['max:300'],
                    'location' => ['required'],
                    'category.*' => ['required']
                ]
            );

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                // return $request->all();
                $duplicate = Business::where('name', $request->name)->first();
                if ($duplicate) {
                    return redirect()->back()->with('warning', 'duplicate name entry');
                } else {

                    $userAccount = User::where('email', $request->email)->first();

                    if ($userAccount != null) {

                        $business = Business::create([
                            'user_id' => $userAccount->id,
                            'assigned_agent_id' => auth()->user()->id,
                            'name' => ucfirst($request->name),
                            'description' => $request->description,
                            'uuid' => $userAccount->id . Str::uuid(),
                        ]);

                        BusinessPostalAddress::create([
                            'box_name' => $request->box_name,
                            'business_id' => $business->id,
                        ]);

                        BusinessSocialMedia::create([
                            'business_id' => $business->id,
                            'website' => $request->website,
                            'facebook_url' => $request->facebook_url,
                        ]);

                        $categories = $request->category;

                        if ($categories != null) {
                            foreach ($categories as $key => $value) {
                                # code..
                                BusinessCategory::create([
                                    'business_id' => $business->id,
                                    'category_id' => $value,
                                ]);
                            }
                        }

                        $address  = BusinessAddress::create([
                            'business_id' => $business->id,
                            'location_id' => $request->location,
                            'street_name' => $request->street_name,
                            'plot_number' => $request->plot_number,
                            'building_name' => $request->building_name,
                            'office_number' => $request->office_number,
                        ]);
                        $contact = BusinessContact::create([
                            'business_id'  => $business->id,
                            'business_address_id' => $address->id,
                            'primary_email' => $request->primary_email,
                            'primary_cellphone' => $request->primary_cellphone,
                            'primary_landline' => $request->primary_landline,
                        ]);

                        //operating hours for Monday
                        if (isset($request->monday)) {
                            $mondayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 1,
                                'opening_hours' =>  $this->convertMeridianTime($request->monday_opening_hours),
                                'closing_hours'  =>  $this->convertMeridianTime($request->monday_closing_hours),
                            ]);
                        } else {

                            $mondayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 1,
                                'opening_hours' => null,
                                'closing_hours'  =>  null,
                            ]);
                        }

                        //operating hours for Tuesday
                        if (isset($request->tuesday)) {
                            $tuesdayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 2,
                                'opening_hours' =>  $this->convertMeridianTime($request->tuesday_opening_hours),
                                'closing_hours'  =>  $this->convertMeridianTime($request->tuesday_closing_hours),
                            ]);
                        } else {
                            $tuesdayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 2,
                                'opening_hours' =>  null,
                                'closing_hours'  =>  null,
                            ]);
                        }

                        //operating hours for Wednesday
                        if (isset($request->wednesday)) {
                            $wednesdayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 3,
                                'opening_hours' =>  $this->convertMeridianTime($request->wednesday_opening_hours),
                                'closing_hours'  =>  $this->convertMeridianTime($request->wednesday_closing_hours),
                            ]);
                        } else {
                            $wednesdayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 3,
                                'opening_hours' => null,
                                'closing_hours'  => null,
                            ]);
                        }

                        //operating hours for Thursday
                        if (isset($request->thursday)) {
                            $thursdayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 4,
                                'opening_hours' =>  $this->convertMeridianTime($request->thursday_opening_hours),
                                'closing_hours'  =>  $this->convertMeridianTime($request->thursday_closing_hours),
                            ]);
                        } else {
                            $thursdayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 4,
                                'opening_hours' => null,
                                'closing_hours'  => null,
                            ]);
                        }


                        //operating hours for Friday
                        if (isset($request->friday)) {
                            $fridayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 5,
                                'opening_hours' =>  $this->convertMeridianTime($request->friday_opening_hours),
                                'closing_hours'  =>  $this->convertMeridianTime($request->friday_closing_hours),
                            ]);
                        } else {
                            $fridayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 5,
                                'opening_hours' => null,
                                'closing_hours'  => null,
                            ]);
                        }

                        //operating hours for Saturday
                        if (isset($request->saturday)) {
                            $saturdayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 6,
                                'opening_hours' =>  $this->convertMeridianTime($request->saturday_opening_hours),
                                'closing_hours'  =>  $this->convertMeridianTime($request->saturday_closing_hours),
                            ]);
                        } else {
                            $saturdayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 6,
                                'opening_hours' => null,
                                'closing_hours'  => null,
                            ]);
                        }

                        //operating hours for Saturday
                        if (isset($request->sunday)) {
                            $sundayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 7,
                                'opening_hours' =>  $this->convertMeridianTime($request->sunday_opening_hours),
                                'closing_hours'  =>  $this->convertMeridianTime($request->sunday_closing_hours),
                            ]);
                        } else {
                            $sundayOperatingHours = BusinessOperatingHours::create([
                                'business_id' =>  $business->id,
                                'business_address_id' => $address->id,
                                'day_of_week_id' => 7,
                                'opening_hours' => null,
                                'closing_hours'  => null,
                            ]);
                        }



                        $business->save();

                        DB::commit();
                    } else {
                        //register the user account
                        //auto generate a user password
                        //send an email or sms for users login with
                        $loginPassword = Str::random('8');

                        $user = User::create([
                            'email' => $request->email,
                            'cellphone' => $request->cellphone,
                            'password' => Hash::make($loginPassword),

                        ]);

                        if ($user->save()) {

                            $user->assignRole('user');

                            $userProfile = UserProfile::create([
                                'user_id' => $user->id,
                                'firstname' => $request->firstname,
                                'lastname' => $request->lastname,

                            ]);

                            $userProfile->save();

                            $business = Business::create([
                                'user_id' => $user->id,
                                'assigned_agent_id' => auth()->user()->id,
                                'name' => ucfirst($request->name),
                                'description' => $request->description,
                                'uuid' => $user->id . Str::uuid(),
                            ]);

                            BusinessPostalAddress::create([
                                'box_name' => $request->box_name,
                                'business_id' => $business->id,
                            ]);

                            BusinessSocialMedia::create([
                                'business_id' => $business->id,
                                'website' => $request->website,
                                'facebook_url' => $request->facebook_url,
                            ]);

                            $categories = $request->category;

                            if ($categories != null) {
                                foreach ($categories as $key => $value) {
                                    # code..
                                    BusinessCategory::create([
                                        'business_id' => $business->id,
                                        'category_id' => $value,
                                    ]);
                                }
                            }

                            $address  = BusinessAddress::create([
                                'business_id' => $business->id,
                                'location_id' => $request->location,
                                'street_name' => $request->street_name,
                                'plot_number' => $request->plot_number,
                                'building_name' => $request->building_name,
                                'office_number' => $request->office_number,
                            ]);
                            $contact = BusinessContact::create([
                                'business_id'  => $business->id,
                                'business_address_id' => $address->id,
                                'primary_email' => $request->primary_email,
                                'primary_cellphone' => $request->primary_cellphone,
                                'primary_landline' => $request->primary_landline,
                            ]);

                            //operating hours for Monday
                            if (isset($request->monday)) {
                                $mondayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 1,
                                    'opening_hours' =>  $this->convertMeridianTime($request->monday_opening_hours),
                                    'closing_hours'  =>  $this->convertMeridianTime($request->monday_closing_hours),
                                ]);
                            } else {

                                $mondayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 1,
                                    'opening_hours' => null,
                                    'closing_hours'  =>  null,
                                ]);
                            }

                            //operating hours for Tuesday
                            if (isset($request->tuesday)) {
                                $tuesdayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 2,
                                    'opening_hours' =>  $this->convertMeridianTime($request->tuesday_opening_hours),
                                    'closing_hours'  =>  $this->convertMeridianTime($request->tuesday_closing_hours),
                                ]);
                            } else {
                                $tuesdayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 2,
                                    'opening_hours' =>  null,
                                    'closing_hours'  =>  null,
                                ]);
                            }

                            //operating hours for Wednesday
                            if (isset($request->wednesday)) {
                                $wednesdayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 3,
                                    'opening_hours' =>  $this->convertMeridianTime($request->wednesday_opening_hours),
                                    'closing_hours'  =>  $this->convertMeridianTime($request->wednesday_closing_hours),
                                ]);
                            } else {
                                $wednesdayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 3,
                                    'opening_hours' => null,
                                    'closing_hours'  => null,
                                ]);
                            }

                            //operating hours for Thursday
                            if (isset($request->thursday)) {
                                $thursdayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 4,
                                    'opening_hours' =>  $this->convertMeridianTime($request->thursday_opening_hours),
                                    'closing_hours'  =>  $this->convertMeridianTime($request->thursday_closing_hours),
                                ]);
                            } else {
                                $thursdayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 4,
                                    'opening_hours' => null,
                                    'closing_hours'  => null,
                                ]);
                            }


                            //operating hours for Friday
                            if (isset($request->friday)) {
                                $fridayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 5,
                                    'opening_hours' =>  $this->convertMeridianTime($request->friday_opening_hours),
                                    'closing_hours'  =>  $this->convertMeridianTime($request->friday_closing_hours),
                                ]);
                            } else {
                                $fridayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 5,
                                    'opening_hours' => null,
                                    'closing_hours'  => null,
                                ]);
                            }

                            //operating hours for Saturday
                            if (isset($request->saturday)) {
                                $saturdayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 6,
                                    'opening_hours' =>  $this->convertMeridianTime($request->saturday_opening_hours),
                                    'closing_hours'  =>  $this->convertMeridianTime($request->saturday_closing_hours),
                                ]);
                            } else {
                                $saturdayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 6,
                                    'opening_hours' => null,
                                    'closing_hours'  => null,
                                ]);
                            }

                            //operating hours for Saturday
                            if (isset($request->sunday)) {
                                $sundayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 7,
                                    'opening_hours' =>  $this->convertMeridianTime($request->sunday_opening_hours),
                                    'closing_hours'  =>  $this->convertMeridianTime($request->sunday_closing_hours),
                                ]);
                            } else {
                                $sundayOperatingHours = BusinessOperatingHours::create([
                                    'business_id' =>  $business->id,
                                    'business_address_id' => $address->id,
                                    'day_of_week_id' => 7,
                                    'opening_hours' => null,
                                    'closing_hours'  => null,
                                ]);
                            }



                            $business->save();

                            DB::commit();
                        }
                    }

                    return redirect()->route('agents.index')->with('success', 'New Business Registered');
                }
            }
        } catch (Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    public function checkExistingAccount(Request $request)
    {
        try {
            $user = User::with('profile')->where('email', $request->email)->first();

            if ($user != null) {

                return response(['message' => 'user account exits', 'status' => 'success', 'data' => $user], 200);
            } else {
                return response(['message' => 'user account does not exit', 'status' => 'success', 'data' => null], 200);
            }
        } catch (Exception $ex) {
            return response()->json(['error' => $ex->getMessage()]);
        }
    }



    //function update for editbusiness by agent
    public function updateInfo(Request $request, $id)
    {
        try {
            $name = $request->name;
            $checkname = $this->businessNameExist($name);
            if ($checkname == true) {
                return response()->json(['message' => 'business name already exits', 'status' => 'warning'], 400);
            } else {

                $business = Business::where('id', $id)->first();

                //check if business exits
                if ($business) {
                    $business = Business::findorFail($business->id);

                    $business->name = $request->name;
                    $business->description = $request->description;

                    if ($business->save()) {
                        return response()->json(['message' => 'Business infomation updated', 'status' => 'success'], 200);
                    } else {
                        return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 404);
                    }
                } else {
                    return redirect()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
                }
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }


    public function updateBranch(Request $request, $id)
    {

        //return $request->all();
        DB::beginTransaction();
        try {
            //$decodedId = base64_decode($id);
            $branch = BusinessAddress::findorFail($id);
            if ($branch) {
                $address = [
                    'location_id' => $request->location,
                    'street_name' => $request->street_name,
                    'plot_number' => $request->plot_number,
                    'building_name' => $request->building_name,
                    'office_number' => $request->office_number,
                ];

                $branch->update($address);
                if ($branch->save()) {
                    DB::commit();
                    return response()->json(['message' => 'Business address updated', 'status' => 'success'], 200);
                    // return redirect()->route('agents.index',$branch->business->id)->with('success','Address information updated');
                } else {
                    DB::rollBack();
                    return redirect()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
                    // return redirect()->back()->with('warning','Something went wrong, please try again later.');
                }
                # code...

            }
        } catch (Exception $ex) {
            DB::rollBack();
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
            // return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    public function updateContactInformation(Request $request, $id)
    {
        try {
            $contactInformation = BusinessContact::find($id);
            $contactData = [

                'primary_email' => $request->primary_email,
                'primary_cellphone' => $request->primary_cellphone,
                'primary_landline' => $request->primary_landline,
            ];

            $contactInformation->update($contactData);

            if ($contactInformation->save()) {


                return response()->json(['message' => 'Contact Information updated', 'status' => 'success'], 200);
            } else {
                // return redirect()->route('agents.index')->with('something went wrong, please try again');

                return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex, 'status' => 'error'], 500);
        }
    }


    public function updateAccount(Request $request, $id)
    {
        try {

            $userProfile = UserProfile::find($id);
            if ($userProfile) {
                $userProfile->firstname = $request->firstname;
                $userProfile->lastname = $request->lastname;
                if ($userProfile->save()) {
                    $user = User::where('id', $userProfile->user_id)->first();

                    $user->email = $request->email;
                    $user->cellphone = $request->cellphone;
                    if ($user->save()) {
                        return response()->json(['message' => $user, 'status' => 'success'], 200);
                    } else {
                        return response()->json(['message' => 'Failed to update user info, please try again later', ' status' => 'warning'], 400);
                    }
                } else {
                    return response()->json(['message' => 'Failed to update user profile, please try again later', ' status' => 'warning'], 400);
                }
            } else {
                return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
            }
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }


    public function updateCategory(Request $request, $uuid)
    {
        try {

            $business = Business::where('uuid', $uuid)->first();
            //check if business exits

            if ($business) {
                $business->categories()->detach();
                foreach ($request->category as $key => $value) {
                    # code...
                    BusinessCategory::create([
                        'business_id' => $business->id,
                        'category_id' => $value
                    ]);
                }

                return response()->json(['message' => 'Category list for clien has been updated. ', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }



    public function businessNameExist($name)
    {
        try {
            $businesscheck = Business::where('name', $name)->exists();

            if ($businesscheck) {
                return true; //()->json(['message' => 'business name already exits','status' => 'success', 'data' => $businesscheck],200);
            } else {
                return false; //()->json(['message' => 'business does not exit','status' => 'success', 'data' => $businesscheck],200);
            }
        } catch (Exception $ex) {
            return response()->json(['error' => $ex->getMessage()]);
        }
    }
}
