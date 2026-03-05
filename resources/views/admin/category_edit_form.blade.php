//category_edit_form.blade.php
<!DOCTYPE html>
<html>
<body>
<h2>Cập nhật danh mục</h2>

<form action="{{ url('admin/xu-ly-cap-nhat-danh-muc/'.$category->category_id) }}" method="post">
    @csrf
    <label>Tên danh mục:</label><br>
    <input type="text" name="name" value="{{ $category->category_name }}" required><br>
    <label>Mô tả:</label><br>
    <textarea name="description" rows="4" cols="50">{{ $category->category_description }}</textarea><br><br>
    <input type="submit" value="Cập nhật">
</form>
</body>
</html>
