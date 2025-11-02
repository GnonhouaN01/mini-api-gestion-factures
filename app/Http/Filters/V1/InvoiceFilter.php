<?php

namespace App\Http\Filters\V1;

use App\Http\Filters\ApiFilter;
use Illuminate\Http\Request;

class InvoiceFilter extends ApiFilter{

    protected $safeParams = [
        'customerId' =>['eq','gt','lt'],
        'amount' =>['eq','gt','lt','gte','lte'],
        'status' =>['eq','ne'],
        'billedDate' =>['eq','gt','lt'],
        'paidDate' =>['eq','gt','lt'],
    ];

    protected $columnMap =[
        'billedDate' => 'billed_date',
        'paidDate' => 'paid_date',
        'customerId' => 'customer_id',
    ];

    protected $operatorMap =[
        'eq' => '=',
        'gt' => '>',
        'lt' => '<',
        'gte' => '>=',
        'lte' => '<=',
        'ne' => '!=',
    ];


}