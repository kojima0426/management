@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">{{ $category === null ? 'カテゴリ登録' : 'カテゴリ編集' }}</h1>
                </div>

                <div class="card-body">

                <form action="{{ $category === null? route('categories.store'): route('categories.update', $category->id) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf

                    @if ($category !== null)
                        @method('PUT')
                    @endif

                    <div class="item-form-field">
                      <label for="name">カテゴリ名</label>
                      <div class="item-form-control">
                        <input type="text" id="name" name="name" value="{{ old('name', $category?->name) }}">
                        @error('name')
                          <p class="item-form-error">{{ $message }}</p>
                        @enderror
                      </div>
                    </div>


                    <div class="create-button">
                      <a href="{{ route('categories.index') }}" class="items-clear">キャンセル</a>
                      <button type="submit" class="items-create">{{ $category === null ? '登録する' : '更新する' }}</button>
                    </div>

                  </form>



                </div>


    </div>
</div>
@endsection
