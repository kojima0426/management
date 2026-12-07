@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">商品詳細</h1>
                    <div class="items-button item-detail-actions">
                        <button type="button" class="items-create">編集</button>
                        <a href="{{ route('items.index') }}" class="items-clear">一覧へ戻る</a>
                    </div>
                </div>

                <div class="card-body">

                  <div class="item-detail">
                    <div class="item-image">
                      no image
                    </div>

                    <div class="item-info">
                    <dl class="item-detail-list">
                      <dt>商品コード</dt>
                      <dd>:　{{$item->item_code}}</dd>

                      <dt>商品名</dt>
                      <dd>:　{{$item->name}}</dd>

                      <dt>カテゴリ</dt>
                      <dd>:　{{$item->category->name}}</dd>

                      <dt>仕入先</dt>
                      <dd>:　{{$item->supplier->name}}</dd>

                      <dt>単価</dt>
                      <dd>:　{{$item->price}}</dd>

                      <dt>在庫数</dt>
                      <dd @class(['stock-warning' => $item->stock <= $item->reorder_point])>:　{{$item->stock}}個
                        @if($item->stock <= $item->reorder_point)
                        <span>⚠ 要発注 (発注点:{{$item->reorder_point}}個)</span>
                        @endif
                      </dd>

                      <dt>説明</dt>
                      <dd>:　{{$item->text}}</dd>
                    </dl>
                    </div>

                  </div>
                  <div class="item-stock-movement">
                      <button type="button" class="item-stock-movement-button">入庫・出庫を登録する</button>
                  </div>

                  <div class="stock-movement-list">
                     <h2 class="stock-movement-heading">この商品の入出庫履歴</h2>
                     <span class="stock-movement-note">(新しい順・最新10件)</span>
                  </div>
                </div>


    </div>
</div>
@endsection
