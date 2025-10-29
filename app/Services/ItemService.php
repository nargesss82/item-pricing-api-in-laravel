<?php

namespace App\Services;

use App\Models\Item;

class ItemService
{
    protected Item $item;
    public function __construct(Item $item){
        $this->item = $item;
    }

    public function getAllItems(){
        return $this->item->all();
    }
    public function getItemById($id){
        $item=$this->item->findOrFail($id);
        return $item;
    }

    public function storeItem(string $item_name,int $price){        //9*10^18
        $item=$this->item->create(['item_name'=>$item_name,'price'=>$price]);
        return $item;
    }

}
