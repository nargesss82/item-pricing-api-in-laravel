<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    protected $fillable = ['role','user_id','commission_percentage'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function chooseCommission($user_id,$role){
        $commission=self::where('user_id',$user_id)->first();
        if($commission){
            return $commission->commission_percentage;
        }


        $commission=self::where('role',$role)->first();
        if($commission){
            return $commission->commission_percentage;
        }
        return 0;
    }
}
