<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateItemPercentageRequest;
use App\Models\Commission;
use App\Services\ItemPercentageService;
use Illuminate\Http\Request;

class ItemPercentageController extends Controller
{
    protected $itemPercentageService;
    protected Commission $commission;
    public function __construct(ItemPercentageService $itemPercentageService, Commission $commission){
        $this->itemPercentageService = $itemPercentageService;
        $this->commission = $commission;
    }

    public function calculateItems(CalculateItemPercentageRequest $request){
        $token_data=$this->tokenData($request);
        $commission=$this->commission->chooseCommission($token_data['user_id'],$token_data['scope']);
        $result=$this->calculate($request, $commission);
        return response()->json($result);
    }

    public function tokenData(CalculateItemPercentageRequest $request){
        $scope =$request->user()->token()->scopes;
        $user = $request->user();
        $user_id = $user->id;
        $data=['scope'=>$scope[0],'user_id'=>$user_id];
        return $data;
    }

    public function calculate(CalculateItemPercentageRequest $request,$commission){
        $items=$request->input('items');
        $data=$this->itemPercentageService->calculate($items,$commission);
        return $data;
    }
}
