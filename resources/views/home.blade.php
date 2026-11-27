@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
                <div class="card-header">
                    <h1 class="page-title">ダッシュボード</h1>
                </div>

                <div class="card-body">


                    <div class="card mt-4">
                        <div class="card-header ">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="h6 mb-0">在庫アラート</h2>
                                <button class="refresh-button">最新の情報に更新</button>
                            </div>

                        </div>

                        <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead class="section-title">
                                    <tr>
                                        <th>商品コード</th>
                                        <th>商品名</th>
                                        <th>カテゴリ</th>
                                        <th>在庫数</th>
                                        <th>発注点</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>ITM-0001</td>
                                        <td>ボールペン（黒）</td>
                                        <td>文房具</td>
                                        <td class="text-end">4</td>
                                        <td class="text-end">10</td>
                                        <td><span class="alert-badge">要発注</span></td>
                                    </tr>
                                </tbody>

                                <tbody>
                                    <tr>
                                        <td>ITM-0002</td>
                                        <td>消しゴム</td>
                                        <td>文房具</td>
                                        <td class="text-end">4</td>
                                        <td class="text-end">10</td>
                                        <td><span class="alert-badge">要発注</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                    <div class="card-header">
                        <h2 class="h6 mb-0">最近の入出庫（5件）</h2>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead class="section-title">
                                    <tr>
                                        <th>日時</th>
                                        <th>区分</th>
                                        <th>商品名</th>
                                        <th>数量</th>
                                        <th>担当者</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>2026/10/31 10:15</td>
                                        <td>出庫</td>
                                        <td>ボールペン（黒）</td>
                                        <td class="text-end">6</td>
                                        <td>山田 太郎</td>
                                    </tr>
                                </tbody>

                                <tbody>
                                    <tr>
                                        <td>2026/10/31 10:15</td>
                                        <td>入庫</td>
                                        <td>消しゴム</td>
                                        <td class="text-end">4</td>
                                        <td>山田 太郎</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                </div>

    </div>
</div>
@endsection
