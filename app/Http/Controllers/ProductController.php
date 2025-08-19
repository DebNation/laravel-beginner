<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected function items(): array
    {
        return [

            ['id' => 1, "name" => "RK M75", "tags" => ["keyboads", "computer"]],
            ['id' => 2, "name" => "LG Monitor", "tags" => ["monitor", "computer", "display"]],
            ['id' => 3, "name" => "Corsair Katar Pro", "tags" => ["mice", "computer"]],

        ];
    }
    public function index()
    {
        return view('products.index-products', ["items" => $this->items()]);
    }
    public function show(int $id)
    {
        $item = collect($this->items())->firstWhere('id', $id);

        if (! $item) {
            abort(404, 'Product not found');
        }

        return view('products.product-page', [
            'item' => $item,
        ]);
    }
}
