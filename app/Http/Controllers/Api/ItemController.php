<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    public function index()
{
    $items = Item::whereColumn('stock', '<=', 'reorder_point')->get();
    return response()->json(['data' => $items]);
}
}
