@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">商品登録</h1>
                </div>

                <div class="card-body">
                  <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="item-form-field">
                      <label for="item_code">商品コード <span class="required-mark">＊</span></label>
                      <div class="item-field-content">
                        <div class="item-code-input">
                          <span>ITM-</span>
                          <input type="text" id="item_code" name="item_code" value="{{ \Illuminate\Support\Str::after(old('item_code', ''), 'ITM-') }}">
                        </div>
                        <span class="item-form-note">※ 登録後は変更できません</span>
                      </div>
                      @error('item_code')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="item-form-field">
                      <label for="name">商品名 <span class="required-mark">＊</span></label>
                      <div class="item-form-control">
                        <input type="text" id="name" name="name" value="{{ old('name') }}">
                        @error('name')
                          <p class="item-form-error">{{ $message }}</p>
                        @enderror
                      </div>
                    </div>

                     <div class="item-form-field">
                      <label for="category">カテゴリ <span class="required-mark">＊</span></label>
                      <select id="category" name="category_id">
                                <option value="">選択してください</option>
                                @foreach ($categories as $category)
                                <option value="{{$category->id}}" @selected(old('category_id') == $category->id)>{{$category->name}}</option>
                                @endforeach
                      </select>
                      @error('category_id')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="item-form-field">
                      <label for="supplier">仕入先 <span class="required-mark">＊</span></label>
                       <select id="supplier" name="supplier_id">
                                <option value="">選択してください</option>
                                @foreach ($suppliers as $supplier)
                                <option value="{{$supplier->id}}" @selected(old('supplier_id') == $supplier->id)>{{$supplier->name}}</option>
                                @endforeach
                       </select>
                      @error('supplier_id')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="item-form-field">
                      <label for="price">単価 <span class="required-mark">＊</span></label>
                      <div class="item-input-unit">
                        <input type="text" id="price" name="price" value="{{ old('price') }}">
                        <span>円</span>
                      </div>
                      @error('price')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="item-form-field">
                      <label for="reorder_point">発注点 <span class="required-mark">＊</span></label>
                      <div class="item-input-unit">
                        <input type="text" id="reorder_point" name="reorder_point" value="{{ old('reorder_point',10) }}">
                        <span>個</span>
                      </div>
                      @error('reorder_point')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="item-form-field">
                      <label for="description">説明</label>
                      <textarea id="description" name="description">{{ old('description') }}</textarea>
                      @error('description')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="item-form-field">
                      <label for="image_path">商品画像</label>
                      <div class="item-field-content">
                        <input type="file" id="image_path" name="image_path">
                        <span class="item-form-note">※ jpg・jpeg・png、2MBまで</span>
                      </div>
                      @error('image_path')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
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
