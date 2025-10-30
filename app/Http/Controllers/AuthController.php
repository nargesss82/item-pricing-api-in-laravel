<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $authService;
    public function __construct(AuthService $authService){
        $this->authService = $authService;
    }
    public function login(Request $request){
        $username=$request->input('username');
        $password=$request->input('password');
        $user=$this->authService->login($username,$password);
        return $user;
    }
}
