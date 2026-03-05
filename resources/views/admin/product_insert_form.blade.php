<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm mới</title>
</head>
<body>
    <h2>Thêm sản phẩm mới</h2>

    <form action="{{ route('product.store') }}" method="post" enctype="multipart/form-data">

        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

        <label>Tên sản phẩm:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Giá:</label><br>
        <input type="number" name="price" required><br><br>

        <label>Hình ảnh:</label><br>
        <input type="file" name="img" accept="image/*"><br><br>

        <label>Danh mục:</label><br>
        <select name="category_id" required>
            <option value="">-- Chọn danh mục --</option>
            @foreach($categories as $c)
                <option value="{{ $c->category_id }}">{{ $c->category_name }}</option>
            @endforeach
        </select><br><br>

        <label>Mô tả:</label><br>
        <textarea name="description" rows="4" cols="50"></textarea><br><br>

        <input type="submit" value="Thêm sản phẩm">
    </form>

    <br>
    <a href="{{ route('product.index') }}">← Quay lại danh sách</a>

</body>
</html>
