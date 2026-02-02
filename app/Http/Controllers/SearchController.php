<?php

namespace App\Http\Controllers;

use App\Models\Admin\Category;
use App\Models\Admin\DaysOfTheWeek;
use App\Models\Admin\Location;
use App\Models\Business;
use DateTime;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use ProtoneMedia\LaravelCrossEloquentSearch\Search;

class SearchController extends Controller
{

    /*
    **
    * Search Page
    */
    public function index(Request $request, $query = null)
    {
        try {
            //code...
            $locations = Location::get(['id', 'name'])->take(10);
            $categories = Category::withCount('business')->get(['id', 'name'])->take(80);

            if (is_string($query)) {

                $businessResults =  Search::add(Business::with(['categories']), 'name')
                    ->get("%{$query}%");


                $categorySearchResult = Search::add(Category::with(['business']), 'name')
                    ->paginate(20)
                    ->get("%{$query}%");

                $categorySearchResult->appends(['name' => $query]);

                $keyword = $query;

                return view('search_page', compact('locations', 'categories', 'businessResults', 'categorySearchResult', 'keyword'));
            } else {
                $name = $request->get('name');



                if (is_string($name)) {

                    $businessResults =  Search::add(Business::with(['categories']), 'name')
                        ->get("%{$name}%");

                    $categorySearchResult = Search::add(Category::with(['business']), 'name')
                        ->paginate(20)
                        ->get("%{$name}%");

                    $categorySearchResult->appends(['name' => $name]);

                    $keyword = $name;

                    return view('search_page', compact('locations', 'categories', 'businessResults', 'categorySearchResult', 'keyword'));

                    //
                } else {

                    $businessResults = Search::add(Business::with(['categories']), 'name')
                        ->orderByDesc('created_at')
                        ->paginate(50)
                        ->get();
                    $categorySearchResult = null;

                    return view('search_page', compact('locations', 'categories', 'businessResults', 'categorySearchResult'));
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            //return $ex->getMessage();
            return redirect()->back();
        }
    }






    /**
     * Function to change an opening hour to a more human readable version,
     * e.g., 09:00 to 9am or 13:30 to 1.30pm
     *
     * @param   String  $time  Time to format, in HH:MM format
     *
     * @return  String         Formatted time
     *
     */
    function format_hours($time)
    {
        $formatedTime = DateTime::createFromFormat('h:i s', $$time)->format('H:i A');
    }
    /**
     * list records in database and display  results
     *
     *
     */
    public function locationAutoCompleteData()
    {
        try {
            //$data = array();

            $data = Location::pluck('name')->toArray();

            return response()->json($data, 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 500);
        }
    }

    /**
     * list records in database and display  results
     *
     *
     */
    public function searchAutoCompleteData()
    {
        try {
            $mergeData = collect();

            $businesses = Business::pluck('name')->toArray();
            $categories = Category::pluck('name')->toArray();

            $mergedData = $mergeData->merge($businesses)->merge($categories);

            return response()->json($mergedData, 200);
        } catch (Exception $ex) {
            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 500);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function searchPage()
    {

        try {
            //code...
            $locations = Location::get(['id', 'name'])->take(10);
            return view('search_page', compact('locations'));
        } catch (\Exception $ex) {
            //throw $th;
            return redirect()->back();
        }
    }

    public function testSearch(Request $request)
    {

        try {
            if ($request->ajax()) {
                $output = null;

                $name = $request->get('name');

                $locationName = $request->get('location');


                if (is_string($name)) {
                    $dataStore = collect();
                    $begin = microtime(true);
                    $business =  Business::with(['branches']);
                    $category = Category::with(['business']);
                    $end = microtime(true) - $begin;

                    if (is_string($locationName)) {

                        $location = Location::where('name', 'LIKE', "%{$locationName}%")->first();

                        if ($location) {
                            $location_id = $location->id;
                            $business = $business->whereHas('branches', function ($query) use ($location_id) {
                                $query->where('location_id', $location_id);
                            })->where('name', 'LIKE', "%{$name}%");

                            $category = $category->where('name', 'LIKE', "%{$name}%")
                                ->with('business', function ($query) use ($location_id) {
                                    //$query->where('user_id','15');
                                    $query->whereHas('branches', function ($query) use ($location_id) {
                                        $query->where('location_id', $location_id);
                                    });
                                });
                        } else {
                            $business = $business->where('name', 'LIKE', "%{$name}%");
                            $category = $category->with(['business'])->where('name', 'LIKE', "%{$name}%");
                        }

                        //return response()->json(['htmlOutput' => $output,'data' => $category->first()],200);
                    } else {
                        $business = $business->where('name', 'LIKE', "%{$name}%");
                        $category = $category->with(['business'])->where('name', 'LIKE', "%{$name}%");
                    }
                    $businessesInCategory = $category->first();
                    $businessData =  $business->get();

                    if (!empty($businessesInCategory->business)) {
                        $dataStore = $dataStore->merge($businessData)->merge($businessesInCategory->business);
                    } else {
                        $dataStore = $dataStore->merge($business->get());
                    }

                    $resultCount = $dataStore->count();
                    // return response()->json(['htmlOutput' => $output,'data' => $dataStore],200);

                    if ($resultCount > 0) {
                        $output =  view('website.components._display_search_results', ['dataStore' => $dataStore])->render();
                        $resultTextOutput = view('website.components._display_search_result_text', ['resultCount' => $resultCount, 'end' => $end])->render();
                    } else {
                        $output =  view('website.components._no_results_found')->render();
                        $resultCount = 0;
                        $resultTextOutput = '';
                    }

                    return response()->json(['htmlOutput' => $output, 'data' => $dataStore, 'resultTextOutput' => $resultTextOutput], 200);
                }
            }
        } catch (Exception $ex) {
            //throw $th      ;
            return response()->json(['message' => $ex->getMessage(), 'line' => $ex->getLine()], 500);
        }
    }
}
