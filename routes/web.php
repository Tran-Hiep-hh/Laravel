<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('home');
})
    ->middleware('check.login')
    ->name('home');

Route::prefix('product')->name('product.')->group(function () {
    Route::get('/', function () {
        $seedProducts = [
            ['id' => 'p01', 'name' => 'Bút bi', 'price' => 5000],
            ['id' => 'p02', 'name' => 'Vở 200 trang', 'price' => 12000],
            ['id' => 'p03', 'name' => 'Thước kẻ', 'price' => 8000],
        ];

        $products = array_merge($seedProducts, session('products', []));

        return view('product.index', [
            'products' => $products,
        ]);
    })->name('index');

    Route::get('/add', function () {
        return view('product.add');
    })->name('add');

    Route::post('/add', function (Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $products = session('products', []);
        $products[] = [
            'id' => 'u' . (string) (count($products) + 1),
            'name' => $validated['name'],
            'price' => $validated['price'],
        ];
        session(['products' => $products]);

        return redirect()
            ->route('product.index')
            ->with('status', 'Đã thêm sản phẩm mới.');
    })->name('store');

    Route::get('/{id?}', function (?string $id = null) {
        $id = $id ?? '123';

        return view('product.show', [
            'id' => $id,
        ]);
    })
        ->where('id', '[^/]+')
        ->name('show');
});

Route::get('/sinhvien/{name?}/{mssv?}', function (?string $name = null, ?string $mssv = null) {
    $name = $name ?? 'Luong Xuan Hieu';
    $mssv = $mssv ?? '123456';

    return view('sinhvien', [
        'name' => $name,
        'mssv' => $mssv,
    ]);
})->name('sinhvien');

Route::get('/login', [ProductController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [ProductController::class, 'handleLogin'])->name('login.submit');

Route::get('/banco/{n}', function (int $n) {
    $n = max(1, min(20, $n));

    return view('banco', [
        'n' => $n,
    ]);
})
    ->whereNumber('n')
    ->name('banco');

Route::get('/age', function () {
    return view('age');
})->name('age.form');

Route::post('/age', function (Request $request) {
    $request->session()->put('age', $request->input('age'));

    return redirect()->route('age.protected');
})->name('age.store');

Route::get('/age/continue', function () {
    return 'Được phép truy cập';
})
    ->middleware('check.age')
    ->name('age.protected');

Route::fallback(function () {
    return response()->view('error.404', [], 404);
});

Route::get('/signin', [AuthController::class, 'signIn'])->name('signin');
Route::post('/signin', [AuthController::class, 'checkSignIn'])->name('checksignin');
