<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\Models\Section;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {
        $sections = Section::all();
        $products = Product::all();
        return view('products.product', compact('sections', 'products'));
    }


    public function create()
    {
        //
    }


    public function store(StoreProductRequest $request)
    {
        Product::create([
           'product_name' => $request->product_name,
           'section_id' => $request->section_id,
           'description' => $request->description,
        ]);
        session()->flash('Add','تم اضافة القسم بنجاح');
        return redirect()->route('products.index');
    }


    public function show(Product $product)
    {
        //
    }

    public function edit(Product $product)
    {
        //
    }


    public function update(StoreProductRequest $request)
    {
        $product = Product::findOrFail($request->id);

        $product->update([
            'product_name' => $request->product_name,
            'description'  => $request->description,
            'section_id'   => $request->section_id,
        ]);

        session()->flash('Add','تم تعديل المنتج بنجاح');
        return redirect()->route('products.index');
    }


    public function destroy(Request $request)
    {
        Product::findOrFail($request->id)->delete();

        session()->flash('Add','تم حذف المنتج بنجاح');

        return redirect()->route('products.index');
    }
}
