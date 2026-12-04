@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header items-page-header">
                    <h1 class="page-title">商品一覧</h1>
                    <button type="button" class="items-create">＋ 新規登録</button>
                </div>

                <div class="card-body">


                    <div class="card mt-4">
                        <div class="card-header ">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="h6 mb-0">検索</h2>
                            </div>
                        </div>

                        <div class="card-body">

                          <div class="search-fields">
                            <div  class="search-field">
                                <label for="name">商品名</label>
                                <input type="text" id="name" name="name">
                            </div>

                            <div  class="search-field">
                                <label for="category">カテゴリ</label>
                                <select id="category" name="category">
                                <option value="">すべて</option>
                                </select>
                             </div>

                            <div  class="search-field">
                                <label for="supplier">仕入先</label>
                                <select id="supplier" name="supplier">
                                <option value="">すべて</option>
                                </select>
                             </div>
                          </div>


                          <div class="search-actions">
                            <div class="low-stock-filter">
                              <input type="checkbox" id="low_stock" name="low_stock" value="1">
                              <label for="low_stock">在庫が少ない商品のみ</label>
                            </div>

                            <div class="items-button">
                                <button class="items-search">検索</button>
                                <button class="items-clear">クリア</button>
                            </div>
                          </div>

                          <div class="card-body">
                          <div class="table-responsive">
                              <table class="table table-bordered mb-0">
                                  <thead class="section-title">
                                      <tr>
                                          <th>画像</th>
                                          <th>商品コード</th>
                                          <th>商品名</th>
                                          <th>カテゴリ</th>
                                          <th>仕入先</th>
                                          <th>単価</th>
                                          <th>在庫数</th>
                                          <th></th>
                                      </tr>
                                  </thead>

                                  <tbody id="stock-items-body">
                                    <tr>
                                          <td>no image</td>
                                          <td>ITM-0001</td>
                                          <td>ボールペン</td>
                                          <td>文房具</td>
                                          <td>○○商事</td>
                                          <td>100円</td>
                                          <td>20</td>
                                          <td>
                                            <button>詳細</button>
                                            <button>削除</button>
                                          </td>
                                      </tr>
                                  </tbody>

                              </table>
                              <nav aria-label="商品一覧のページ切り替え">
                                    <ul class="pagination justify-content-center items-pagination">
                                        <li class="page-item">
                                            <button type="button" class="page-link" aria-label="前のページ">&lt;</button>
                                        </li>
                                        <li class="page-item">
                                            <button type="button" class="page-link">1</button>
                                        </li>
                                        <li class="page-item">
                                            <button type="button" class="page-link">2</button>
                                        </li>
                                        <li class="page-item">
                                            <button type="button" class="page-link">3</button>
                                        </li>
                                        <li class="page-item">
                                            <button type="button" class="page-link" aria-label="次のページ">&gt;</button>
                                        </li>
                                    </ul>
                              </nav>
                          </div>
                          </div>


                        </div>

                    </div>
                </div>

    </div>
</div>
@endsection
