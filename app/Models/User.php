<?php

namespace App\Models;


use App\Mail\WelcomeuserMail;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\UserProfile;
use App\Models\Business;
use App\Models\Admin\Support\CaseType;
use App\Models\Admin\Support\CaseMessage;
use App\Models\Admin\Support\Agent\AgentCaseList;
use App\Models\Admin\Support\SupportCase;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Services\Sms;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\AdminNotification;
class User extends Authenticatable
{
    use LogsActivity, Notifiable, HasRoles;

    protected static $ignoreChangedAttributes = ['password', 'updated_at'];

    protected static $logName = 'User';

    public function routeNotificationForSns($notification)
    {
        return '+267'.$this->cellphone;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
    */

    protected $fillable = [
        'email',
        'cellphone',
        'password',
        'status',
        'verified',
        'last_login_time',
    ];

    protected static $logAttributes = ['email','status','verified'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The event map for the model.
     *
     * @var array
     */
   /* protected $dispatchesEvents = [
        'created' => UserRegistered::class,
        //'deleted' => UserDeleted::class,
    ];*/

    public function getDescriptionForEvent(string $eventName): string
    {
        return "A user has been {$eventName}";
    }

    /**
     * Get all of the businesses for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function business() : HasMany {

        return $this->hasMany(Business::class);
    }

       /**
     * Get all of the caseTypes for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function caseType() : HasMany
    {
        return $this->hasMany(CaseType::class);
    }

    /**
     * Get all of the casePriority for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function casePriority() : HasMany
    {
        return $this->hasMany(CasePriority::class)->latest();
    }

    /**
     * Get all of the caseStatus for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function caseStatus() : HasMany
    {
        return $this->hasMany(caseStatus::class)->latest();
    }

    /**
     * Get all of the agentCaseList for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function agentCaseList() : HasMany
    {
        return $this->hasMany(SupportCase::class)->latest();
    }


    /**
     * Get all of the caseMessages for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function caseMessage() : HasMany
    {
        return $this->hasMany(CaseMessage::class)->latest();
    }


    /**
     * Get all of the supportCases for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function supportCase() : HasMany
    {
        return $this->hasMany(SupportCase::class)->latest();
    }


    /**
     * Get the profile for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function profile() : HasOne
    {
        return $this->hasOne(UserProfile::class)->select('id','user_id','profile_picture','firstname','lastname','nationality','date_of_birth','gender');

    }

    //promotions
    public function promotions()
    {
        return $this->hasMany(Promotions::class, 'promotions_id');
    }

    public function adminNotification()
    {
        return $this->hasMany(AdminNotification::class);
    }

    public function images()
    {
        return $this->hasMany(Image::class, 'auth_by')->latest();
    }

    /**
     * Get the kycdocuments for the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function kycdocuments() : HasOne
    {
        return $this->hasOne(KYCDocuments::class);
    }


     public function checkifUserKycExists(){

        if($this->kycdocuments)
            return true;
        else
            return false;
     }


    /**
     * Changes the verified column of the User from 0 to 1, which means they are verified.
     * @param int $id
     * @return user
     */

    public function scopeVerifyAccount($query,$id) : Model {

        $record = $query->find($id);
        $data = [
            'verified' => 1
        ];
        $record->update($data);
        return $record;
    }

    /**
     * Creates a user using their email address.
     * @param array $attribues
     * @return Model
     */
    public static function createFromEmail(array $attribues) : Model {
        $user =  User::create([
            'uuid' => Str::uuid(),
            'email' => $attribues['field'],
            'password' => Hash::make($attribues['password']),
            'status' => 1,
            'verified' => 0,
            'last_login_time' => Carbon::now(),
        ]);

        return $user;
    }

    /**
     * Creates a user using their cellphone.
     * @param array $attribues
     * @return Model
     */
    public static function createFromCellphone(array $attribues) : Model {
        $user =  User::create([
            'uuid' => Str::uuid(),
            'cellphone' => $attribues['field'],
            'password' => Hash::make($attribues['password']),
            'status' => 1,
            'verified' => 0,
            'last_login_time' => Carbon::now(),
        ]);

        return $user;
    }

    public static function sendWelcomeEmail($email){
        $emailAddress = 'tumisangmogotsi@solidcareservices.com';
        $sendMail = Mail::to($emailAddress)->send(new WelcomeuserMail());

        // to do email logs
    }

    public static function sendWelcomeTextMessage($user_id,$cellphone){

        $text = 'Thank you for signing up for Botswana Services, for the next 3 months your business will be listed for free on our online business directory.';
        $to = $cellphone;

        $data = [
            'user_id' => $user_id,
            'cellphone' => $to,
            'contents' => $text,
        ];


       $response = Sms::sendText($data);

    }

    /**
     * function to check if cellphone already exists
     *
     * @param $cellphone
     *
     * @return array
     */
    public static function checkIfCellphoneExists($cellphone): array
    {
        $result = User::where('cellphone',$cellphone)->exists();

        if($result)
            return [ 'message' => 'Update with a new a cellphone number','value' => $result ];
        else
            return ['message' => 'Cellphone does not exist','value' => $result ];
    }

}
