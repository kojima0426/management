<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Models\Supplier;
use App\Http\Requests\StoreItemRequest;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        // 検索する商品名を受け取る
        $name = $request->query('name');
        // 商品コードの昇順に並べる
        $itemQuery = Item::orderBy('item_code', 'asc');


        // カテゴリの選択肢を取得
        $categories=Category::all();
        // 選んだカテゴリで絞り込む
        if ($request->filled('category')){
            $itemQuery->where('category_id', '=', $request->query('category'));
        }

        // 仕入先の選択肢を取得
        $suppliers=Supplier::all();
        // 選んだ仕入先で絞り込む
         if ($request->filled('supplier')){
            $itemQuery->where('supplier_id', '=', $request->query('supplier'));
        }


        // 商品名を含む商品に絞り込む
        if ($request->filled('name')) {
            $itemQuery->where('name', 'like', '%' . $name . '%');
        }

        // チェック時は在庫数が発注点以下の商品に絞り込む
        if ($request->query('low_stock') === '1') {
        $itemQuery->whereColumn('stock', '<=', 'reorder_point');
        }

        // 1ページ10件で取得し、ページリンクに検索条件を引き継ぐ
        $items = $itemQuery->paginate(10)->withQueryString();

        // 商品一覧画面にデータを渡す
        return view('items.index', ['items' => $items,'categories' => $categories,'suppliers'=>$suppliers]);
    }

    public function show(Item $item){

        $stockMovements=$item->stockMovements()->latest('created_at')->take(10)->get();
        return view('items.show',['item' => $item,'stockMovements'=>$stockMovements]);
    }

    public function create(){
        $categories=Category::all();
        $suppliers=Supplier::all();
        return view('items.create',['categories' => $categories,'suppliers'=>$suppliers]);
    }

     public function store(StoreItemRequest $request){
            $data=$request->validated();
            if($request->hasFile('image_path')){
                $image = $request->file('image_path');
                $path = $image->store('items', 'public');
                $data['image_path'] = $path;
            }

            $item=Item::create($data);
            return redirect()->route('items.index')->with('success', '商品が登録されました。');


     }
}
