<?php

namespace App\Models\Admin;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\SubCategory;
use App\Models\Business;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\User;
use Storage;

class Category extends Model
{
    use LogsActivity;

    protected static $logAttributes = ['name'];

    protected $table = 'categories';

    protected $fillable = [ 'user_id', 'name', 'image','status'];

    protected static $logName = 'Category';


    public function getDescriptionForEvent(string $eventName): string
    {
        return "A category has been {$eventName}";
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function subCategories(){
        return $this->hasMany(SubCategory::class);
    }

    public function business(){
        return $this->belongsToMany(Business::class,'business_categories');
    }

    public function businessCountGreaterThanTwo(){
        $result = $this->business()->count > 5;
        return $result;
    }




}
