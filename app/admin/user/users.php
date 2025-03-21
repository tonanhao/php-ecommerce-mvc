<?php include 'views/admin/headerAdmin.php'; ?>
<!-- Users Tab -->
<div class="tab-content" id="users">
  <div class="data-table">
    <table>
      <thead>
        <tr>
          <th>User Id</th>
          <th>Name</th>
          <th>Email</th>
          <th>Join Date</th>
          <th>Orders</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>#1</td>
          <td>John Doe</td>
          <td>jane@example.com</td>
          <td>2024-01-15</td>
          <td>5</td>
          <td>
            <button class="action-btn btn-view">View Profile</button>
          </td>
        </tr>
        <!-- More user rows -->
      </tbody>
    </table>
  </div>
</div>
<div class="tab-content" id="banner">
  <div class="data-table">
    <table>
      <thead>
        <tr>
          <th>banner Id</th>
          <th>Image</th>
          <th>title</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>#1</td>
          <td><img src="../uploads/1736830295287.jpg" alt="banner Image"></td>
          <td>Labubu moi nhat 2025</td>
          <td>
            <button class="action-btn btn-edit">Edit</button>
            <button class="action-btn btn-delete">Delete</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
</div>
<?php include 'views/admin/footerAdmin.php'; ?>