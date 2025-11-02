<?php

namespace App\Http\Filters\V1;

use App\Http\Filters\ApiFilter;
use Illuminate\Http\Request;

class CustomerFilter extends ApiFilter{

    protected $safeParams = [
        'name' =>['eq'],
        'type' =>['eq'],
        'address' =>['eq'],
        'city' =>['eq'],
        'postCode' =>['eq','gt','lt'],
    ];

    protected $columnMap =[
        'postCode' => 'post_code'
    ];

    protected $operatorMap =[
        'eq' => '=',
        'gt' => '>',
        'lt' => '<',
    ];


}