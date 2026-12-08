@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">商品登録</h1>
                </div>

                <div class="card-body">
                  <form>
                    <div class="item-form-field">
                      <label for="item_code">商品コード</label>
                      <input type="text" id="item_code" name="item_code">
                    </div>

                    <div class="item-form-field">
                      <label for="name">商品名</label>
                      <input type="text" id="name" name="name">
                    </div>

                     <div class="item-form-field">
                      <label for="category">カテゴリ</label>
                      <select id="category" name="category">
                       <option value="">選択してください</option>
                      </select>
                    </div>

                    <div class="item-form-field">
                      <label for="supplier">仕入先</label>
                       <select id="supplier" name="supplier">
                        <option value="">選択してください</option>
                       </select>
                    </div>

                    <div class="item-form-field">
                      <label for="price">単価</label>
                      <div class="item-input-unit">
                        <input type="text" id="price" name="price">
                        <span>円</span>
                      </div>
                    </div>

                    <div class="item-form-field">
                      <label for="reorder_point">発注点</label>
                      <div class="item-input-unit">
                        <input type="text" id="reorder_point" name="reorder_point">
                        <span>個</span>
                      </div>
                    </div>

                    <div class="item-form-field">
                      <label for="description">説明</label>
                      <textarea id="description" name="description"></textarea>
                    </div>

                    <div class="item-form-field">
                      <label for="image_path">商品画像</label>
                      <input type="file" id="image_path" name="image_path">
                    </div>

                    <div class="create-button">
                      <a href="{{ route('items.index') }}" class="items-clear">キャンセル</a>
                      <button type="button" class="items-create">登録する</button>
                    </div>

                  </form>


                </div>

    </div>
</div>
@endsection
