<?php

namespace App\Models;

#use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class OTP extends Model
{
    #use HasFactory;

    protected $table ='o_t_p_s';

    protected $fillable = [ 'user_id','sent_to','code','status','expiration_time'];

    public function scopeCodeExits($query,int $code){
        return $query->where('code',$code)->exists();
    }

    public function scopeSentToExists($query,string $sentTo){
        return $query->where('sent_to',$sentTo)->exists();
    }

   public static function massDeleteUserOTPCodes($user_id){

      $otps = OTP::where('user_id',$user_id)->get();
      $deleteCount = 0 ;

      if($otps != null){
        foreach($otps as $otp){
            $deleteCount++;
            DB::table('o_t_p_s')->where('id',$otp->id)->delete();
        }
      }


      return ['message' => 'mass delete complete','data' => $deleteCount];
   }
}
