<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    public function index(){
        $products = Product::query()->get();
        return $products;
    }
    public function store(StoreProductRequest $request){
        Product::query()->create($request->validated());
        return $request->validated();
    }
    public function show(Product $product){
        return $product;
    }
    public function update(UpdateProductRequest $request, Product $product){
        $product->update($request->validated());
        return $request->validated();
    }
    public function destroy(Product $product){
        $product->delete();
    }
    public function ReduceStock(Request $request, Product $id){
        if($id->quantity > $request->quantity){

        $request = $id->quantity - $request->quantity;
        
            }
            else{
                echo "Error";
            }

    $id->update([
                'quantity' => $request
        ]);

    }

}
