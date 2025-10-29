<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateItemPercentageRequest;
use App\Services\ItemPercentageService;
use Illuminate\Http\Request;

class ItemPercentageController extends Controller
{
    protected $itemPercentageService;
    public function __construct(ItemPercentageService $itemPercentageService){
        $this->itemPercentageService = $itemPercentageService;
    }

    public function calculate(CalculateItemPercentageRequest $request){
        $items=$request->input('items');
        $data=$this->itemPercentageService->calculate($items);
        return response()->json($data);
    }
}
