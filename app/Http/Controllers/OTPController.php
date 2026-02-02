<?php

namespace App\Http\Controllers;


use App\Models\OTP;
use App\Mail\AccountverificationcodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Services\Sms;
use Exception;

class OTPController extends Controller
{
    //

    public function generateOTPCode()
    {
        $code = mt_rand(1000, 9999);
        return $code;
    }

    public function requestOTP()
    {
    }

    public function validateOTP(Request $request)
    {
        try {
            $valid  = false;
            //code...
            $otpcode = $request->code;
            $sentTo = $request->sentTo;

            if (OTP::codeExits($otpcode) || OTP::sentToExists($sentTo)) {
                return $valid = true;
            }

            return $valid;
        } catch (\Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error']);
        }
    }

    public function resendOTPCode(Request $request)
    {
        try {
            $decodedOTPId = base64_decode($request->value);

            $otp =  OTP::find($decodedOTPId);

            if ($otp) {
                if (is_numeric($otp->sent_to)) {

                    $message = 'Your Botswana Services verification code is: ' . $otp->code;


                    $data = [
                        'user_id' => auth()->user()->id,
                        'cellphone' => $otp->sent_to,
                        'contents' => $message,
                    ];


                    $response = Sms::sendText($data);
                    return response()->json(['message' => 'OTP code resent to.' . $otp->sent_to, 'code_sent' => true, 'statusText' => 'success', 'timeoutValue' => $otp->expiration_time], 200);
                } elseif (filter_var($otp->sent_to, FILTER_VALIDATE_EMAIL)) {

                    $sendEmail = Mail::to($otp->sent_to)->send(new AccountverificationcodeMail($otp->code));
                    return response()->json(['message' => 'OTP code resent to.' . $otp->sent_to, 'code_sent' => true, 'statusText' => 'success', 'timeoutValue' => $otp->expiration_time], 200);
                }
            } else {
                return response()->json(['message' => 'Failed to resend OTP code,please try again.', 'code_sent' => false, 'statusText' => 'warning'], 400);
            }
        } catch (Exception $ex) {
            return  response()->json(['message' => $ex->getMessage(), 'statusText' => 'error'], 500);
        }
    }
}
