<?php

use Illuminate\Support\Facades\Route;

// トップページからログイン画面へ
Route::redirect('/', '/login');

// ログイン・ユーザー登録・ログアウト
Auth::routes();

// 初期ホーム画面を表示
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// ダッシュボードを表示
Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('dashboard');

// 商品の新規登録画面を表示
Route::get('/items/create', [App\Http\Controllers\ItemController::class, 'create'])
    ->name('items.create')->middleware('auth');

// 商品一覧を表示
Route::get('/items', [App\Http\Controllers\ItemController::class, 'index'])
    ->name('items.index')->middleware('auth');

// 指定した商品の詳細を表示
Route::get('/items/{item}', [App\Http\Controllers\ItemController::class, 'show'])
    ->middleware('auth')
    ->name('items.show');

//商品を新規登録する
Route::post('/items',[App\Http\Controllers\ItemController::class, 'store'])
    ->name('items.store')->middleware('auth');

//指定した商品の編集画面を表示
Route::get('/items/{item}/edit', [App\Http\Controllers\ItemController::class, 'edit'])
    ->name('items.edit')->middleware('auth');

//商品の編集内容を更新
Route::put('/items/{item}/update', [App\Http\Controllers\ItemController::class, 'update'])
    ->name('items.update')->middleware('auth');

//商品の削除
Route::delete('/items/{item}', [App\Http\Controllers\ItemController::class, 'destroy'])
    ->name('items.destroy')->middleware('auth');

//指定した商品の入出庫登録画面を表示
Route::get('/items/{item}/movements/create', [App\Http\Controllers\StockMovementController::class, 'create'])
    ->name('stock-movements.create')->middleware('auth');

//入出庫登録をする
Route::post('/items/{item}/movements',[App\Http\Controllers\StockMovementController::class, 'store'])
    ->name('stock-movements.store')->middleware('auth');

//入出庫履歴画面を表示
Route::get('/movements', [App\Http\Controllers\StockMovementController::class, 'index'])
    ->name('stock-movements.index')->middleware('auth');

//カテゴリ一覧画面を表示
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])
    ->name('categories.index')->middleware('auth');

//カテゴリの削除
Route::delete('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'destroy'])
    ->name('categories.destroy')->middleware('auth');

//カテゴリ登録画面を表示
Route::get('/categories/create', [App\Http\Controllers\CategoryController::class, 'create'])
    ->name('categories.create')->middleware('auth');

//カテゴリ編集画面を表示
Route::get('/categories/{category}/edit', [App\Http\Controllers\CategoryController::class, 'edit'])
    ->name('categories.edit')->middleware('auth');

//カテゴリを新規登録する
Route::post('/categories',[App\Http\Controllers\CategoryController::class, 'store'])
    ->name('categories.store')->middleware('auth');

//指定したカテゴリの編集内容を保存
Route::put('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'update'])
    ->name('categories.update')->middleware('auth');

//仕入先一覧画面を表示
Route::get('/suppliers', [App\Http\Controllers\SupplierController::class, 'index'])
    ->name('suppliers.index')->middleware('auth');

//カテゴリの削除
Route::delete('/suppliers/{supplier}', [App\Http\Controllers\SupplierController::class, 'destroy'])
    ->name('suppliers.destroy')->middleware('auth');

//仕入先登録画面を表示
Route::get('/suppliers/create', [App\Http\Controllers\SupplierController::class, 'create'])
    ->name('suppliers.create')->middleware('auth');

//仕入先編集画面を表示
Route::get('/suppliers/{supplier}/edit', [App\Http\Controllers\SupplierController::class, 'edit'])
    ->name('suppliers.edit')->middleware('auth');

//仕入先を新規登録する
Route::post('/suppliers',[App\Http\Controllers\SupplierController::class, 'store'])
    ->name('suppliers.store')->middleware('auth');

//指定した仕入先の編集内容を保存
Route::put('/suppliers/{supplier}', [App\Http\Controllers\SupplierController::class, 'update'])
    ->name('suppliers.update')->middleware('auth');
