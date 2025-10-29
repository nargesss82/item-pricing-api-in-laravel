<?php

namespace App\Services;

class ItemPercentageService
{
    protected ItemService $itemService;
    public function __construct(ItemService $itemService){
        $this->itemService = $itemService;
    }

    public function calculate(array $items):array
    {
        $results=[];
        foreach ($items as $data){
            $item=$this->itemService->getItemById($data['item_id']);

            //لایه دوم خروجی
            $results[$item->id]=[
                'item_name'=>$item->item_name,
                'original_price'=>$item->price,
                'prices'=>[]
            ];

            foreach($data['percentages'] as $percentage){
                $new_price=(int) round($item->price * (1+ ($percentage/100)));
                $profit=$new_price - $item->price;

                //لایه ی چهارم خروجی
                $results[$item->id]['prices'][(string)$percentage]=[
                    'new_price'=>$new_price,
                    'profit'=>$profit
                ];
            }
        }

        return $results;
    }

}
