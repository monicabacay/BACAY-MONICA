<?php
// 🔒 Protect page: only logged in users can access
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_logged_in'])) {
    header("Location: " . site_url('user_login'));
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student's Information</title>
  <style>
    /* Body */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #2d2d2d, #4b4b4b);
      display: flex;
      justify-content: center;
      padding: 50px 20px;
      position: relative;
      min-height: 100vh;
      color: #000; /* Default text black */
    }
    body::before, body::after {
      content: "";
      position: absolute;
      border-radius: 50%;
      filter: blur(120px);
      opacity: 0.55;
      z-index: 0;
    }
    body::before { width: 500px; height: 500px; background: #800020; top: -60px; left: -120px; }
    body::after { width: 450px; height: 450px; background: #4b1c2f; bottom: -80px; right: -100px; }

    .container {
      width: 100%;
      max-width: 1200px;
      position: relative;
      z-index: 1;
    }

    /* Header */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 30px;
      gap: 15px;
    }
    .header h2 {
      font-size: 28px;
      font-weight: 700;
      margin: 0;
      color: #fff; /* Keep header white */
    }

    .actions {
      display: flex;
      gap: 12px;
      align-items: center;
    }

    .btn-add {
      background: #800020;
      color: #fff;
      font-size: 1rem;
      font-weight: 600;
      padding: 10px 22px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0,0,0,0.25);
      transition: 0.3s ease-in-out;
    }
    .btn-add:hover { background: #a83246; transform: translateY(-2px); }

    /* Search */
    .search-box input {
      padding: 10px 16px;
      font-size: 15px;
      border-radius: 8px;
      border: 1px solid #9ca3af;
      outline: none;
      width: 240px;
      transition: 0.3s;
      background: #ffffff;
      color: #000;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .search-box input:focus { border-color: #800020; box-shadow: 0 2px 10px rgba(128,0,32,0.3); }

    /* Table */
    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin: 0 auto;
      background-color: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.25);
      color: #000; /* Table content black */
    }
    th, td {
      padding: 15px 20px;
      text-align: center;
      font-size: 15px;
      border-bottom: 1px solid #e5e7eb;
    }
    th {
      background: #800020;
      color: #fff; /* Table header white */
      font-weight: 600;
    }
    tr:nth-child(even) { background-color: #f3f4f6; }
    tr:hover { background-color: #f3e6ec; transition: 0.2s; }

    td img {
      border-radius: 50%;
      width: 60px;
      height: 60px;
      object-fit: cover;
      border: 2px solid #800020;
    }

    /* Action Buttons */
    .action-btn {
      display: inline-block;
      padding: 6px 14px;
      margin: 2px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 500;
      text-decoration: none;
      transition: 0.3s;
      color: #fff;
    }
    .action-btn.update { background-color: #6b7280; }
    .action-btn.update:hover { background-color: #4b5563; }
    .action-btn.delete { background-color: #ef4444; }
    .action-btn.delete:hover { background-color: #dc2626; }

    /* Pagination */
    .pagination {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 30px;
      gap: 8px;
      flex-wrap: wrap;
    }
    .pagination a, .pagination strong, .pagination span {
      padding: 8px 16px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 500;
      text-decoration: none;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      transition: 0.3s;
    }
    .pagination a { background-color: #800020; color: #fff; }
    .pagination a:hover { background-color: #a83246; }
    .pagination strong { background-color: #4b1c2f; color: #fff; cursor: default; }
    .pagination span { background-color: #9ca3af; color: #f3f4f6; cursor: not-allowed; }
  </style>
</head>
<body>
  <div class="container">
  <!-- Header -->
<div class="header">
  <h2>Student's Information</h2>
  <div class="actions">
    <div class="search-box">
      <form method="get" action="">
        <input type="text" id="searchInput" name="search" placeholder="Search student...">
      </form>
    </div>
    <a href="<?=site_url('create')?>">
      <button class="btn-add">+ Add Student</button>
    </a>
    <a href="<?=site_url('logout')?>">
      <button class="btn-add" style="background:#4b1c2f;">Logout</button>
    </a>
  </div>
</div>


    <!-- Student Table -->
    <table id="studentTable">
      <thead>
        <tr>
          <th>Profile Pic</th>
          <th>ID</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Email</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($students as $students): ?>
          <tr>
            <td>
              <?php if (!empty($students['profile_pic'])): ?>
                <img src="/upload/students/<?= $students['profile_pic'] ?>" alt="Profile">
              <?php else: ?>
                <img src="/upload/default.png" alt="No Profile">
              <?php endif; ?>
            </td>
            <td><?=$students['id']; ?></td>
            <td><?=$students['first_name']; ?></td>
            <td><?=$students['last_name']; ?></td>
            <td><?=$students['emails']; ?></td>
            <td>
              <a href="<?=site_url('/update/'.$students['id']); ?>" class="action-btn update">Update</a>
              <a href="<?=site_url('/delete/'.$students['id']); ?>" onclick="return confirm('Are you sure you want to delete this record?');" class="action-btn delete">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- Pagination -->
    <div class="pagination">
      <?= isset($pagination_links) ? $pagination_links : '' ?>
    </div>
  </div>

  <script>
    let typingTimer;
    document.getElementById("searchInput").addEventListener("keyup", function() {
      clearTimeout(typingTimer);
      let keyword = this.value;
      typingTimer = setTimeout(() => {
        fetch("<?= site_url('students/search') ?>?keyword=" + encodeURIComponent(keyword))
          .then(res => res.text())
          .then(data => { document.querySelector("#studentTable tbody").innerHTML = data; });
      }, 300);
    });
  </script>
</body>
</html>
