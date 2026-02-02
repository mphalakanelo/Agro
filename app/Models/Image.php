<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    //use HasFactory;

    protected $table ='images';
    protected $fillable =['path','status', 'auth_by', 'size'];

     /* @array $appends */
     public $appends = ['url', 'uploaded_time','status', 'size_in_kb'];

     public function getUrlAttribute()
     {
         return Storage::disk('s3')->url($this->path);
     }
     public function getUploadedTimeAttribute()
     {
         return $this->created_at->diffForHumans();
     }
     public function user()
     {
         return $this->belongsTo(User::class, 'auth_by');
     }
     public function getSizeInKbAttribute()
     {
         return round($this->size / 1024, 2);
     }
     public static function boot()
     {
         parent::boot();
         static::creating(function ($image) {
             $image->auth_by = auth()->user()->id;
         });
     }

     public static function removeFileFromCloudStorage(string $path): bool
     {
        if(is_string($path)){
            if(Storage::disk('s3')->exists($path)){
                $deleteOnS3 = Storage::disk('s3')->delete($path);
                return true;
              }else{
                  return false;
              }
        }else{
            return true;
        }
     }
}
