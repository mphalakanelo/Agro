<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin\SmsLogs;
use Illuminate\Auth\Events\Registered;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use infobip\api\model\sms\mt\logs\SMSLog;


class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    protected function register(Request $request)
    {

        $this->validator($request->all())->validate();

        event(new Registered($user = $this->create($request->all())));

        return redirect($this->redirectPath())->with('message', 'Your message');
    }

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'field' => ['required', 'max:200'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'min:6'],
        ]);
    }

    public function validateCreateFromCellphone(array $data)
    {
        $field = $data['field'];
        $cellphoneVariable = array('cellphone' => $field);
        $messages = [
            'cellphone.regex' => 'Please provide a Botswana Phone Number.',
            'cellphone.unique' => 'There is already an account with this Phone Number',
            'captcha.required' => 'captcha code is required.',
            'captcha.captcha' => 'captcha code is invalid.'
        ];
        return Validator::make($cellphoneVariable, [
            'cellphone' => ['required', 'min:6', 'regex:/^[7][0-9]{7}$/', 'unique:users'],
            'captcha' => ['required', 'captcha']

        ], $messages);
    }

    public function validateCreateFromEmail(array $data)
    {
        $field = $data['field'];
        $emailVariable = array('email' => $field);
        return Validator::make($emailVariable, [
            'email' => ['required', 'string', 'email', 'max:200', 'unique:users'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {

        if (is_numeric($data['field'])) {

            $this->validateCreateFromCellphone($data)->validate();

            $user = User::createFromCellphone($data);

            if ($user) {
                UserProfile::create([
                    'user_id' => $user->id,
                ]);
                $user->assignRole('user');
                $smsResponse = User::sendWelcomeTextMessage($user->id, $user->cellphone);
            }
            return $user;
        } else if (filter_var($data['field'], FILTER_VALIDATE_EMAIL)) {
            $this->validateCreateFromEmail($data)->validate();


            $user = User::createFromEmail($data);

            if ($user) {
                UserProfile::create([
                    'user_id' => $user->id,
                ]);
                $user->assignRole('user');
                User::sendWelcomeEmail($user->email);
            }


            return $user;
        }
    }
}
