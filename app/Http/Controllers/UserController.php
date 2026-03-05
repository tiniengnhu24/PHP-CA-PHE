<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;

class UserController extends Controller
{
    // 🧱 Hiển thị form thêm
    public function insert_form(){
        return view('admin.user_insert_form');
    }

    // ➕ Xử lý thêm người dùng
    public function action_insert(Request $request){
        $validated = $request->validate([
            'username' => 'required',
            'password' => 'required',
            'fullname' => 'required',
            'address' => 'required',
        ]);

        $user = new Users();
        $user->user_username = $validated['username'];
        $user->user_password = bcrypt($validated['password']);
        $user->user_fullname = $validated['fullname'];
        $user->user_address = $validated['address'];
        $user->save();

        return redirect()->to('admin/danh-sach-nguoi-dung')->with('success', 'Đã thêm người dùng thành công!');
    }

    // 📋 Danh sách người dùng
    public function get_all(){
        $users = Users::all();
        return view('admin.user_list', ['users' => $users]);
    }

    // 🗑️ Xóa người dùng
    public function del($id){
        Users::where('user_id', $id)->delete();
        return redirect()->to('admin/danh-sach-nguoi-dung')->with('success', 'Đã xóa người dùng!');
    }

    // ✏️ Hiển thị form sửa
    public function edit_form($id){
        $user = Users::where('user_id', $id)->first();
        return view('admin.user_edit_form', ['user' => $user]);
    }

    // 💾 Cập nhật người dùng
    public function action_update(Request $request, $id){
        $validated = $request->validate([
            'username' => 'required',
            'fullname' => 'required',
            'address' => 'required',
        ]);

        $data = [
            'user_username' => $validated['username'],
            'user_fullname' => $validated['fullname'],
            'user_address' => $validated['address'],
        ];

        if ($request->filled('password')) {
            $data['user_password'] = bcrypt($request->input('password'));
        }

        Users::where('user_id', $id)->update($data);

        return redirect()->to('admin/danh-sach-nguoi-dung')->with('success', 'Cập nhật thành công!');
    }
}
