<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class StockMovementController extends Controller
{
     public function create(Item $item){
        return view('stock_movements.create',['item' => $item,]);
    }
}
