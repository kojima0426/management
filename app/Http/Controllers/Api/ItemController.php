<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    public function index(Request $request)
{
    if($request->query('low_stock')==='1')
    {$items = Item::whereColumn('stock', '<=', 'reorder_point')->get();}
    else
    {$items = Item::all();}
    $data = [];
    foreach ($items as $item) {
        $data[] = [
        'id' => $item->id,
        'item_code' => $item->item_code,
        'category' => $item->category->name,
        'name' => $item->name,
        'stock' => $item->stock,
        'reorder_point' => $item->reorder_point,
        'is_low_stock' => $item->stock <= $item->reorder_point,
        ];
    }
    return response()->json(['data' => $data]);
}
}
