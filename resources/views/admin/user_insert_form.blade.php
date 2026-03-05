<!DOCTYPE html>
<html>
<body>
<h2>Đăng ký tài khoản người dùng</h2>

<form action="{{ url('admin/xu-ly-them-nguoi-dung') }}" method="post">
    @csrf
    <label>Tài khoản:</label><br>
    <input type="text" name="username" required><br>
    <label>Mật khẩu:</label><br>
    <input type="password" name="password" required><br>
    <label>Họ tên:</label><br>
    <input type="text" name="fullname" required><br>
    <label>Địa chỉ:</label><br>
    <input type="text" name="address" required><br><br>
    <input type="submit" value="Đăng ký">
</form>
</body>
</html>
