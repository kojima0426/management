<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Http\Requests\StoreStockMovementRequest;

use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
     public function create(Item $item){
        return view('stock_movements.create',['item' => $item,]);
    }



    public function store(StoreStockMovementRequest $request,Item $item){
        $data=$request->validated();

        return DB::transaction(function () use ($item, $data,$request) {

        $currentItem=Item::lockForUpdate()->findOrFail($item->id);
        if ($data['quantity'] >$currentItem->stock && $data['type']==='out') {
                return redirect()->back()->withErrors(['quantity' => '数量が在庫数を超えています。'])->withInput();
                }

         if($data['type']==='in'){
            $currentItem->stock += $data['quantity'];
        }
        else {
            $currentItem->stock -= $data['quantity'];
        }
        $currentItem->save();
        $currentItem->stockMovements()->create(['type' => $data['type'],
            'quantity' => $data['quantity'],'note' => $data['note'] ?? null,'user_id' => $request->user()->id,
        ]);
        return redirect()->route('items.show',$currentItem->id)->with('success', '入出庫履歴が登録されました。');

    });
}
}
