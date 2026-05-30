<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //固定値をインスタンスに入れる
        /*
        $products = [];を、$products = collect([]);に変更
        */
        /*
        ↓下記では件数のカウントがおかしくなる↓
        'name' => ['ノートパソコン', 'ワイヤレスマウス', 'USBハブ'],
        'category' => ['電子機器', '周辺機器', '周辺機器'],
        'price' => [89800, 3980, 2480],
        'in_stock' => ['true', 'true', 'false'],
        「配列のプロパティ「name」を読み取ろうとしています」というエラーが出た
        */
        /* 
        「配列のプロパティ「name」を読み取ろうとしています」というエラーが出た↓
        ['name' => 'ノートパソコン', 'category' => '電子機器', 'price' => 89800, 'in_stock' => 'true'],
        ['name' => 'ワイヤレスマウス', 'category' => '周辺機器', 'price' => 3980, 'in_stock' => 'true'],
        ['name' => 'USBハブ', 'category' => '周辺機器', 'price' => 2480, 'in_stock' => 'false'],
        */

        /*
        'in_stock' => 'false'の''を外した
         */
        $products = collect([
            (object) ['name' => 'ノートパソコン', 'category' => '電子機器', 'price' => 89800, 'in_stock' => true],
            (object) ['name' => 'ワイヤレスマウス', 'category' => '周辺機器', 'price' => 3980, 'in_stock' => true],
            (object) ['name' => 'USBハブ', 'category' => '周辺機器', 'price' => 2480, 'in_stock' => false],
        ]);


        /*
        collectの使い方変更
        $products = collect($products);
        */
        $pageTitle = '商品一覧';
        $lastUpdated = now();
        return view('products.index', compact('products', 'pageTitle', 'lastUpdated'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
