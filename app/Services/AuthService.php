<?php

namespace App\Services;

use App\Models\User;

class AuthService
{
    protected User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function login($username,$password){
        $user=$this->user::where('username',$username)->first();
        if(!$user){
            throw new \Exception('User not found');
        }
        if($user->password != $password){
            throw new \Exception('Wrong password');
        }
       // dd($user->getScope()); // 0 => 'admin' یا 'user' :array
        $token=$user->createToken('token',$user->getScope())->accessToken;
        return [
            'token'=>$token,
            'user'=>$user,
        ];
    }

}
