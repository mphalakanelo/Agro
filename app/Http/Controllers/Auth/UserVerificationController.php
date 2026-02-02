<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\AccountverificationcodeMail;
use App\Models\Admin\SmsLogs;
use App\Models\OTP;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Support\Facades\Mail;
use App\Services\Sms;
use Carbon\Carbon;

class UserVerificationController extends Controller
{
    //

    public function index()
    {

        //TODO if account already verified do not show this
        $token =  Str::random(60);
        return redirect()->route('verify.showRequestOTPPage', $token);
    }

    public function showRequestOTPPage($token)
    {
        return view('auth.verification.request_otp');
    }

    public function requestOTPCode(Request $request)
    {
        try {
            //code...

            $sendTo = $request->send_to;
            //return $sendTo;
            $otpCode = $this->generateOTPCode();
            $token =  Str::random(60);

            switch ($sendTo) {
                case $sendTo === auth()->user()->email:
                    # code...
                    $otp = new OTP();
                    $otp->user_id = auth()->user()->id;
                    $otp->sent_to = $sendTo;
                    $otp->code = $otpCode;
                    $otp->status = 1;
                    $otp->expiration_time = 3600;

                    if ($otp->save()) {
                        $userIdEncoded = base64_encode(auth()->user()->id);
                        $otpIdEncoded = base64_encode($otp->id);

                        $sendEmail = Mail::to($sendTo)->send(new AccountverificationcodeMail($otp->code));
                        return redirect()->route('verify.pin', [$userIdEncoded, $otpIdEncoded])->with('success', 'Verification code sent to ' . $sendTo);
                    } else {
                        return redirect()->back()->with('warning', 'Something went wrong, please try again later');
                    }
                    break;
                case $sendTo === auth()->user()->cellphone:
                    # code...
                    $otp = new OTP();
                    $otp->user_id = auth()->user()->id;
                    $otp->sent_to = $sendTo;
                    $otp->code = $otpCode;
                    $otp->status = 1;
                    $otp->expiration_time = 3600;

                    if ($otp->save()) {

                        $userIdEncoded = base64_encode(auth()->user()->id);
                        $otpIdEncoded = base64_encode($otp->id);
                        $message = 'Your Botswana Services verification code is: ' . $otp->code;


                        $data = [
                            'user_id' => auth()->user()->id,
                            'cellphone' => $sendTo,
                            'contents' => $message,
                        ];

                        $response = Sms::sendText($data);

                        return redirect()->route('verify.pin', [$userIdEncoded, $otpIdEncoded])->with('success', 'Verificationn code sent to ' . $sendTo);
                    } else {
                        return redirect()->back()->with('warning', 'Something went wrong, please try again later');
                    }
                    break;

                default:
                    # code...
                    return redirect()->back()->with('error', 'Something went wrong, please try again later');
                    break;
            }
        } catch (Exception $ex) {
            //throw $th;
            return redirect()->back()->with('error', $ex->getMessage(), 500);
        }
    }

    public function generateOTPCode()
    {
        $code = mt_rand(1000, 9999);
        return $code;
    }

    public function verifyPin($userId, $otpId)
    {
        try {
            $openTime = Carbon::now()->addSeconds(120)->format('H:i:s');
            return view('auth.verification.confirm', compact('userId', 'otpId', 'openTime'));
        } catch (Exception $ex) {
            return redirect()->back()->with('error', $ex->getMessage(), 500);
        }
    }


    public function activateAccount(Request $request, $userId, $otpId, $openTime)
    {
        try {
            $decodedUserId = base64_decode($userId);
            $decodedOTPId = base64_decode($otpId);
            // return response()->json([ 'data' => $request->code],200);

            $currentOTP = OTP::find($decodedOTPId);

            $currentTime = Carbon::now()->format('H:i:s');

            if ($currentTime < $openTime) {

                if ($currentOTP->code == $request->code) {

                    $user = User::verifyAccount($decodedUserId);

                    $currentOTP->delete();
                    return response()->json(['message' => 'OTP code valid.', 'code_ok' => true, 'data' => $user, 'redirect' => route('business.registeredBusinesses'), 'statusText' => 'success'], 200);
                } else {
                    return response()->json(['message' => 'OTP code is invalid,try again.', 'code_ok' => false, 'statusText' => 'warning'], 404);
                }
            } else {
                return response()->json(['message' => 'OTP code has expired try resending otp', 'code_ok' => false, 'statusText' => 'warning'], 404);
            }
        } catch (Exception $ex) {
            return  response()->json(['message' => $ex->getMessage(), 'statusText' => 'error'], 500);
        }
    }
}
