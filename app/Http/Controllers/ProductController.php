<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\ProductModel;

class ProductController extends Controller
{
    // Show product details
    public function show($id)
    {
        $product = Products::with('models')->findOrFail($id);
        return view('products-details-page', compact('product'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_name' => 'required|string',
            'brand_name' => 'required|string',
            'product_category' => 'required|string',
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'discount' => 'nullable|numeric',
            'image' => 'required|image',
            'price' => 'required|numeric',
        ]);
        $data['price'] = $request->input('price');

        $data['new_stock'] = $request->has('new_stock') ? true : false;

        // Handle product image upload
        if ($request->hasFile('image')) {
            $imgFile = $request->file('image');
            if ($imgFile->isValid()) {
                $filename = uniqid() . '.' . $imgFile->getClientOriginalExtension();
                $imgFile->move(public_path('product-images'), $filename);
                $data['image'] = 'product-images/' . $filename;
            }
        }

        $product = Products::create($data);

        if ($request->has('models')) {
            foreach ($request->models as $modelIndex => $model) {
                $modelData = [
                    'product_id' => $product->_id,
                    'model_name' => $model['model_name'],
                    'price' => $model['price'],
                    'stock' => $model['stock'],
                    'colors' => $model['colors'] ?? '',
                ];
                \App\Models\ProductModel::create($modelData);
            }
        }

        return redirect()->route('manage-products');
    }

    public function update(Request $request, $id)
    {
        $product = Products::with('models')->findOrFail($id);

        try {
            $data = $request->validate([
                'product_name' => 'required|string',
                'brand_name' => 'required|string',
                'product_category' => 'required|string',
                'description' => 'nullable|string',
                'specification' => 'nullable|string',
                'discount' => 'nullable|numeric',
                'image' => 'nullable|image',
                'price' => 'required|numeric', // <-- add this
            ]);
            $data['price'] = $request->input('price'); // <-- add this
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['errors' => $e->errors()], 422);
            }
            throw $e;
        }

        // Set new_stock (checkboxes may not send value if unchecked)
        $data['new_stock'] = $request->has('new_stock') ? true : false;

        // Handle product image upload
        if ($request->hasFile('image')) {
            $imgFile = $request->file('image');
            if ($imgFile->isValid()) {
                $filename = uniqid() . '.' . $imgFile->getClientOriginalExtension();
                $imgFile->move(public_path('product-images'), $filename);
                $data['image'] = 'product-images/' . $filename;
            }
        }

        try {
            $product->update($data);

            // Update models
            if ($request->has('models')) {
                $product->models()->delete();
                foreach ($request->models as $modelIndex => $model) {
                    $modelData = [
                        'product_id' => $product->_id,
                        'model_name' => $model['model_name'],
                        'price' => $model['price'],
                        'stock' => $model['stock'],
                        'colors' => $model['colors'] ?? '',
                    ];
                    \App\Models\ProductModel::create($modelData);
                }
            }

            if ($request->expectsJson()) {
                return response()->json(['success' => true]);
            }
            return redirect()->route('manage-products');
        } catch (\Exception $ex) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $ex->getMessage()], 500);
            }
            return redirect()->route('manage-products')->with('error', 'Update failed.');
        }
    }

    public function destroy($id)
    {
        $product = Products::findOrFail($id);
        // Delete related models
        $product->models()->delete();
        $product->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect()->route('manage-products');
    }

    public function updateStock(Request $request, $id)
    {
        $product = Products::find($id);
        if ($product) {
            $product->stock_status = $request->input('stock_status', 'in_stock');
            $product->save();
        }
        return back();
    }
}
