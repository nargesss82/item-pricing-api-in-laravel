<?php

namespace App\Models;

use App\RoleEnum;
use Laravel\Passport\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = ['name','username','password','role'];



    public function getScope(){
        switch ($this->role) {
            case RoleEnum::ADMIN->value:
                return ['admin'];
            case RoleEnum::USER->value:
                return ['user'];
            default:
                return [];
        }
    }
}
