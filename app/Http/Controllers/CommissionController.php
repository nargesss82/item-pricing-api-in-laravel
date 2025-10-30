<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommissionRequest;
use App\Services\CommissionService;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    protected $commissionService;
    public function __construct(CommissionService $commissionService){
        $this->commissionService = $commissionService;
    }
    public function index(){
        $commissions=$this->commissionService->getAllCommissions();
        return response()->json(['commissions'=>$commissions]);
    }

    public function store(StoreCommissionRequest $request){
        $role=$request->input('role');
        $user_id=$request->input('user_id');
        $commission_percentage=$request->input('commission_percentage');
        $data=['role'=>$role,'user_id'=>$user_id,'commission_percentage'=>$commission_percentage];
        $commission=$this->commissionService->createCommission($data);
        return response()->json(['commission'=>$commission],201);
    }
}
