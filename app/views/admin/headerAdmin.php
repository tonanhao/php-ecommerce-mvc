<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PlayHouseAdmin</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <!-- SweetAlert2 CSS & JS (không cần jQuery) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/admin/admin.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <style>
    a {
      text-decoration: none;
    }
.bg-teal-400 { background-color:rgb(0, 121, 173); }
  </style>
</head>

<body>
  <div class="main-container">
    <!-- Sidebar -->
    <?php
    // Lấy đường dẫn hiện tại
    $currentPath = $_SERVER['REQUEST_URI'];
    ?>
    <div class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <img src="/DA_ADMIN_TEST/app/assets/images/LogoAdmin_PlayHouse.svg" alt="PlayHouseAdmin">
      </div>
      <div class="nav-menu">
        <!-- Giả sử URL dashboard có chứa "dashboard" -->
        <a href="/DA_ADMIN_TEST/Admin/Dashboard"
          class="nav-item <?= (strpos($currentPath, 'Dashboard') !== false) ? 'active' : '' ?>" data-tab="dashboard">
          <i class="fas fa-chart-pie"></i>
          <span>Dashboard</span>
        </a>
        <a href="/DA_ADMIN_TEST/Admin/Product"
          class="nav-item <?= (strpos($currentPath, 'Product') !== false) ? 'active' : '' ?>" data-tab="products">
          <i class="fas fa-box"></i>
          <span>Products</span>
        </a>
        <a href="/DA_ADMIN_TEST/Admin/Category"
          class="nav-item <?= (strpos($currentPath, 'Category') !== false) ? 'active' : '' ?>" data-tab="categorys">
          <i class="fas fa-layer-group"></i>
          <span>Categorys</span>
        </a>
        <a href="/DA_ADMIN_TEST/Admin/Order"
          class="nav-item <?= (strpos($currentPath, 'Order') !== false) ? 'active' : '' ?>" data-tab="Order">
          <i class="fas fa-shopping-cart"></i>
          <span>Orders</span>
        </a>
        <a href="/DA_ADMIN_TEST/Admin/User" class="nav-item <?= (strpos($currentPath, 'User') !== false) ? 'active' : '' ?>"
          data-tab="users">
          <i class="fas fa-users"></i>
          <span>Users</span>
        </a>
        <a href="/DA_ADMIN_TEST/Admin/Request" class="nav-item <?= (strpos($currentPath, 'Request') !== false) ? 'active' : '' ?>"
          data-tab="requests">
          <i class="fa-solid fa-comment"></i>
          <span>Request</span>
        </a>
      </div>
      <div class="sidebar-footer">© PlayHouseAdmin_Nhom4</div>
    </div>


    <!-- Main Content -->
    <div class="main-content" id="mainContent">
      <div class="header">
        <div class="d-flex align-items-center">
          <h5 class="mb-0">PlayHouse Admin Panel</h5>
        </div>
        <div class="user-info">
          <span>Admin User</span>
          <i class="fas fa-user-circle"></i>
        </div>
      </div>