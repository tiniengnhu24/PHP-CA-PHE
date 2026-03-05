<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // ✅ 1. Hiển thị danh sách sản phẩm
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.product_list', compact('products'));
    }

    // ✅ 2. Form thêm sản phẩm mới
    public function create()
    {
        $categories = Category::all();
        return view('admin.product_insert_form', compact('categories'));
    }

    // ✅ 3. Xử lý thêm sản phẩm
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|integer',
            'description' => 'nullable|string',  // Thêm vào validate mô tả
        ]);

        $filename = null;
        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $filename = time() . '_' . $file->getClientOriginalName();

            // 🔽 Lưu ảnh vào thư mục public/img
            $file->move(public_path('img'), $filename);
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'img' => $filename,
            'description' => $request->description,
            'category_id' => $request->category_id,
        ]);

        return redirect('admin/danh-sach-san-pham')->with('success', 'Thêm sản phẩm thành công!');
    }

    // ✅ 4. Form sửa sản phẩm
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.product_edit_form', compact('product', 'categories'));
    }

    // ✅ 5. Xử lý cập nhật sản phẩm
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|integer',
        ]);

        // Cập nhật ảnh nếu có
        if ($request->hasFile('img')) {
            // 🔽 Xóa ảnh cũ nếu tồn tại trong public/img
            if ($product->img && file_exists(public_path('img/' . $product->img))) {
                unlink(public_path('img/' . $product->img));
            }

            $file = $request->file('img');
            $filename = time() . '_' . $file->getClientOriginalName();

            // 🔽 Lưu ảnh mới vào public/img
            $file->move(public_path('img'), $filename);

            $product->img = $filename;
        }

        $product->name = $request->name;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->category_id = $request->category_id;
        $product->save();

        return redirect('admin/danh-sach-san-pham')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // ✅ 6. Xóa sản phẩm
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // 🔽 Xóa ảnh trong public/img
        if ($product->img && file_exists(public_path('img/' . $product->img))) {
            unlink(public_path('img/' . $product->img));
        }

        $product->delete();

        return redirect('admin/danh-sach-san-pham')->with('success', 'Xóa sản phẩm thành công!');
    }
}
