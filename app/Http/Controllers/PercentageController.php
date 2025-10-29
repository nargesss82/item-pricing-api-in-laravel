<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePercentageRequest;
use App\Services\PercentageService;
use Illuminate\Http\Request;

class PercentageController extends Controller
{
    protected $percentageService;
    public function __construct(PercentageService $percentageService)
    {
        $this->percentageService = $percentageService;
    }

    public function index(){
        $percentages=$this->percentageService->getAllPercentages();
        return response()->json(['percentages' => $percentages]);
    }

    public function store(StorePercentageRequest $request){
        $data=$request->input('percentage');
        $percentage=$this->percentageService->storePercentage($data);
        return response()->json(['percentage' => $percentage],201);
    }
}
