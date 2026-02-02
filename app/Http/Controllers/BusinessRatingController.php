<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BusinessRating;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use Yajra\DataTables\Facades\DataTables;

class BusinessRatingController extends Controller
{
    //
    public function store(Request $request)
    {
        //
        try {

            $validator = Validator(
                $request->all(),
                [
                    'first_name' => ['required', 'string', 'max:255',],
                    'rating' => ['required', 'integer', 'max:255',],
                    'email' => ['required', 'string', 'max:255',],
                    'text' => ['required', 'string', 'max:255',],
                ]
            );


            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Errors', 'errorBag' => $validator->errors()->getMessages(), 'status' => 'warning']);
            } else {

                $business = Business::where('uuid', '=', $request->encodedId)->first();
                if ($business) {

                    // user found
                    $businessRating = new BusinessRating();
                    $businessRating->business_id = $business->id;
                    $businessRating->first_name = $request->first_name;
                    $businessRating->rating = $request->rating;
                    $businessRating->email = $request->email;
                    $businessRating->text = $request->text;

                    if ($businessRating->save()) {
                        return response()->json(['message' => 'rating submitted', 'data' => $businessRating, 'status' => 'success']);
                    } else {
                        return response()->json(['message' => 'something went wrong, please try again.', 'status' => 'failure']);
                    }
                }
            }
        } catch (Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error']);
        }
    }

    public function displayBusinessReviews(Request $request)
    {
        try {
            //code...
            $business = Business::where('uuid', $request->uuid)->first();
            $reviews = BusinessRating::where('business_id', $business->id)->orderBy('id', 'desc')->take(5)->get();
            // return response()->json(['htmlOutput' => $business->businessRating],200);

            $output =  view('website.components._display_business_ratings', ['reviews' => $reviews])->render();

            return response()->json(['htmlOutput' => $output], 200);
        } catch (\Exception $ex) {
            //throw $th;
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 500);
        }
    }
}
