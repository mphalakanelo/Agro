<?php

namespace App\Http\Controllers;

use App\Models\Admin\Category;
use App\Models\Admin\Location;
use App\Models\Admin\DaysOfTheWeek;
use App\Models\Business;
use App\Models\BusinessAddress;
use App\Models\BusinessCategory;
use App\Models\BusinessContact;
use App\Models\BusinessOperatingHours;
use App\Models\BusinessPostalAddress;
use App\Models\BusinessSocialMedia;
use App\Models\BusinessSubCategory;
use App\Models\UserProfile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;
use Sheets;


class BusinessController extends Controller
{
    // list a users registred business

    public function registeredBusinesses()
    {

        $businesses = Business::with(['postalAddress', 'socialMedia', 'categories', 'contacts', 'operatingHours'])->where('user_id', auth()->user()->id)->count();

        return view('business.my-registered-business', compact('businesses'));
    }
    //google sheets

    public function googleSheets()
    {
        return view('business.sheetsdisplay');
    }
    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function getUsersRegisteredBusinesses()
    {
        try {
            //code...
            $businesses = Business::with(['postalAddress', 'socialMedia', 'categories', 'contacts', 'operatingHours'])->where('user_id', auth()->user()->id)->get();
            $relations = Business::withCount(['postalAddress', 'socialMedia', 'categories', 'contacts', 'operatingHours'])->where('user_id', auth()->user()->id)->get();

            $total = 0;
            $count = count($relations);

            $percentage = $count;
            $output =  view('business.components.display-my-business', compact('percentage', 'businesses'))->render();

            return response()->json(['htmlOutput' => $output, 'data' => $total], 200);
        } catch (\Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }




    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $validator = Validator(
                $request->all(),
                [
                    'name' => ['required', 'string', 'max:120', 'unique:businesses'],
                    'description' => ['string', 'max:200'],
                ]
            );

            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Errors', 'errorBag' => $validator->errors()->getMessages(), 'statusText' => 'warning']);
            } else {
                $business = new Business();
                $business->user_id = auth()->user()->id;
                $business->name = $request->name;
                $business->description = $request->description;
                $business->uuid =  auth()->user()->id . Str::uuid();

                if ($business->save()) {

                    $businessPostalAddress = BusinessPostalAddress::create([
                        'business_id' => $business->id,

                    ]);

                    $socialMediaInformation = BusinessSocialMedia::create([
                        'business_id' => $business->id,
                    ]);

                    $contact = BusinessContact::create([
                        'business_id'  => $business->id,
                    ]);
                    DB::commit();
                    return response()->json(['message' => 'New Business Added', 'status' => 'success'], 200);
                } else {
                    DB::rollBack();
                    return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 404);
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            DB::rollBack();
            return response()->json(['error' => $ex->getMessage()], 500);
        }
    }

    //view page for busienss profile
    public function businessProfile($uuid)
    {
        try {
            //get the business id using the uuid
            $businessViaUuid = Business::where('uuid', $uuid)->first();
            if ($businessViaUuid) {
                $categories = Category::all();
                $locations = Location::all();
                $daysOfTheWeek = DaysOfTheWeek::all();
                $business = Business::with(['branches', 'operatingHours', 'postalAddress', 'socialMedia', 'categories', 'subCategories'])->findOrFail($businessViaUuid->id);
                $selectedCategories = $business->categories;

                $arrayCategoryID = array();

                foreach ($selectedCategories as $category) {
                    array_push($arrayCategoryID, $category->id);
                }

                //return $business;
                return view('business.profile', compact('business', 'categories', 'arrayCategoryID', 'locations', 'daysOfTheWeek'));
            } else {
                return redirect()->back();
            }
        } catch (\Exception $ex) {
            //throw $th;
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }



    public function updateBasicInformation(Request $request, $uuid)
    {
        try {
            //return response()->json([ 'data' => $request->all()],200);
            $validator = Validator(
                $request->all(),
                [
                    'name' => ['required', 'string', 'max:120'],
                    'description' => ['string', 'max:200'],
                ]
            );

            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Errors', 'errorBag' => $validator->errors()->getMessages(), 'status' => 'warning']);
            } else {
                //get the business id using the uuid
                $businessViaUuid = Business::where('uuid', $uuid)->first();
                //check if business exits
                if ($businessViaUuid) {

                    $business = Business::findorFail($businessViaUuid->id);
                    $business->name = $request->name;
                    $business->description = $request->description;

                    if ($business->save()) {
                        return response()->json(['message' => 'Business name updated', 'status' => 'success'], 200);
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

    public function updateSocialMediaInformation(Request $request, $id)
    {
        try {
            $decodedId = base64_decode($id);
            $socialMedia = BusinessSocialMedia::findorFail($decodedId);
            $socialMedia->website = $request->websiteUrl;
            $socialMedia->facebook_url = $request->facebookValue;
            $socialMedia->twitter_url = $request->twitterValue;
            $socialMedia->instagram_url = $request->instagramValue;
            $socialMedia->linkedin_url = $request->linkedInValue;

            if ($socialMedia->save()) {
                return response()->json(['message' => 'Social Media Information updated', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function updateBoxName(Request $request, $id)
    {
        try {

            $validator = Validator(
                $request->all(),
                [
                    'boxName' => ['required', 'string', 'max:120'],

                ]
            );
            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Errors', 'errorBag' => $validator->errors()->getMessages(), 'status' => 'warning']);
            } else {

                $decodedId = base64_decode($id);

                $businessPostalAddress = BusinessPostalAddress::findorFail($decodedId);
                $businessPostalAddress->box_name = $request->boxName;

                if ($businessPostalAddress->save()) {
                    return response()->json(['message' => 'Postal Box name updated', 'status' => 'success'], 200);
                } else {
                    return redirect()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
                }
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function countBusinessCategoresLength(array $data)
    {
        $length = count($data);
        if ($length < 5) {
            return ['valid' => true, 'message' => 'category length okay'];
        } else {
            return ['valid' => false, 'message' => 'exceeded length'];
        }
    }

    public function checkIfCategoryAlreadySelected($business_id, $category_id)
    {
        $businessCategory = BusinessCategory::where('business_id', $business_id)->where('category_id', $category_id)->first();

        if ($businessCategory) {
            return ['valid' => true, 'message' => 'Business already has this service'];
        } else {
            return ['valid' => false, 'message' => 'Business does not offer this service'];
        }
    }

    public function storeBusinessCategory(Request $request, $uuid)
    {
        try {
            // return $request->all();
            //get the business id using the uuid
            $business = Business::where('uuid', $uuid)->first();
            //check if business exits

            if ($business) {

                //check the categoy lengths of the business
                $businessCategoryArray =  $business->categories->toArray();
                ///return response()->json(['data' => count($businessCategoryArray) ,'success' ],200);

                $result = $this->countBusinessCategoresLength($businessCategoryArray);

                if ($result['valid']) {

                    $checkIfBusinessDoesNotHaveCategory = $this->checkIfCategoryAlreadySelected($business->id, $request->category);

                    if ($checkIfBusinessDoesNotHaveCategory['valid']) {
                        return response()->json(['message' => $checkIfBusinessDoesNotHaveCategory['message'], 'status' => 'warning'], 200);
                    } else {

                        BusinessCategory::create([
                            'business_id' => $business->id,
                            'category_id' => $request->category
                        ]);
                        
                        return response()->json(['message' => 'Business services updated', 'status' => 'success'], 200);
                    }
                } else {
                    return response()->json(['message' => 'You are allowed to select up to 5 services, delete one from your list of services.', 'status' => 'warning'], 200);
                }
            } else {
                return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 400);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deleteBusiness($id)
    {

        DB::beginTransaction();
        try {

            $decodedId = base64_decode($id);
            $business = Business::find($decodedId);

            if ($business) {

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


                if ($business->delete()) {
                    DB::commit();
                    return response()->json(['message' => 'Business has been deleted.', 'element' => 'business-' . $id, 'status' => 'success'], 200);
                } else {
                    DB::rollback();
                    return response()->json(['message' => 'failed to delete business', 'status' => 'failed'], 400);
                }
            } else {
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'], 404);
            }
        } catch (Exception $ex) {
            DB::rollback();
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function deleteBusinessCategory(Request $request, $uuid)
    {
        try {

            $business = Business::where('uuid', $uuid)->first();

            if ($business) {

                //decode the selected categoty and pivot id
                //$decodedCategoryId = base64_decode($request->category);
                $decodedPivotId = base64_decode($request->pivot);

                // get all the subcategories  for this business
                //$businessSubCategories = $business->subCategories->toArray();

                //use raw query to speed up process
                $businessCategory = DB::table('business_categories')->where('id', $decodedPivotId)->delete();

                if ($businessCategory) {

                    //$bulkDeleteSubCategories = $this->bulkDeleteBusinessSubCategories($decodedCategoryId,$businessSubCategories);

                    return response()->json(['message' => 'You are no longer providing this service.', 'element' => 'li-pivot-category-' . $decodedPivotId, 'status' => 'success'], 200);
                } else {
                    return response()->json(['message' => 'Something went wrong, please try again later.', 'status' => 'warning'], 404);
                }
            } else {
                return response()->json(['message' => 'Something went wrong, please try again later.', 'status' => 'warning'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'warning'], 500);
        }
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

    public function storeWorkingHours(Request $request, $uuid)
    {

        DB::beginTransaction();
        try {
            $business = Business::where('uuid', $uuid)->first();
            //check if business exits
            if ($business) {
                //operating hours for Monday
                if (isset($request->monday)) {
                    $mondayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 1,
                        'opening_hours' =>  $this->convertMeridianTime($request->monday_opening_hours),
                        'closing_hours'  =>  $this->convertMeridianTime($request->monday_closing_hours),
                    ]);
                } else {

                    $mondayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 1,
                        'opening_hours' => null,
                        'closing_hours'  =>  null,
                    ]);
                }


                //operating hours for Tuesday
                if (isset($request->tuesday)) {
                    $tuesdayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 2,
                        'opening_hours' =>  $this->convertMeridianTime($request->tuesday_opening_hours),
                        'closing_hours'  =>  $this->convertMeridianTime($request->tuesday_closing_hours),
                    ]);
                } else {
                    $tuesdayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 2,
                        'opening_hours' =>  null,
                        'closing_hours'  =>  null,
                    ]);
                }


                //operating hours for Wednesday
                if (isset($request->wednesday)) {
                    $wednesdayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 3,
                        'opening_hours' =>  $this->convertMeridianTime($request->wednesday_opening_hours),
                        'closing_hours'  =>  $this->convertMeridianTime($request->wednesday_closing_hours),
                    ]);
                } else {
                    $wednesdayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 3,
                        'opening_hours' => null,
                        'closing_hours'  => null,
                    ]);
                }

                //operating hours for Thursday
                if (isset($request->thursday)) {
                    $thursdayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 4,
                        'opening_hours' =>  $this->convertMeridianTime($request->thursday_opening_hours),
                        'closing_hours'  =>  $this->convertMeridianTime($request->thursday_closing_hours),
                    ]);
                } else {
                    $thursdayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 4,
                        'opening_hours' => null,
                        'closing_hours'  => null,
                    ]);
                }

                //operating hours for Friday
                if (isset($request->friday)) {
                    $fridayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 5,
                        'opening_hours' =>  $this->convertMeridianTime($request->friday_opening_hours),
                        'closing_hours'  =>  $this->convertMeridianTime($request->friday_closing_hours),
                    ]);
                } else {
                    $fridayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 5,
                        'opening_hours' => null,
                        'closing_hours'  => null,
                    ]);
                }

                //operating hours for Saturday
                if (isset($request->saturday)) {
                    $saturdayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 6,
                        'opening_hours' =>  $this->convertMeridianTime($request->saturday_opening_hours),
                        'closing_hours'  =>  $this->convertMeridianTime($request->saturday_closing_hours),
                    ]);
                } else {
                    $saturdayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 6,
                        'opening_hours' => null,
                        'closing_hours'  => null,
                    ]);
                }

                //operating hours for Saturday
                if (isset($request->sunday)) {
                    $sundayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 7,
                        'opening_hours' =>  $this->convertMeridianTime($request->sunday_opening_hours),
                        'closing_hours'  =>  $this->convertMeridianTime($request->sunday_closing_hours),
                    ]);
                } else {
                    $sundayOperatingHours = BusinessOperatingHours::create([
                        'business_id' =>  $business->id,
                        'day_of_week_id' => 7,
                        'opening_hours' => null,
                        'closing_hours'  => null,
                    ]);
                }

                DB::commit();
                return redirect()->back()->with('success', 'Working hours updated');
            } else {
                DB::rollBack();
                return redirect()->back()->with('warning', 'Something went wrong,please try again later');
            }
        } catch (Exception $ex) {
            DB::rollback();
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }


    public function storeBranch(Request $request, $uuid)
    {

        DB::beginTransaction();
        try {

            $business = Business::where('uuid', $uuid)->first();
            //check if business exits
            if ($business) {
                $address  = BusinessAddress::create([
                    'business_id' => $business->id,
                    'location_id' => $request->location,
                    'street_name' => $request->street_name,
                    'plot_number' => $request->plot_number,
                    'building_name' => $request->building_name,
                    'office_number' => $request->office_number,
                ]);

                DB::commit();
                return redirect()->back()->with('success', 'Address information updated');
            } else {
                DB::rollBack();
                return redirect()->back()->with('warning', 'Something went wrong,please try again later');
            }
        } catch (Exception $ex) {
            DB::rollback();
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function editWorkingHours($id)
    {
        try {

            $business = Business::where('uuid', $id)->first();
            if ($business) {
                $daysOfTheWeek = DaysOfTheWeek::all();

                return view('business.workingHours.edit_working_hours', compact('business', 'daysOfTheWeek'));
            } else {
                return redirect()->back()->with(['warning' => 'Something went wrong try again later'], 400);
            }
        } catch (Exception $ex) {
            return redirect()->back()->with(['error' => $ex->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function editBranch($id)
    {
        try {
            $decodedId = base64_decode($id);
            $daysOfTheWeek = DaysOfTheWeek::all();
            $branch = BusinessAddress::findOrFail($decodedId);
            $locations = Location::all();
            //return $branch;
            return view('business.branches.edit', compact('branch', 'locations', 'daysOfTheWeek'));
        } catch (Exception $ex) {
            return redirect()->back()->with(['error' => $ex->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deleteBranch($id)
    {
        try {
            $decodedId = base64_decode($id);

            $branch = BusinessAddress::findOrFail($decodedId);

            //return response()->json(['data' => $branch,'element' => 'branch-'.$decodedId],200);

            if ($branch->delete()) {
                return response()->json(['message' => 'Branch has been removed.', 'element' => 'branch-' . $decodedId, 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'failed to delete record', 'status' => 'failed'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function updateContactInformation(Request $request, $id)
    {
        try {
            $decodedId = base64_decode($id);

            $contactInformation = BusinessContact::find($decodedId);
            $contactData = [

                'primary_email' => $request->primary_email,
                'secondary_email' => $request->secondary_email,
                'primary_cellphone' => $request->primary_cellphone,
                'secondary_cellphone' => $request->secondary_cellphone,
                'primary_landline' => $request->primary_landline,
                'secondary_landline' => $request->secondary_landline
            ];

            $contactInformation->update($contactData);

            if ($contactInformation->save()) {
                return response()->json(['message' => 'Contact Information updated', 'status' => 'success'], 200);
            } else {
                return response()->json(['message' => 'Something went wrong, please try again later', ' status' => 'warning'], 404);
            }
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function updateWorkingHours(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            //code...
            $business = Business::where('uuid', $id)->first();

            if ($business) {

                foreach ($business->operatingHours as $key => $value) {

                    if (isset($request->monday) == $value['id']) {
                        $monday = $request->monday;
                        $row = BusinessOperatingHours::find($monday);
                        $row->opening_hours =  $this->convertMeridianTime($request->monday_opening_hours);
                        $row->closing_hours =  $this->convertMeridianTime($request->monday_closing_hours);
                        $row->save();
                    } else {
                        $row = BusinessOperatingHours::find($value['id']);
                        $row->opening_hours = null;
                        $row->closing_hours =  null;
                        $row->save();
                    }

                    if (isset($request->tuesday) == $value['id']) {
                        $tuesday = $request->tuesday;
                        $row = BusinessOperatingHours::find($tuesday);
                        $row->opening_hours =  $this->convertMeridianTime($request->tuesday_opening_hours);
                        $row->closing_hours =  $this->convertMeridianTime($request->tuesday_closing_hours);
                        $row->save();
                    } else {
                        $row = BusinessOperatingHours::find($value['id']);
                        $row->opening_hours = null;
                        $row->closing_hours =  null;
                        $row->save();
                    }

                    if (isset($request->wednesday) == $value['id']) {
                        $wednesday = $request->wednesday;
                        $row = BusinessOperatingHours::find($wednesday);
                        $row->opening_hours =  $this->convertMeridianTime($request->wednesday_opening_hours);
                        $row->closing_hours =  $this->convertMeridianTime($request->wednesday_closing_hours);
                        $row->save();
                    } else {

                        $row = BusinessOperatingHours::find($value['id']);
                        $row->opening_hours = null;
                        $row->closing_hours =  null;
                        $row->save();
                    }

                    if (isset($request->thursday) == $value['id']) {
                        $thursday = $request->thursday;
                        $row = BusinessOperatingHours::find($thursday);
                        $row->opening_hours =  $this->convertMeridianTime($request->thursday_opening_hours);
                        $row->closing_hours =  $this->convertMeridianTime($request->thursday_closing_hours);
                        $row->save();
                    } else {
                        $row = BusinessOperatingHours::find($value['id']);
                        $row->opening_hours = null;
                        $row->closing_hours =  null;
                        $row->save();
                    }

                    if (isset($request->friday) == $value['id']) {
                        $friday = $request->friday;
                        $row = BusinessOperatingHours::find($friday);
                        $row->opening_hours =  $this->convertMeridianTime($request->friday_opening_hours);
                        $row->closing_hours =  $this->convertMeridianTime($request->friday_closing_hours);
                        $row->save();
                    } else {
                        $row = BusinessOperatingHours::find($value['id']);
                        $row->opening_hours = null;
                        $row->closing_hours =  null;
                        $row->save();
                    }

                    if (isset($request->saturday) == $value['id']) {
                        $saturday = $request->saturday;
                        $row = BusinessOperatingHours::find($saturday);
                        $row->opening_hours =  $this->convertMeridianTime($request->saturday_opening_hours);
                        $row->closing_hours =  $this->convertMeridianTime($request->saturday_closing_hours);
                        $row->save();
                    } else {
                        $row = BusinessOperatingHours::find($value['id']);
                        $row->opening_hours = null;
                        $row->closing_hours =  null;
                        $row->save();
                    }

                    if (isset($request->sunday) == $value['id']) {
                        $sunday = $request->sunday;
                        $row = BusinessOperatingHours::find($sunday);
                        $row->opening_hours =  $this->convertMeridianTime($request->sunday_opening_hours);
                        $row->closing_hours =  $this->convertMeridianTime($request->sunday_closing_hours);
                        $row->save();
                    } else {
                        $row = BusinessOperatingHours::find($value['id']);
                        $row->opening_hours = null;
                        $row->closing_hours =  null;
                        $row->save();
                    }
                }
                DB::commit();
                return redirect()->route('business.profile', $business->uuid)->with('success', 'Address information updated');
            }
        } catch (Exception $ex) {
            DB::rollBack();
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function updateBranch(Request $request, $id)
    {
        //return $request->all();
        DB::beginTransaction();
        try {
            $decodedId = base64_decode($id);
            $branch = BusinessAddress::findorFail($decodedId);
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
                    return redirect()->route('business.profile', $branch->business->uuid)->with('success', 'Address information updated');
                } else {
                    DB::rollBack();
                    return redirect()->back()->with('warning', 'Something went wrong, please try again later.');
                }
                # code...

            }
        } catch (Exception $ex) {
            DB::rollBack();
            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    /**
     * @return Collection
     */
    public function displaySelectedCategories(Request $request, $uuid)
    {
        try {
            //code...
            $business = Business::where('uuid', $uuid)->first();
            $categories = $business->categories;
            // return response()->json(['htmlOutput' => $business->businessRating],200);

            $output =  view('business.components._display_selected_categories', ['categories' => $categories, 'uuid' => $uuid])->render();

            return response()->json(['htmlOutput' => $output], 200);
        } catch (\Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }

    /**
     * function to bulk delete business sub categories
     * @param array $businessSubCategories
     * @param int category
     * @return int
     */
    public function bulkDeleteBusinessSubCategories(int $category, array $businessSubCategories)
    {
        //create an array to store the business category id
        $pivotTableIds = array();

        //loop through the business categories and pass the id to the ids array, they are stored in the pivot object inside the
        foreach ($businessSubCategories as $key => $value) {

            if ($category == $value['category_id'])
                array_push($pivotTableIds, $value['pivot']['id']);
        }

        //now that the ID'S have been stored, run bulk delete to delete all the categories the business has selected
        $delete = DB::table('business_sub_categories')->whereIn('id', $pivotTableIds)->delete();

        return $delete;
    }

    public function checkBusinessNameExist(Request $request)
    {
        try {
            $result = Business::where('name', $request->name)->exists();

            if ($result) {
                return response(['message' => 'business name already exits', 'status' => 'success', 'data' => $result], 200);
            } else {
                return response(['message' => 'business does not exit', 'status' => 'success', 'data' => $result], 200);
            }
        } catch (Exception $ex) {
            return response()->json(['error' => $ex->getMessage()]);
        }
    }
}
