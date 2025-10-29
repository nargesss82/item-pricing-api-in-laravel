<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Services\ItemService;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    protected $itemService;
    public function __construct(ItemService $itemService){
        $this->itemService = $itemService;
    }

    public function index(){
        $items=$this->itemService->getAllItems();
        return response()->json(['items' => $items]);

    }
    public function store(StoreItemRequest $request){
        $item_name=$request->input('item_name');
        $price=$request->input('price');
        $item=$this->itemService->storeItem($item_name,$price);
        return response()->json(['item' => $item],201);
    }
}
