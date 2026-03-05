<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật sản phẩm</title>
</head>
<body>
    <h2>Cập nhật sản phẩm</h2>

    <form action="{{ url('admin/xu-ly-cap-nhat-san-pham/'.$product->product_id) }}" method="post" enctype="multipart/form-data">
        @csrf

        <label>Tên sản phẩm:</label><br>
        <input type="text" name="name" value="{{ $product->name }}" required><br><br>

        <label>Giá:</label><br>
        <input type="number" name="price" value="{{ $product->price }}" required><br><br>

        <label>Ảnh hiện tại:</label><br>
        @if($product->img)
            <img src="{{ asset('img/'.$product->img) }}" width="120"><br>
        @else
            <i>Không có ảnh</i><br>
        @endif

        <label>Chọn ảnh mới (nếu muốn đổi):</label><br>
        <input type="file" name="img" accept="image/*"><br><br>

        <label>Danh mục:</label><br>
        <select name="category_id" required>
            @foreach($categories as $c)
                <option value="{{ $c->category_id }}" {{ $product->category_id == $c->category_id ? 'selected' : '' }}>
                    {{ $c->category_name }}
                </option>
            @endforeach
        </select><br><br>

        <label>Mô tả:</label><br>
        <textarea name="description" rows="4" cols="50">{{ $product->description }}</textarea><br><br>

        <input type="submit" value="Cập nhật sản phẩm">
    </form>

    <br>
    <a href="{{ url('admin/danh-sach-san-pham') }}">← Quay lại danh sách</a>
</body>
</html>
