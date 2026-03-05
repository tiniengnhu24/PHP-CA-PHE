//category_insert_form.blade.php
<!DOCTYPE html>
<html>
<body>
<h2>Thêm danh mục mới</h2>

<form action="{{ url('admin/xu-ly-them-danh-muc') }}" method="post">
    <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">
    
    <label>Tên danh mục:</label><br>
    <input type="text" name="name" required><br>
    
    <label>Mô tả:</label><br>
    <textarea name="description" rows="4" cols="50"></textarea><br><br>
    
    <input type="submit" value="Thêm danh mục">
</form>
</body>
</html>
