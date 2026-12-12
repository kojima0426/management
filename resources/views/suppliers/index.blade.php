@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header mb-4">
                    <h1 class="page-title">仕入先一覧</h1>
                    <a href="{{ route('suppliers.create') }}" class="items-create">＋ 新規登録</a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                  <div class="table-responsive">
                              <table class="table table-bordered mb-0 suppliers-table">
                                  <thead class="section-title">
                                      <tr>
                                          <th>仕入先名</th>
                                          <th>電話番号</th>
                                          <th>メールアドレス</th>
                                          <th>商品数</th>
                                          <th></th>
                                      </tr>
                                  </thead>

                                  <tbody id="stock-items-body">
                                    @foreach ($suppliers as $supplier)
                                        <tr>
                                          <td>{{$supplier->name}}</td>
                                          <td>{{$supplier->phone}}</td>
                                          <td>{{$supplier->email}}</td>
                                          <td>{{ $supplier->items_count }}</td>
                                          <td class="items-row-actions">
                                            <a href="{{ route('suppliers.edit',$supplier->id) }}" class="items-detail">編集</a>
                                            <form action="{{ route('suppliers.destroy',$supplier->id) }}" method="POST"
                                                onsubmit="return confirm('本当に削除しますか？')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="items-delete">削除</button>
                                            </form>

                                          </td>
                                        </tr>
                                     @endforeach
                                  </tbody>
                              </table>
                     </div>

                </div>


    </div>
</div>
@endsection
