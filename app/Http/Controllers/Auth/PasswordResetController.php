<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Mail\AccountverificationcodeMail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\OTP;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Services\Sms;
use Carbon\Carbon;

class PasswordResetController extends Controller
{


    public function forgotPasswordForm()
    {
        return view('auth.passwords.email');
    }

    public function otpVerificationForm($otpIdEncoded, $userIdEncoded)
    {
        $openTime = Carbon::now()->addSeconds(120)->format('H:i:s');
        return view('auth.passwords.verifyotp', compact('otpIdEncoded', 'userIdEncoded', 'openTime'));
    }

    public function showPasswordResetForm($otpIdEncoded, $userIdEncoded)
    {

        return view('auth.passwords.reset', compact('otpIdEncoded', 'userIdEncoded'));
    }

    public function generateOTPCode()
    {
        $code = mt_rand(1000, 9999);
        return $code;
    }

    public function confirmUserAccount(Request $request)
    {

        try {

            $user = $this->checkUserExits($request->field);
            //return $userExists;

            if ($user) {
                //return $userExists;

                if (is_numeric($request->field)) {

                    //generate otp code
                    $sendTo = $request->field;
                    $otpCode = $this->generateOTPCode();
                    $token =  Str::random(60);

                    //store otp
                    $otp = new OTP();
                    $otp->sent_to = $sendTo;
                    $otp->code = $otpCode;
                    $otp->status = 1;
                    $otp->expiration_time = 3600;

                    if ($otp->save()) {
                        $otpIdEncoded = base64_encode($otp->id);
                        $userIdEncoded = base64_encode($user->id);
                        //return redirect()->route('showPasswordResetForm'[$otpIdEncoded])->with('success','OTP has been saved successfully.');
                        $message = 'Your Botswana Services verification code is: ' . $otp->code;


                        $data = [
                            'user_id' => $user->id,
                            'cellphone' => $sendTo,
                            'contents' => $message,
                        ];

                        $response = Sms::sendText($data);

                        //$sendEmail = Mail::to($sendTo)->send(new AccountverificationcodeMail($otp->code));
                        return redirect()->route('verifyOTP', [$otpIdEncoded, $userIdEncoded])->with('success', 'Verification code sent to ' . $sendTo);
                    } else {
                        return redirect()->back()->with('warning', 'Something went wrong, please try again later entry');
                    }
                } elseif (filter_var($request->field, FILTER_VALIDATE_EMAIL)) {
                    //generate otp code
                    $sendTo = $request->field;
                    $otpCode = $this->generateOTPCode();
                    $token =  Str::random(60);

                    //store otp
                    $otp = new OTP();
                    $otp->sent_to = $sendTo;
                    $otp->code = $otpCode;
                    $otp->status = 1;
                    $otp->expiration_time = 3600;

                    //return $otp;



                    if ($otp->save()) {
                        $otpIdEncoded = base64_encode($otp->id);
                        $userIdEncoded = base64_encode($user->id);
                        //return redirect()->route('showPasswordResetForm'[$otpIdEncoded])->with('success','OTP has been saved successfully.');

                        $sendEmail = Mail::to($sendTo)->send(new AccountverificationcodeMail($otp->code));
                        return redirect()->route('verifyOTP', [$otpIdEncoded, $userIdEncoded])->with('success', 'Verification code sent to ' . $sendTo);
                    } else {
                        return redirect()->back()->with('warning', 'Something went wrong, please try again later entry');
                    }
                }
                /* return redirect()->route('showPasswordResetForm',base64_encode($user->id)); */
                //return redirect()->route('showPasswordResetForm');
            } else {
                return redirect()->route('forgotPassword')->with(['warning' => 'Account does not exist.', ' status' => 'warning']);
            }
        } catch (Exception $ex) {
            return redirect()->route('forgotPassword')->with('error', $ex->getMessage());
        }
    }

    public function submitOTPCode(Request $request, $otpId, $user_id, $openTime)
    {
        try {
            $decodedOTPId = base64_decode($otpId);

            $currentOTP = OTP::find($decodedOTPId);

            $currentTime = Carbon::now()->format('H:i:s');

            if ($currentTime < $openTime) {
                if ($currentOTP->code == $request->otp) {

                    $otpIdEncoded = base64_encode($currentOTP->id);

                    return redirect()->route('showPasswordResetForm', [$otpIdEncoded, $user_id])->with('success', 'OTP Matched.');
                } else {
                    return redirect()->route('forgotPassword')->with('warning', 'incorrect OTP code, please try again');
                }
            } else {
                $currentOTP->delete();
                return redirect()->route('login')->with('warning', 'Otp expired, try again');
            }
        } catch (Exception $ex) {
            return redirect()->route('forgotPassword')->with('error', $ex->getMessage());
        }
    }

    public function ConfirmResetPassword(Request $request, $id, $user_id)
    {
        try {

            $validator = Validator(
                $request->all(),
                [
                    'password' => ['required', 'min:6', 'max:15', 'confirmed'],
                    'password_confirmation' => ['required', 'min:6', 'max:15'],
                ]
            );
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            } else {
                $decodedOTPId = base64_decode($id);

                //return response(['data'=>$user_id]);
                $decodeduserId = base64_decode($user_id);
                //return $this->user;

                $currentOTP = OTP::find($decodedOTPId);
                if ($currentOTP) {
                    //return $currentOTP;
                    $user = User::find($decodeduserId);
                    $user->password = Hash::make($request->password);

                    if ($user->save()) {
                        $currentOTP->delete();
                        return redirect()->route('login')->with('success', 'Pasword has been changed successfully.');
                    } else {
                        return redirect()->back()->with('warning', 'Something went wrong, please try again later entry');
                    }
                } else {
                    return redirect()->back()->with('warning', 'Something went wrong, please try again later entry');
                }
            }
        } catch (Exception $ex) {

            return redirect()->back()->with('error', $ex->getMessage());
        }
    }

    public function checkUserExits($field)
    {
        //return $field;
        $userExists = User::where('email', $field)->orWhere('cellphone', $field)->first();
        return $userExists;
    }
}
