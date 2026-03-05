<!DOCTYPE html>
<html>
<body>
<h2>Cập nhật thông tin người dùng</h2>

<form action="<?php echo e(url('admin/xu-ly-cap-nhat-nguoi-dung/'.$user->user_id)); ?>" method="post">
    <?php echo csrf_field(); ?>
    <label>Tài khoản:</label><br>
    <input type="text" name="username" value="<?php echo e($user->user_username); ?>" required><br>
    <label>Mật khẩu mới (nếu muốn đổi):</label><br>
    <input type="password" name="password"><br>
    <label>Họ tên:</label><br>
    <input type="text" name="fullname" value="<?php echo e($user->user_fullname); ?>" required><br>
    <label>Địa chỉ:</label><br>
    <input type="text" name="address" value="<?php echo e($user->user_address); ?>" required><br><br>
    <input type="submit" value="Cập nhật">
</form>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel-tutorial\resources\views/admin/user_edit_form.blade.php ENDPATH**/ ?>