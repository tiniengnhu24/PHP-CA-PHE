<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // 📋 Hiển thị danh sách danh mục
    public function index() {
        $categories = Category::all();
        return view('admin.category_list', ['categories' => $categories]);
    }

    // ➕ Form thêm danh mục
    public function create() {
        return view('admin.category_insert_form');
    }

    // 💾 Xử lý thêm mới
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
        ]);

        Category::create([
            'category_name' => $validated['name'],
            'category_description' => $validated['description'],
        ]);

        return redirect()->to('admin/danh-sach-danh-muc')->with('success', 'Đã thêm danh mục!');
    }

    // ✏️ Form sửa danh mục
    public function edit($id) {
        $category = Category::where('category_id', $id)->first();
        return view('admin.category_edit_form', ['category' => $category]);
    }

    // 🔁 Cập nhật danh mục
    public function update(Request $request, $id) {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
        ]);

        Category::where('category_id', $id)->update([
            'category_name' => $validated['name'],
            'category_description' => $validated['description'],
        ]);

        return redirect()->to('admin/danh-sach-danh-muc')->with('success', 'Đã cập nhật danh mục!');
    }

    // 🗑️ Xóa danh mục
    public function destroy($id) {
        Category::where('category_id', $id)->delete();
        return redirect()->to('admin/danh-sach-danh-muc')->with('success', 'Đã xóa danh mục!');
    }
}
