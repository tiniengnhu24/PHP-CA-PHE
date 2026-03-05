@include('admin.template.header')

<div class="bg-secondary p-3">
    <h2>Danh sách sản phẩm</h2>
    <p>Quản lý các sản phẩm trong cửa hàng</p>
</div>
<nav class="navbar navbar-expand-sm bg-dark navbar-dark sticky-top">
  <div class="container-fluid">
    <!-- Logo -->
    <a class="navbar-brand fw-bold text-uppercase" href="#">Admin Panel</a>

    <!-- Nút menu cho mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Danh sách menu -->
    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->is('admin/danh-sach-san-pham*') ? 'active' : '' }}" 
             href="{{ route('product.index') }}">
              Sản phẩm
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('admin/danh-sach-danh-muc*') ? 'active' : '' }}" 
             href="{{ url('admin/danh-sach-danh-muc') }}">
              Danh mục
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('admin/danh-sach-nguoi-dung*') ? 'active' : '' }}" 
             href="{{ url('admin/danh-sach-nguoi-dung') }}">
              Danh Sách Quản Trị
          </a>
        </li>
      </ul>

    </div>
  </div>
</nav>
<div class="container mt-5">
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-sm-4">
            <a href="{{ url('admin/them-san-pham') }}" class="btn btn-success w-100">+ Thêm sản phẩm</a>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tên sản phẩm</th>
                        <th>Hình ảnh</th>
                        <th>Giá</th>
                        <th>Danh mục</th>
                        <th>Mô tả</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td>{{ $p->product_id }}</td>
                        <td>{{ $p->name }}</td>
                        <td>
                            @if($p->img)
                                <img src="{{ asset('img/'.$p->img) }}" alt="Ảnh sản phẩm" width="80" class="rounded">
                            @else
                                <i>Không có ảnh</i>
                            @endif
                        </td>
                        <td>{{ number_format($p->price, 0, ',', '.') }} đ</td>
                        <td>{{ $p->category->category_name ?? 'Chưa có' }}</td>
                        <td class="text-start">{{ $p->description }}</td>
                        <td>
                            <a href="{{ url('admin/sua-san-pham/'.$p->product_id) }}" class="btn btn-warning btn-sm mb-1">Sửa</a><br>
                            <a href="{{ url('admin/xoa-san-pham/'.$p->product_id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('admin.template.footer')
