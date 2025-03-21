<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PlayHouseAdmin</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <!-- Thêm CDN của toastr vào phần header (nếu chưa có) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

  <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/admin/admin.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
  integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
  <div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <img src="/DA_ADMIN_TEST/app/assets/images/LogoAdmin_PlayHouse.svg" alt="PlayHouseAdmin">
      </div>
      <div class="nav-menu">
        <div class="nav-item" data-tab="dashboard">
          <i class="fas fa-chart-pie"></i>
          <span>Dashboard</span>
        </div>
        <div class="nav-item active" data-tab="products">
          <i class="fas fa-box"></i>
          <span>Products</span>
        </div>
        <div class="nav-item" data-tab="categorys">
          <i class="fas fa-layer-group"></i>
          <span>Categorys</span>
        </div>
        <div class="nav-item" data-tab="orders">
          <i class="fas fa-shopping-cart"></i>
          <span>Orders</span>
        </div>
        <div class="nav-item" data-tab="users">
          <i class="fas fa-users"></i>
          <span>Users</span>
        </div>
        <div class="nav-item" data-tab="banner">
          <i class="fas fa-images"></i>
          <span>Banner</span>
        </div>
      </div>
      <div class="sidebar-footer">© PlayHouseAdmin_Nhom4</div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
      <div class="header">
        <div class="d-flex align-items-center">
          <h5 class="mb-0">Quản lý sản phẩm</h5>
        </div>
        <div class="user-info">
          <span>Admin User</span>
          <i class="fas fa-user-circle"></i>
        </div>
      </div>