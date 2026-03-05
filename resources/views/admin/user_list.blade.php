<html>
<head>
    <title>Danh sách người dùng</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        td, th {
            border: 1px solid #999;
            padding: 8px;
            text-align: center;
        }
        .add-btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
        }
        .add-btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Danh sách người dùng</h2>
    <table>
        <tr>
            <th>Tài khoản</th>
            <th>Họ tên</th>
            <th>Địa chỉ</th>
            <th colspan="2">
                <a href="{{ url('admin/them-nguoi-dung') }}" class="add-btn">➕ Thêm người dùng</a>
            </th>
        </tr>
        @foreach ($users as $user)
        <tr>
            <td>{{ $user->user_username }}</td>
            <td>{{ $user->user_fullname }}</td>
            <td>{{ $user->user_address }}</td>
            <td><a href="{{ url('admin/thong-tin-nguoi-dung/'.$user->user_id) }}"><img src="{{ asset('admin/img/edit.png') }}" width='30'></a></td>
            <td><a href="{{ url('admin/xoa-nguoi-dung/'.$user->user_id) }}"><img src="{{ asset('admin/img/delete.png') }}" width='30'></a></td>
        </tr>
        @endforeach
    </table>
</body>
</html>
