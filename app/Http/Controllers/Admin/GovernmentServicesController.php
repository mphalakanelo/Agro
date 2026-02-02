<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Admin\GovernmentService;
use App\Models\Admin\GovernmentServiceCategory;
use App\Models\Admin\GovernmentContactInformation;
use App\Models\Admin\GovernmentServiceAddress;
use App\Models\Admin\GovernmentOperatingHours;
use App\Models\Admin\DaysOfTheWeek;
use App\Models\Admin\Category;
use App\Models\Admin\GovernmentCategory;
use Illuminate\Support\Facades\Validator;
use Exception;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class GovernmentServicesController extends Controller
{
    public function __construct()
    {
        //$this->middleware(['permission:list-categories|create-category|edit-category|delete-category']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('admin.governmentservices.index');
    }


    public function edit($id)
    {
        //
        $categories = GovernmentCategory::all();
        $daysOfTheWeek = DaysOfTheWeek::all();

        $service = GovernmentService::with(['governmentServiceCategory','governmentServiceAddress','governmentserviceContactInformation','governmentServiceOperatingHours'])->find($id);

        $selectedCategory =  $service->governmentServiceCategory->pluck('government_category_id')->toArray();
       /*  return $selectedCategory; */
        return view('admin.governmentservices.edit',  compact('categories','daysOfTheWeek','service','selectedCategory'));
    }

    public function viewService($id){
        $categories = GovernmentCategory::all();
        $daysOfTheWeek = DaysOfTheWeek::all();

        $services = GovernmentService::with(['governmentServiceCategory','governmentServiceAddress','governmentserviceContactInformation','governmentServiceOperatingHours'])->find($id);

        $selectedCategory =  $services->governmentServiceCategory->pluck('government_category_id')->toArray();
        return view('admin.governmentservices.view', compact('categories', 'daysOfTheWeek', 'services', 'selectedCategory'));
    }
    /**
     * DataTables ajax response
     *
     * @return \Illuminate\Http\Response
     */
    public function dataTable(){
        try {

            //code...
            $data = GovernmentService::all();
            return DataTables::of($data)
            ->editColumn('created_at',function($data) {
                return $data->created_at->diffForHumans();
            })
              ->addColumn('actions',function($data) {
                $actions = '<div class="dropdown">
                        <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            <i class="dw dw-more"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                            <a class="dropdown-item" href="'.route('admin.government_services.viewService',$data->id).'"><i class="dw dw-edit2"></i> View</a>
                            <a class="dropdown-item" href="'.route('admin.government_services.edit',$data->id).'"><i class="dw dw-edit2"></i> Edit</a>
                            <a class="dropdown-item confirm-delete" data-id="'.$data->id.'" data-url="'.route('admin.government_services.delete', $data->id).'"><i class="dw dw-delete-3"></i> Delete</a>
                        </div>
                    </div>';


                return $actions;
            })
            ->rawColumns(['status','user_id','actions'])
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
            return view('admin.governmentservices.create');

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


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function convertMeridianTime($merediantimeString){
        $time = strtotime($merediantimeString);
        $formatedTime = date("H:i:s",$time);
        return $formatedTime;
    }

    public function addDetails()
    {
        $categories = GovernmentCategory::all();
        $daysOfTheWeek = DaysOfTheWeek::all();
        try{
            return view('admin.governmentservices.add-details',compact('daysOfTheWeek','categories'));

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


    public function addService(Request $request){

            DB::beginTransaction();

            $validator = Validator($request->all(),
            [
                'name' => ['required', 'string', 'max:120','unique:businesses'],
                'mail' => ['required'],
                'plot_number' =>['required'],
                'category.*' => ['required']
            ]);

            if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }else{
               // return $request->all();
               $duplicate = GovernmentService::where('name', $request->name)->first();
               if($duplicate){
                   return redirect()->back()->with('warning','duplicate service name entry');
               }else{

                $userAccount = User::where('email',$request->email)->first();

                if($userAccount != null){
                    $service = GovernmentService::create([
                        'user_id' => auth()->user()->id,
                        'name' => ucfirst($request->name),
                    ]);
                    GovernmentContactInformation::create([
                        'government_service_id' => $service->id,
                        'telephone' => $request->telephone,
                        'mail' => $request->mail,
                        'postal_address' => $request->postal_address,
                    ]);

                    GovernmentServiceAddress::create([
                        'plot_number' => $request->plot_number,
                        'government_service_id' => $service->id,
                        'location_id' => $request->location_id,
                        'building_name' => $request->building_name,
                        'office_number' => $request->office_number,
                    ]);

                    $categories = $request->category;

                    if($categories != null){
                        foreach ($categories as $key => $value) {
                            # code..
                            GovernmentServiceCategory::create([
                                'government_service_id' => $service->id,
                                'government_category_id' => $value,
                            ]);
                        }
                    }

                    //operating hours for Monday
                    if(isset($request->monday)) {
                        $mondayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 1,
                            'opening_hour' =>  $this->convertMeridianTime($request->monday_opening_hours),
                            'closing_hour'  =>  $this->convertMeridianTime($request->monday_closing_hours),
                        ]);

                    }else{

                        $mondayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 1,
                            'opening_hour' => null,
                            'closing_hour'  =>  null,
                        ]);
                    }

                    //operating hours for Tuesday
                    if(isset($request->tuesday)) {
                        $tuesdayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 2,
                            'opening_hour' =>  $this->convertMeridianTime($request->tuesday_opening_hours),
                            'closing_hour'  =>  $this->convertMeridianTime($request->tuesday_closing_hours),
                        ]);

                    }else{
                        $tuesdayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 2,
                            'opening_hour' =>  null,
                            'closing_hour'  =>  null,
                        ]);

                    }

                    //operating hours for Wednesday
                    if(isset($request->wednesday)) {
                        $wednesdayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 3,
                            'opening_hour' =>  $this->convertMeridianTime($request->wednesday_opening_hours),
                            'closing_hour'  =>  $this->convertMeridianTime($request->wednesday_closing_hours),
                        ]);

                    }else{
                        $wednesdayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 3,
                            'opening_hour' => null,
                            'closing_hour'  => null,
                        ]);
                    }

                    //operating hours for Thursday
                    if(isset($request->thursday)) {
                        $thursdayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 4,
                            'opening_hour' =>  $this->convertMeridianTime($request->thursday_opening_hours),
                            'closing_hour'  =>  $this->convertMeridianTime($request->thursday_closing_hours),
                        ]);

                    }else{
                        $thursdayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 4,
                            'opening_hour' => null,
                            'closing_hour'  => null,
                        ]);
                    }


                    //operating hours for Friday
                    if(isset($request->friday)) {
                        $fridayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 5,
                            'opening_hour' =>  $this->convertMeridianTime($request->friday_opening_hours),
                            'closing_hour'  =>  $this->convertMeridianTime($request->friday_closing_hours),
                        ]);

                    }else{
                        $fridayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 5,
                            'opening_hour' => null,
                            'closing_hour'  => null,
                        ]);
                    }

                    //operating hours for Saturday
                    if(isset($request->saturday)) {
                        $saturdayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 6,
                            'opening_hour' =>  $this->convertMeridianTime($request->saturday_opening_hours),
                            'closing_hour'  =>  $this->convertMeridianTime($request->saturday_closing_hours),
                        ]);

                    }else{
                        $saturdayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 6,
                            'opening_hour' => null,
                            'closing_hour'  => null,
                        ]);
                    }

                    //operating hours for Saturday
                    if(isset($request->sunday)) {
                        $sundayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 7,
                            'opening_hour' =>  $this->convertMeridianTime($request->sunday_opening_hours),
                            'closing_hour'  =>  $this->convertMeridianTime($request->sunday_closing_hours),
                        ]);

                    }else{
                        $sundayOperatingHours = GovernmentOperatingHours::create([
                            'government_service_id' =>  $service->id,
                            'day_of_the_week' => 7,
                            'opening_hour' => null,
                            'closing_hour'  => null,
                        ]);
                    }
                    if($service->save()){
                        return view('admin.governmentservices.index');
                    }
                }else{
                   return redirect()->back()->with('warning','Couldnt create service');
                }
            }
        }
    }



    public function updateDetails(Request $request, $id){
        try{

            $service = GovernmentService::find($id);

            if($service){

                $serviceData = [
                    'name' => $request->name,
                ];

                $service->update($serviceData);

                if($service->save()){
                    return response()->json(['message' => 'Service details successfully updated','status' => 'success' ],200);
                }else{
                    return response()->json(['message' => 'Something went wrong, coulnt update Service details please try again later',' status' => 'warning' ],400);
                }
            }else{
                return response()->json(['message' => 'Service details are the same, delete or edit minister',' status' => 'warning' ],404);

            }
        }
        catch(Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' =>'error'], 500);
        }
    }


    public function updateContactInformation(Request $request, $id){
        try{

            $contactInfor = GovernmentContactInformation::find($id);

            if($contactInfor){

                $contactInforData = [
                    'telephone' => $request->telephone,
                    'mail' => $request->mail,
                    'postal_address' => $request->postal_address,
                ];

                $contactInfor->update($contactInforData);

                if($contactInfor->save()){
                    return response()->json(['message' => 'Contact details updated','status' => 'success' ],200);
                }else{
                    return response()->json(['message' => 'Something went wrong, please try again later',' status' => 'warning' ],400);
                }
            }else{
                return response()->json(['message' => 'Contact couldnt updated',' status' => 'warning' ],404);

            }
        }
        catch(Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' =>'error'], 500);
        }
    }

    public function updateAddress(Request $request, $id){
        try{

            $address = GovernmentServiceAddress::find($id);

            if($address){

                $addressData = [
                    'building_name' => $request->building_name,
                    'plot_number' => $request->plot_number,
                    'location_id' => $request->location_id,
                    'office_number' => $request->office_number,
                ];

                $address->update($addressData);

                if($address->save()){
                    return response()->json(['message' => 'Address details updated','status' => 'success' ],200);
                }else{
                    return response()->json(['message' => 'Something went wrong, please try again later',' status' => 'warning' ],400);
                }
            }else{
                return response()->json(['message' => 'Address couldnt get updated',' status' => 'warning' ],404);

            }
        }
        catch(Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' =>'error'], 500);
        }
    }


    public function updateCategory(Request $request, $id){
        try{
            $service = GovernmentService::find($id);

            if($service){
                // $serviceCategory->delete();
                $delete =  $service->governmentServiceCategory()->delete();

                $count = 0;
                $categories = $request->category;

                if($categories != null){
                    foreach ($categories as $key => $value) {
                        # code..
                        $count++;
                        $governmentServiceCategory = GovernmentServiceCategory::create([
                            'government_service_id' => $id,
                            'government_category_id' => $value,
                        ]);
                    }


                    if($governmentServiceCategory->save()){
                        return response()->json(['message' => 'Government service category updated','status' => 'success' ,'count'=> $count],200);
                    }else{
                        return response()->json(['message' => 'Something went wrong, please try again later',' status' => 'warning' ],400);
                    }
                }else{
                    return response()->json(['message' => 'Government service category updated','status' => 'success' ],200);
                }
            }else{
                return response()->json(['message' => 'Government service category not found, delete or edit minister',' status' => 'warning' ],404);

            }
        }
        catch(Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' =>'error'], 500);
        }
    }


    public function updateOperatingHours(Request $request, $id){
        try{

            $service = GovernmentService::find($id);

            if($service){
                $delete =  $service->governmentServiceOperatingHours()->delete();

                if($request->monday['on'] == 'true') {

                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 1,
                        'opening_hour' => $this->convertMeridianTime($request->monday['opening_hours']),
                        'closing_hour'  => $this->convertMeridianTime($request->monday['closing_hours']),
                    ]);
                }
                else{
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 1,
                        'opening_hour' => null,
                        'closing_hour'  => null,
                ]);}
                if($request->tuesday['on']== 'true') {

                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 2,
                        'opening_hour' => $this->convertMeridianTime($request->tuesday['opening_hours']),
                        'closing_hour'  => $this->convertMeridianTime($request->tuesday['closing_hours']),
                    ]);

                }else{
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 2,
                        'opening_hour' => null,
                        'closing_hour'  => null,
                    ]);
                }
                if($request->wednesday['on']== 'true') {

                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 3,
                        'opening_hour' => $this->convertMeridianTime($request->wednesday['opening_hours']),
                        'closing_hour'  => $this->convertMeridianTime($request->wednesday['closing_hours']),
                    ]);

                }else{
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 3,
                        'opening_hour' => null,
                        'closing_hour'  => null,
                    ]);
                }
                if($request->thursday['on']== 'true') {
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 4,
                        'opening_hour' => $this->convertMeridianTime($request->thursday['opening_hours']),
                        'closing_hour'  => $this->convertMeridianTime($request->thursday['closing_hours']),
                    ]);

                }else{
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 4,
                        'opening_hour' => null,
                        'closing_hour'  => null,
                    ]);
                }
                if($request->friday['on']== 'true') {
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 5,
                        'opening_hour' => $this->convertMeridianTime($request->friday['opening_hours']),
                        'closing_hour'  => $this->convertMeridianTime($request->friday['closing_hours']),
                    ]);

                }else{
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 5,
                        'opening_hour' => null,
                        'closing_hour'  => null,
                    ]);
                }
                if($request->saturday['on']== 'true') {
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 6,
                        'opening_hour' => $this->convertMeridianTime($request->saturday['opening_hours']),
                        'closing_hour'  => $this->convertMeridianTime($request->saturday['closing_hours']),
                    ]);

                }else{
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 6,
                        'opening_hour' => null,
                        'closing_hour'  => null,
                    ]);
                }
                if($request->sunday['on']== 'true') {
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 7,
                        'opening_hour' => $this->convertMeridianTime($request->sunday['opening_hours']),
                        'closing_hour'  => $this->convertMeridianTime($request->sunday['closing_hours']),
                    ]);

                }else{
                    $day = GovernmentOperatingHours::create([
                        'government_service_id' =>  $id,
                        'day_of_the_week' => 7,
                        'opening_hour' => null,
                        'closing_hour'  => null,
                    ]);
                    }
                if($day->save()){
                    DB::commit();
                    return response()->json(['message' => 'Operating hours updated','status' => 'success' ],200);
                }else{
                    return response()->json(['message' => 'Something went wrong, please try again later',' status' => 'warning' ],400);
                }

            }else{
                return response()->json(['message' => 'Couldnt update Operating',' status' => 'warning' ],404);

            }
        }
        catch(Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' =>'error'], 500);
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
            $service = GovernmentService::find($id);

            if($service->remove()){
                return response()->json(['message' => 'Ministry deleted','status' => 'success' ],200);
            }else{
                return response()->json(['message' => 'Something went wrong, please try again later',' status' => 'warning' ],400);
            }

       }catch(Exception $ex){
        return response()->json(['message' => $ex->getMessage(), 'status' => 'error' ],500);
       }
    }
}
