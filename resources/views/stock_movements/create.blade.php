@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">入出庫登録</h1>
                </div>

                <div class="card-body">

                  <div class="card-header ">
                    <div class="movement-item-summary">
                      <dl class="item-detail-list">
                        <dt>商品名</dt>
                        <dd>:　{{$item->name}}</dd>

                        <dt>現在の在庫数</dt>
                        <dd >:　{{$item->stock}}個</dd>
                      </dl>
                    </div>
                  </div>

                  <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="stock-movements-form-field">
                      <label for="item_code">区分 <span class="required-mark">＊</span></label>

                    </div>

                    <div class="stock-movements-form-field">
                      <label for="name">数量 <span class="required-mark">＊</span></label>
                        <span>個</span>
                    </div>

                     <div class="stock-movements-form-field">
                      <label for="category">メモ</label>

                       <span class="item-form-note">例：定期発注分、営業部へ　など</span>


                    </div>

                      <div class="create-button">
                      <a href="{{ route('items.index') }}" class="items-clear">キャンセル</a>
                      <button type="submit" class="items-create">登録する</button>
                    </div>

                  </form>
                </div>


    </div>
</div>
@endsection
