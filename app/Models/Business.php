<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Admin\Category;
use App\Models\Admin\SubCategory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\BusinessPostalAddress;
use App\Models\BusinessSocialMedia;
use App\Models\BusinessComplianceDocument;
use App\Models\User;
use App\Models\BusinessAddress;

class Business extends Model
{

    use LogsActivity;
    protected static $logAttributes = ['name'];

    //use HasFactory;
    protected $table = 'businesses';
    // code review 15-01-2021
    protected $fillable = ['user_id','assigned_agent_id','uuid','name','logo_url','description'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $with = ['branches'];

    protected static $logName = 'Business';

    public function getDescriptionForEvent(string $eventName): string
    {
        return "A business has been {$eventName}";
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function agent(){
        return $this->belongsTo(User::class, 'assigned_agent_id');
    }

    public function branches(){
        return $this->hasMany(BusinessAddress::class,'business_id');
    }

    //promotions
    public function promotions(){
        return $this->hasMany(Promotions::class,'promotions_id');
    }

    public function operatingHours(){
        return $this->hasMany(BusinessOperatingHours::class);
    }

    public function contacts()
    {
        return $this->hasOne(BusinessContact::class);
    }

    public function categories(){
        return $this->belongsToMany(Category::class,'business_categories')->withPivot('id');
    }

    public function subCategories(){
        return $this->belongsToMany(SubCategory::class,'business_sub_categories')->withPivot('id');
    }

    public function postalAddress(){
        return $this->hasOne(BusinessPostalAddress::class);
    }

    public function socialMedia(){
        return $this->hasOne(BusinessSocialMedia::class);
    }

    public function assignedAgent(){
         return $this->hasOne(Agent::class,'assigned_agent_id');
    }

    public function businessRating(){
        return $this->hasMany(BusinessRating::class);
    }

    public function averageRating(){
        return $this->businessRating()->avg('rating');
    }

    public function pageView(){
        return $this->hasMany(PageViews::class);
    }

    public function pageCount(){
        return $this->pageView()->count('business_id');
    }

    public function businessIsOpen(){

        $operatingHoursArray = $this->operatingHours->toArray();

        $businessOpen =  BusinessOperatingHours::businessIsOpen($operatingHoursArray);

        return $businessOpen;
    }

    public function whereBusinessInLocation($location_id){
        return $this->branches()->where('location_id',$location_id);
    }

    public function businessComplianceDocument(){
        return $this->hasOne(BusinessComplianceDocument::class);
    }

    public function complianceExists(): bool {
        if($this->businessComplianceDocument){
            return true;
        }else{
            return false;
        }
    }

    //promotions
    public function promotionExists(): bool {
        if($this->promotions){
            return true;
        }else{
            return false;
        }
    }

    public function getRelationsCount() : int {
        $count = $this->contacts()->count() + $this->categories()->count() +  $this->operatingHours()->count() + $this->socialMedia()->count() + $this->postalAddress()->count() + $this->businessComplianceDocument()->count() ;
        return $count;
    }
}
