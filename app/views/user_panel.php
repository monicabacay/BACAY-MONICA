<?php
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header("Location: " . site_url('login'));
    exit;
}

// Use the $student passed from the controller
// Fallback to null if not set
$student = $student ?? null;
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🐾 My Profile</title>
  <style>
    body {
      font-family: 'Comic Sans MS', cursive, sans-serif;
      background-color: #fff8f0;
      margin: 0;
      padding: 10px;
      overflow-x: hidden;
      text-align: center;
    }

    .cat {
      position: absolute;
      font-size: 40px;
      opacity: 0.8;
      animation: floatUp 12s linear infinite;
      pointer-events: none;
    }
    @keyframes floatUp {
      from { transform: translateY(100vh) rotate(0deg); opacity: 0.7; }
      to { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
    }

    h1 {
      font-size: 32px;
      color: #333;
      margin-bottom: 10px;
      text-shadow: 2px 2px #ffe4e1;
    }

    .header-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #ffb6c1;
      padding: 12px 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      color: white;
      font-weight: bold;
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .header-bar .welcome {
      font-size: 16px;
    }
    .header-bar a {
      color: white;
      text-decoration: none;
      background: #ff69b4;
      padding: 6px 12px;
      border-radius: 20px;
      transition: 0.3s;
    }
    .header-bar a:hover {
      background: #ff1493;
      transform: scale(1.05);
    }

    table {
      margin: 0 auto;
      border-collapse: collapse;
      width: 70%;
      background-color: #fff0f5;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.12);
      animation: fadeIn 1s ease-in-out;
      z-index: 10;
      position: relative;
    }
    td {
      padding: 15px;
      text-align: center;
    }
    th {
      background-color: #ffb6c1;
      color: white;
      padding: 15px;
      font-size: 18px;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }

    img {
      border-radius: 50%;
      border: 3px solid #ffb6c1;
    }

    .edit-btn {
      background-color: #6c63ff;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      font-size: 14px;
      transition: 0.3s;
    }
    .edit-btn:hover {
      background-color: #574bff;
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  <!-- Floating cats -->
  <div class="cat" style="left:10%; animation-duration: 15s;">🐱</div>
  <div class="cat" style="left:30%; animation-duration: 18s;">😺</div>
  <div class="cat" style="left:50%; animation-duration: 12s;">😸</div>
  <div class="cat" style="left:70%; animation-duration: 20s;">😹</div>
  <div class="cat" style="left:85%; animation-duration: 14s;">😻</div>

  <div class="header-bar">
    <div class="welcome">🐾 Hello, <?= htmlspecialchars($_SESSION['username']); ?>!</div>
    <div><a href="<?= site_url('logout'); ?>">🚪 Logout</a></div>
  </div>

  <h1>🐱 My Profile Information 🐱</h1>

  <table>
    <tr>
      <th>Profile Picture</th>
      <th>Details</th>
    </tr>
    <tr>
      <td>
        <?php if (!empty($user['profile_pic'])): ?>
          <img src="/upload/students/<?= $user['profile_pic'] ?>" alt="Profile" width="120" height="120">
        <?php else: ?>
          <img src="/upload/default.png" alt="No Profile" width="120" height="120">
        <?php endif; ?>
      </td>
      <td>
       <?php if (!empty($user)): ?>
    <strong>ID:</strong> <?= htmlspecialchars($user['id']); ?> 🐾<br>
    <strong>Name:</strong> <?= htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?> 😺<br>
    <strong>Email:</strong> <?= htmlspecialchars($user['emails']); ?> 😻<br><br>
    <a href="<?= site_url('user_update/' . $user['id']); ?>">
        <button class="edit-btn">✏️ Edit My Info</button>
    </a>
<?php else: ?>
    <p>😿 User information not found.</p>
<?php endif; ?>

      </td>
    </tr>
  </table>

</body>
</html>
