<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductModel;

class ProductModelController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|string',
            'model_name' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'colors' => 'nullable|string',
            'images' => 'nullable|array',
        ]);
        $data['images'] = json_encode($data['images'] ?? []);
        ProductModel::create($data);
        return redirect()->route('manage-products');
    }

    public function update(Request $request, $id)
    {
        $model = ProductModel::findOrFail($id);
        $data = $request->validate([
            'model_name' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'colors' => 'nullable|string',
            'images' => 'nullable|array',
        ]);
        $data['images'] = json_encode($data['images'] ?? []);
        $model->update($data);
        return redirect()->route('manage-products');
    }

    public function destroy($id)
    {
        ProductModel::findOrFail($id)->delete();
        return redirect()->route('manage-products');
    }
}
