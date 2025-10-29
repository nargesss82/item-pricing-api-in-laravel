<?php

namespace App\Services;

use App\Models\Percentage;

class PercentageService
{

    protected Percentage $percentage;
    public function __construct(Percentage $percentage){
        $this->percentage = $percentage;
    }

    public function getAllPercentages(){
        return $this->percentage->all();
    }

    public function  storePercentage(float|int $value){
        $percentage=$this->percentage->create(['percentage'=>round($value, 2)]);
        return $percentage;
    }
}
