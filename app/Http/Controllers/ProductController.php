<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name', 'ASC')->get();
        return view('products.create', compact('categories'));
    }

    public function show($id)
    {
        dd($id.'xxxxx');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|max:191',
                'uuid' => 'required|max:36|unique:products,uuid',
                'price' => 'required',
                'category_id' => 'required',
            ]
        );

        Product::create([
            'name'        => $request->name,
            'uuid'        => $request->uuid,
            'slug'        => $request->slug, 
            'price'       => str_replace(['.', ','], ['', '.'], $request->price), 
            'description' => $request->description, 
            'tags'        => $request->tags, 
            'category_id' => $request->category_id
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produto cadastrado com sucesso!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $categories = Category::orderBy('name', 'ASC')->get();
        $product = Product::findOrFail($id);

        return view('products.edit', compact('categories', 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'name' => 'required|string|max:191',
                'uuid' => [
                    'required',
                    'max:36',
                    Rule::unique('products')->ignore($id, 'product_id')
                ],
                'price' => 'required',
                'category_id' => 'required',
            ]
        );

        $product = Product::findOrFail($id);
        $product->update([
            'name'        => $request->name,
            'uuid'        => $request->uuid,
            'slug'        => $request->slug, 
            'price'       => str_replace(['.', ','], ['', '.'], $request->price), 
            'description' => $request->description, 
            'tags'        => $request->tags, 
            'category_id' => $request->category_id
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produto excluído com sucesso!');
    }
}
