<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Admin\Category;
use App\Models\Admin\DaysOfTheWeek;
use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\BusinessOperatingHours;
use App\Models\PageViews;
use App\Models\BusinessRating;
use Exception;
use Carbon\Carbon;
use DateTime;
use Spatie\OpeningHours\OpeningHours;
use Alexpechkarev\GoogleGeocoder;
use App\Models\Admin\GovernmentMinistry;
use App\Models\Admin\EnquiryType;
use App\Models\Admin\Location;
use App\Models\User;
use App\Models\Promotions;


class BotswanaServicesController extends Controller
{
    //

    //TODO  a function to show the landing page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function landingPage()
    {

        $businesses = Business::with(['branches', 'categories'])->orderBy('id', 'desc')->take(9)->get();
        $categories = Category::withCount('business')->get(['id', 'name'])->take(9);

        return view('welcome', compact('businesses', 'categories'));
    }


    //TODO  a function to show the team page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function ourTeamPage()
    {
        return view('team');
    }

    //TODO  a function to show the landing page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function termsOfUsePage()
    {
        return view('terms_of_use');
    }

    //TODO  a function to show the landing page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function contactPage()
    {
        $enquirytype = EnquiryType::all();

        return view('contact', compact('enquirytype'));
    }

    public function promotionsPage()
    {
        try {

<<<<<<< HEAD
        try{

            $promotions = DB::select('SELECT name,validity,business_id,image FROM businesses, promotions WHERE
=======
            $promotions = DB::select('SELECT name,validity,business_id,image, promotions.created_at FROM businesses, promotions WHERE
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
            promotions.business_id = businesses.id');

            return view('promotions', compact('promotions'));
        } catch (Exception $ex) {
            return response()->json(['error', $ex->getMessage()], 500);
        }
<<<<<<< HEAD

=======
>>>>>>> e59c88cf473f73b601ffda9a1c5e7de8d441fb0d
    }


    //
    /**
     * A function to show the pricing and palns
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function pricingPage()
    {
        return view('pricing_page');
    }

    //
    /**
     * A function to show the pricing and palns
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function advertSpacePage()
    {
        return view('advert_space_pricing_page');
    }

    //TODO  a function to show the landing page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function categoriesPage()
    {
        try {
            $categories = Category::withCount('business')->orderBy('name')->get(['id', 'name']);

            $grouped = $categories->groupBy(function ($categories) {
                return substr($categories->name, 0, 1);
            });

            $letters = $grouped->keys();

            return view('categories', ['grouped' => $grouped], ['categories' => $categories]);
        } catch (Exception $ex) {
            return redirect()->back();
        }
    }


    public function ministries()
    {
        try {
            $ministry = GovernmentMinistry::with('minister', 'contactDetails')->get();

            return view('ministries', compact('ministry'));
        } catch (Exception $ex) {
            return response()->json(['error', $ex->getMessage()], 500);
        }
    }

    //TODO  a function to show the landing page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function aboutUsPage()
    {
        return view('about_us');
    }

    //TODO  a function to show the landing page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function privacyPolicyPage()
    {
        return view('privacy_policy');
    }

    //TODO  a function to show the landing page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function frequentlyAskedQuestionsPage()
    {
        return view('f_a_q');
    }

    //TODO  a function to show the landing page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function ourpracticeguidePage()
    {
        return view('our_practice_guide');
    }

    //TODO  a function to show the landing page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function websitecompliencestudyPage()
    {
        return view('complience_study');
    }

    //TODO  a function to show the landing page
    /**
     * TODO a function to view the business
     * @method [GET]
     * @return \Illuminate\Http\Response
     */
    public function covidmessagePage()
    {
        return view('covid_message');
    }

    /**
     * TODO application search
     * @method [POST]
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search()
    {
        try {
        } catch (Exception $ex) {
            return response()->json(['error', $ex->getMessage()], 500);
        }
    }

    /**
     * TODO application search
     * @method [POST]
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function applicationCategories()
    {
        try {

            $categories = Category::orderBy('name', 'asc')->get();
            return view('categories');
        } catch (Exception $ex) {
            return response()->json(['error', $ex->getMessage()], 500);
        }
    }

    /**
     * TODO a function to view the business
     * @method [GET]
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function showBusinessPage($uuid)
    {
        try {
            //code...
            $business = Business::with(['branches', 'categories', 'contacts', 'postalAddress', 'operatingHours', 'pageView'])->where('uuid', $uuid)->first();
            $businessOpen = $business->businessIsOpen();

            if ($sock = @fsockopen('www.google.com', 80)) {
                $business = Business::with(['branches', 'categories', 'contacts', 'postalAddress', 'operatingHours', 'pageView'])->where('uuid', $uuid)->first();
                /* return $business; */

                if ($business) {
                    //return $business->businessIsOpen();

                    $pageView = new PageViews();
                    $pageView->business_id = $business->id;
                    $pageView->ip_address = request()->ip();
                    $pageView->date_viewed = Carbon::now(); // get the actual date
                    $pageView->url = request()->url();
                    $pageView->save();

                    $businessOpen = $business->businessIsOpen();

                    $businessAddress = $business->branches;

                    $data = json_decode($businessAddress, true);

                    if (empty($data)) {

                        $location = 'Gaborone';
                        $country = 'Botswana';

                        $param = array("address" => ($location . $country));
                        $response = \Geocoder::geocode('json', $param);


                        $decodedResponse = json_decode($response);
                        $lat = $decodedResponse->results[0]->geometry->location->lat;
                        $lng = $decodedResponse->results[0]->geometry->location->lng;


                        return view('show_business', ['business' => $business, 'businessOpen' => $businessOpen, 'lat' => $lat, 'lng' => $lng]);
                    } else {

                        foreach ($businessAddress as $branch) {
                            $plot_number = $branch->plot_number;
                            $streetname = $branch->street_name;
                            $location = $branch->location->name;
                            $country = 'Botswana';
                        }

                        $param = array("address" => ($plot_number . $streetname . $location . $country));
                        $response = \Geocoder::geocode('json', $param);


                        $decodedResponse = json_decode($response);
                        $lat = $decodedResponse->results[0]->geometry->location->lat;
                        $lng = $decodedResponse->results[0]->geometry->location->lng;


                        return view('show_business', ['business' => $business, 'businessOpen' => $businessOpen, 'lat' => $lat, 'lng' => $lng]);
                    }
                }
            } else {
                $lat = -24.846565;
                $lng = 25.926881;
                return view('show_business', ['business' => $business, 'businessOpen' => $businessOpen, 'lat' => $lat, 'lng' => $lng]);
            }
        } catch (\Exception $ex) {
            //throw $th;
            //return redirect()->back();
            return ['message' => $ex->getMessage(), 'line' => $ex->getLine()];
        }
    }

    public function GooglePlacesViewPlace($name)
    {
        return view('website.google_places_view_business', compact('name'));
    }
}
