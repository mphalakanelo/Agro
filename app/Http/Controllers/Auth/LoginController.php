<?php

namespace App\Http\Controllers\Auth;

use App\Events\FailedLoginAttempt;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\LoginLogs;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;
    /* use ThrottlesLogins;
 */
    /**
     * Auth guard
     *
     * @var
     */
    protected $auth;

    /**
     * lockoutTime
     *
     * @var
     */
    protected $lockoutTime;
    /**
     * maxLoginAttempts
     *
     * @var
     */
    protected $maxLoginAttempts;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
    // protected $maxAttempts = 1; // Default is 5
    //protected $decayMinutes = 1; // Default is 1

    /**
     * Create a new controller instance.
     * @param Guard $auth
     * @return void
     */
    public function __construct(Guard $auth)
    {
        $this->middleware('guest')->except('logout');
        $this->auth = $auth;
        $this->lockoutTime  = 1;    //lockout for 1 minute (value is in minutes)
        $this->maxLoginAttempts = 3;    //lockout after 5 attempts
    }

    protected function validator(array $data)
    {
        $messages = [
            'field.required' => 'provide your email or cellphone',
            'field.max' => 'email or cellphone should be less than 200 characters.',
            'captcha.required' => 'captcha code is required.',
            'captcha.captcha' => 'captcha code is invalid.'
        ];
        return Validator::make($data, [
            'field' => ['required', 'max:200'],
            'password' => ['required', 'string', 'min:6'],
            'captcha' => ['required', 'captcha']
        ], $messages);
    }

    /**
     * Determine if the user has too many failed login attempts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function hasTooManyLoginAttempts(Request $request)
    {
        return $this->limiter()->tooManyAttempts(
            $this->throttleKey($request),
            $this->maxLoginAttempts,
            $this->lockoutTime
        );
        // event(new FailedLoginAttempt($request->field, $ip_address));

    }

    /**
     * Get the needed authorization credentials from the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */

    protected function credentials(Request $request)
    {
        if (is_numeric($request->get('field'))) {
            return ['cellphone' => $request->get('field'), 'password' => $request->get('field')];
        }

        return $request->only($this->username(), 'password');
    }

    public function validateLogInByCellphone(array $data)
    {

        $cellphoneVariable = array('cellphone' => $data['cellphone']);
        $messages = [
            'cellphone.regex' => 'Please provide a Botswana Phone Number.',
        ];
        return Validator::make($cellphoneVariable, [
            'cellphone' => ['required', 'min:6', 'regex:/^[7][0-9]{7}$/'],
        ], $messages);
    }

    public function validateLogInByEmail(array $data)
    {
        $email = $data['email'];
        $emailVariable = array('email' => $email);
        return Validator::make($emailVariable, [
            'email' => ['required', 'string', 'email', 'max:200'],
        ]);
    }

    public function login(Request $request)
    {
        //try {

        //code...
        $ip_address = $request->ip();

        $this->validator($request->all())->validate();

        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if (is_numeric($request->get('field'))) {
            //
            $data = [
                'cellphone' => $request->field,
                'password' => $request->password
            ];

            $this->validateLogInByCellphone($data)->validate();

            if (Auth::attempt(['cellphone' => $request->field, 'password' => $request->password])) {
                if (auth()->user()->hasAnyRole(['super-admin', 'admin', 'agent'])) {
                    $user = Auth::user();

                    event(new LoginLogs($request->field, $user, $ip_address));
                    $this->clearLoginAttempts($request);
                    return redirect()->route('dashboard');
                } else {
                    $user = Auth::user();

                    event(new LoginLogs($request->field, $user, $ip_address));
                    $this->clearLoginAttempts($request);
                    return redirect()->route('business.registeredBusinesses');
                }
            } else {
                $this->incrementLoginAttempts($request);
                // calling the failed loging attempt event
                event(new FailedLoginAttempt($request->field, $ip_address));

                return redirect()->back()->with('warning', 'Login credentials not correct');
            }
        } elseif (filter_var($request->field, FILTER_VALIDATE_EMAIL)) {

            $data = [
                'email' => $request->field,
                'password' => $request->password
            ];
            $this->validateLogInByEmail($data)->validate();

            if (Auth::attempt(['email' => $request->field, 'password' => $request->password])) {
                if (auth()->user()->hasAnyRole(['super-admin', 'admin', 'agent'])) {
                    $user = Auth::user();

                    event(new LoginLogs($request->field, $user, $ip_address));
                    $this->clearLoginAttempts($request);
                    return redirect()->route('dashboard');
                } else {
                    $user = Auth::user();

                    event(new LoginLogs($request->field, $user, $ip_address));
                    $this->clearLoginAttempts($request);
                    return redirect()->route('business.registeredBusinesses');
                }
            } else {
                $this->incrementLoginAttempts($request);

                // calling the failed loging attempt event
                event(new FailedLoginAttempt($request->field, $ip_address));


                return redirect()->back()->with('warning', 'Login credentials not correct');
            }
        }
        //return ['email' => $request->get('field'), 'password'=>$request->get('password')];
        $this->incrementLoginAttempts($request);

        return redirect()->back()->with('warning', 'Login credentials not correct');
    }
}
