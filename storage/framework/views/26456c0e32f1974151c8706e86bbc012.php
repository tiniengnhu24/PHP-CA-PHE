//category_list.blade.php
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Danh sách danh mục</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 40px auto;
            background: #fff;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) { background: #f2f2f2; }

        .add-btn {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
        }
        .add-btn:hover {
            background: #218838;
        }

        .edit-btn {
            background: #007bff;
            color: white;
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
        }
        .edit-btn:hover {
            background: #0069d9;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
        }
        .delete-btn:hover {
            background: #c82333;
        }

        h2 {
            text-align: center;
            color: #333;
        }
    </style>
</head>
<body>

    <h2>Danh sách danh mục chủ đề</h2>

    <div style="text-align:center; margin-bottom:15px;">
        <a href="<?php echo e(url('admin/them-danh-muc')); ?>" class="add-btn">+Thêm danh mục</a>
    </div>

    <table>
        <tr>
            <th>Tên danh mục</th>
            <th>Mô tả</th>
            <th>Hành động</th>
        </tr>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($category->category_name); ?></td>
            <td><?php echo e($category->category_description); ?></td>
            <td>
                <a href="<?php echo e(url('admin/sua-danh-muc/'.$category->category_id)); ?>" class="edit-btn">✏️ Sửa</a>
                <a href="<?php echo e(url('admin/xoa-danh-muc/'.$category->category_id)); ?>" class="delete-btn" onclick="return confirm('Bạn có chắc muốn xóa danh mục này không?')">🗑️ Xóa</a>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel-tutorial\resources\views/admin/category_list.blade.php ENDPATH**/ ?>