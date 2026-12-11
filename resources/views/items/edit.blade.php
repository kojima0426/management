@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">商品編集</h1>
                </div>

                <div class="card-body">
                  <form action="{{ route('items.update',$item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="item-form-field">
                      <label for="item_code">商品コード <span class="required-mark">＊</span></label>
                      <div class="item-field-content">
                        <div class="item-code-input">
                          <span>ITM-</span>
                          <input readonly type="text" id="item_code" name="item_code" value="{{ \Illuminate\Support\Str::after($item->item_code, 'ITM-') }}">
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
                        <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}">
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
                                <option value="{{$category->id}}" @selected(old('category_id', $item->category_id) == $category->id)>{{$category->name}}</option>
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
                                <option value="{{$supplier->id}}" @selected(old('supplier_id', $item->supplier_id) == $supplier->id)>{{$supplier->name}}</option>
                                @endforeach
                       </select>
                      @error('supplier_id')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="item-form-field">
                      <label for="price">単価 <span class="required-mark">＊</span></label>
                      <div class="item-input-unit">
                        <input type="text" id="price" name="price" value="{{ old('price',$item->price) }}">
                        <span>円</span>
                      </div>
                      @error('price')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="item-form-field">
                      <label for="reorder_point">発注点 <span class="required-mark">＊</span></label>
                      <div class="item-input-unit">
                        <input type="text" id="reorder_point" name="reorder_point" value="{{ old('reorder_point',$item->reorder_point) }}">
                        <span>個</span>
                      </div>
                      @error('reorder_point')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="item-form-field">
                      <label for="description">説明</label>
                      <textarea id="description" name="description">{{ old('description',$item->description) }}</textarea>
                      @error('description')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="item-form-field">
                      <label for="image_path">商品画像</label>
                      <div class="item-form-control">
                        <div class="item-image item-edit-image">
                          @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}">
                          @else
                            <span>no image</span>
                          @endif
                        </div>
                        <div class="item-field-content">
                          <input type="file" id="image_path" name="image_path">
                          <span class="item-form-note">※ jpg・jpeg・png、2MBまで</span>
                        </div>
                        @if($item->image_path)
                          <div class="item-image-remove">
                            <input type="checkbox" id="remove_image" name="remove_image" value="1" @checked(old('remove_image') == '1')>
                            <label for="remove_image">現在の画像を削除する</label>
                          </div>
                        @endif
                      </div>
                      @error('image_path')
                        <p class="item-form-error">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="create-button">
                      <a href="{{ route('items.index') }}" class="items-clear">キャンセル</a>
                      <button type="submit" class="items-create">更新する</button>
                    </div>

                  </form>

                </div>

    </div>
</div>
@endsection
