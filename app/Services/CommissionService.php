<?php

namespace App\Services;

use App\Models\Commission;

class CommissionService
{
    protected Commission $commission;
    public function __construct(Commission $commission){
        $this->commission = $commission;
    }

    public function getAllCommissions(){
        $commissions=$this->commission->all();
        return $commissions;
    }

    public function createCommission($data){
        $commission=$this->commission->create([
            'role'=>$data['role']??null,
            'user_id'=>$data['user_id']??null,
            'commission_percentage'=>$data['commission_percentage']
        ]);
        return $commission;
    }

}
