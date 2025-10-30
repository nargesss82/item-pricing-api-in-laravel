<?php

namespace App\Services;

class ItemPercentageService
{
    protected ItemService $itemService;
    public function __construct(ItemService $itemService){
        $this->itemService = $itemService;
    }

    public function calculate(array $items,$commission):array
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
                $new_price=(int) round($item->price * (1+ ($percentage/100)+($commission/100)));
                $total_profit=$new_price - $item->price;
                $percentage_profit=($percentage/100)*$item->price;
                $commission_profit=($commission/100)*$item->price;


                //لایه ی چهارم خروجی
                $results[$item->id]['prices'][(string)$percentage]=[
                    'new_price'=>$new_price,
                    'total_profit'=>$total_profit,
                    'percentage_profit'=>$percentage_profit,
                    'commission_profit'=>$commission_profit
                ];
            }
        }
        return $results;
    }
}
